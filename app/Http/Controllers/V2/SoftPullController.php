<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\DataRecord;
use App\Models\User;
use App\Repositories\FastDataRepository;
use App\Support\ResponseMapper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SoftPullController extends Controller
{
    private FastDataRepository $fastDataService;

    public function __construct(FastDataRepository $fastDataService, Request $request)
    {
        $this->fastDataService = $fastDataService;
    }

    /**
     * Handles a soft pull request and returns a mapping-aware JSON response.
     */
    public function runSoftPull(Request $request): JsonResponse
    {
        $apiTokenId = $this->resolveApiTokenId($request);

        //respond with 200 response if "check" is present in url for API endpoint uptime testing
        if($request->has('up_check')) {
            return response()->json(['success' => true], 200);
        }

        if($request->has('request_id')) {
            $rules = [
                'request_id'       => ['required','string','max:50'],
                'user_authorized'  => ['required','string','max:1'],
            ];
        } else {
            $rules = [
                'first_name'       => ['required','string','max:50'],
                'last_name'        => ['required','string','max:50'],
                'email'            => ['required','email','max:100'],
                'phone_number'     => ['required','regex:/^\+?[0-9\-]{7,15}$/'],
                'address'          => ['required','string','max:255'],
                'city'             => ['required','string','max:100'],
                'state'            => ['required','string','size:2'],
                'zip'              => ['required','string','max:10'],
                'user_authorized'  => ['required','string','max:1'],
                'dob'              => ['nullable','date']
            ];
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->buildMappedResponse('soft_pull', [
                'match'  => 'fail',
                'errors' => $validator->errors(),
            ], 'Validation failed', false, $apiTokenId, 422);
        }

        $data = $validator->validated();

        if ($data['user_authorized'] !== 'Y') {
            return $this->buildMappedResponse('soft_pull', [
                'match'  => 'fail',
                'errors' => ['user_authorized' => ['Authorization check failed (expected "Y").']],
            ], 'User soft pull authorization check failed', false, $apiTokenId, 422);
        }

        // If user exists by email, consider it an immediate "match"
        if (!empty($data['email'])) {
            $user = User::query()->where('email', $data['email'])->first();

            if ($user) {
                $request_id = $this->recordDataRecord($user, $apiTokenId, $request->all(), null, $request->url());

                $canonical = [
                    'match'                 => 'success',
                    'debt_amount'           => (int) ($user->credit_card_debt ?? 0),
                    'mortgage_bal_amount'   => (int) ($user->mortgage_balance ?? 0),
                    'collection_bal_amount' => (int) ($user->collection_balance ?? 0),
                    'score'                 => $user->credit_score,
                    'request_id'            => $request_id,
                    // optional context that mappers may use
                    'person' => [
                        'first_name' => $user->first_name,
                        'last_name'  => $user->last_name,
                        'email'      => $user->email,
                        'phone'      => $user->phone,
                    ],
                ];

                return $this->buildMappedResponse('soft_pull', $canonical, 'Match found', true, $apiTokenId, 201);
            }
        } else {
            $data['email'] = Str::random(20) . '@noemail.com';
        }

        // Normalize DOB
        $dob = null;
        if (!empty($data['dob'])) {
            $dob = date('Y-m-d', strtotime($data['dob']));
        }

        // Create user (new prospect)
        $user = new User();
        $user->email      = $data['email'];
        $user->name       = "{$data['first_name']} {$data['last_name']}";
        $user->first_name = $data['first_name'];
        $user->last_name  = $data['last_name'];
        $user->phone      = $data['phone_number'];
        $user->address    = $data['address'];
        $user->city       = $data['city'];
        $user->state      = $data['state'];
        $user->zip_code   = $data['zip'];
        $user->dob        = $dob;
        $user->password   = Hash::make(Str::random(25));
        $user->save();

        // Run soft pull
        $credit     = $this->fastDataService->runSoftPull($user);
        $request_id = $this->recordDataRecord($user, $apiTokenId, $request->all(), $credit, $request->url());

        // No match / zero debt case
        if (!$credit || $credit === 'No Match' || (int)($credit->credit_card_debt ?? 0) === 0) {
            $canonical = [
                'match'       => 'fail',
                'debt_amount' => 0,
                'request_id'  => $request_id,
            ];

            return $this->buildMappedResponse('soft_pull', $canonical, 'No match', false, $apiTokenId, 201);
        }

        // Persist selected credit attributes
        $user->update([
            'fd_request_id'         => $credit->fd_request_id,
            'credit_score'          => $credit->credit_score,
            'credit_card_debt'      => $credit->credit_card_debt,
            'mortgage_balance'      => $credit->mortgage_balance,
            'student_loan_balance'  => $credit->student_loan_balance,
            'collection_balance'    => $credit->collection_balance,
        ]);

        // Canonical success payload
        $canonical = [
            'match'                 => 'success',
            'debt_amount'           => (int) ($user->credit_card_debt ?? 0),
            'mortgage_bal_amount'   => (int) ($user->mortgage_balance ?? 0),
            'collection_bal_amount' => (int) ($user->collection_balance ?? 0),
            'score'                 => $user->credit_score,
            'request_id'            => $request_id,
            // Optional richer context for mapping
            'person' => [
                'first_name' => $user->first_name,
                'last_name'  => $user->last_name,
                'email'      => $user->email,
                'phone'      => $user->phone,
            ],
        ];

        return $this->buildMappedResponse('soft_pull', $canonical, 'Soft pull completed', true, $apiTokenId, 201);
    }

    /**
     * Build a mapping-aware JSON response, scoped by api_token_id.
     * Admins can map root keys (success, message, status_code) and any data.* fields.
     */
    private function buildMappedResponse(
        string $endpoint,
        array $canonicalData,
        string $message,
        bool $success = true,
        $apiTokenId = null,
        int $httpStatus = 200
    ): JsonResponse {
        $context = [
            'success'     => $success,
            'message'     => $message,
            'status_code' => $httpStatus, // expose for mapping; not automatically used unless mapped
            'data'        => $canonicalData,
        ];

        $mapped = ResponseMapper::build($endpoint, $context, $apiTokenId);

        // Prefer an explicit status_code if the mapping set one at root
        $status = is_array($mapped) && array_key_exists('status_code', $mapped)
            ? (int) $mapped['status_code']
            : $httpStatus;

        return response()->json($mapped, $status);
    }

    /**
     * Persist request/response to DataRecord (unchanged from your original).
     */
    private function recordDataRecord($user, $api_token, $request_body, $response_body, $request_url = null)
    {
        $api_token_record = ApiToken::query()->where('token', $api_token)->first();

        if(!empty($api_token_record)) {
            $record = new DataRecord();
            $record->user_id      = $user->id;
            $record->token_id     = !empty($api_token_record) ? $api_token_record->id : null;
            $record->request_id   = Str::uuid()->toString();
            $record->request_body = !empty($request_body) ? json_encode($request_body) : null;
            $record->response_body= !empty($response_body) ? json_encode($response_body) : null;
            $record->request_url  = $request_url;
            $record->save();

            return $record->request_id;
        }

        return "no-request-id";

    }

    private function resolveApiTokenId(\Illuminate\Http\Request $request)
    {
        // Custom/simple header
        $header = $request->header('X-API-Token');

        if (!empty($header)) {
            return $header;
        }

        return null;
    }
}
