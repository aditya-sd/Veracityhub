<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\DataRecord;
use App\Models\User;
use App\Repositories\FastDataRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Twilio\TwiML\Voice\Record;

class
SoftPullController extends Controller
{
    private FastDataRepository $fastDataService;

    /**
     * @param $user
     * @param $api_token
     * @param $request_body
     * @param $response_body
     * @param $request_url
     * @return mixed|string
     */
    private function recordDataRecord($user, $api_token, $request_body, $response_body, $request_url = null) {
        $record = new DataRecord();
        $record->user_id = $user->id;
        $record->token_id = $api_token->id;
        $record->request_id = Str::uuid()->toString();
        $record->request_body = !empty($request_body) ? json_encode($request_body) : null;
        $record->response_body = !empty($response_body) ? json_encode($response_body) : null;
        $record->request_url = $request_url;
        $record->save();

        return $record->request_id;
    }

    public function __construct(FastDataRepository $fastDataService, Request $request)
    {
        $this->fastDataService = $fastDataService;
    }

    /**
     * Handles a soft pull request for a user, validating user input,
     * verifying API token validity and quota, and performing credit-related operations.
     *
     * @param Request $request The HTTP request containing user input data.
     *
     * @return \Illuminate\Http\JsonResponse
     * Returns a JSON response indicating success or failure based on the validation,
     * authorization, and processing of the user's information.
     *
     * Operational Details:
     * - Validates request input against pre-defined rules.
     * - Checks if the API token is valid, exists, and within its daily request limit.
     * - Processes the user data for a soft pull operation, creating or updating user records.
     * - Runs a soft pull operation for the user and updates the user record with credit details.
     * - Responds with the result of the validation or retrieved credit/card debt data.
     */
    public function runSoftPull(Request $request) {
        //respond with 200 response if "check" is present in url for API endpoint uptime testing
        if($request->has('up_check')) {
            return response()->json(['success' => true], 200);
        }

        $api_token = $request->input('api_token');

        //token check
        if(empty($api_token)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token_check = ApiToken::query()->where('token', $api_token)->first();

        if(!$token_check) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if($token_check->todays_total_requests > $token_check->daily_request_limit) {
            return response()->json(['message' => 'Daily request limit exceeded'], 429);
        }

        // 1) Validate
        $rules = [
            'first_name' => ['required','string','max:50'],
            'last_name'  => ['required','string','max:50'],
            'email'      => ['required','email','max:100'],
            'phone'      => ['required','regex:/^\+?[0-9\-]{7,15}$/'],
            'address'    => ['required','string','max:255'],
            'city'       => ['required','string','max:100'],
            'state'      => ['required','string','size:2'],
            'zip'        => ['required','string','max:10'],
            'user_authorized'       => ['required','string','max:1'],
            'dob'        => ['nullable','date'],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'match'  => 'fail',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if($data['user_authorized'] !== 'Y') {
            return response()->json([
                'match'  => 'fail',
                'errors' => 'User soft pull authorization check failed. Please see documentation for "user_authorized" field.',
            ], 422);
        }

        //increment
        $token_check->todays_total_requests = ($token_check->todays_total_requests + 1);
        $token_check->save();

        if(!empty($data['email'])) {
            $user = User::query()->where('email', $data['email'])->first();

            if ($user) {
                $request_id = $this->recordDataRecord($user, $token_check, $request->all(), null, $request->url());

                // match found
                return response()->json([
                    'match'       => 'success',
                    'debt_amount' => !empty($user->credit_card_debt) ? $user->credit_card_debt : 0,
                    'request_id' => $request_id,
                ], 201);
            }
        } else {
            $data['email'] = Str::random(20) . '@noemail.com';;
        }

        //dob
        $dob = null;
        if(isset($data['dob']) && !empty($data['dob'])) {
            $dob = date('Y-m-d', strtotime($data['dob']));
        }

        //create user
        // 1) Update or create the user
        $user = new User();
        $user->email = $data['email'];
        $user->name     = "{$data['first_name']} {$data['last_name']}";
        $user->first_name     = $data['first_name'];
        $user->last_name     = $data['last_name'];
        $user->phone    = $data['phone'];
        $user->address  = $data['address'];
        $user->city     = $data['city'];
        $user->state    = $data['state'];
        $user->zip_code = $data['zip'];
        $user->dob = $dob;
        $user->password = Hash::make(Str::random(25));
        $user->save();

        //run softpull
        $credit = $this->fastDataService->runSoftPull($user);

        $request_id = $this->recordDataRecord($user, $token_check, $request->all(), $credit, $request->url());

        if (!$credit || $credit == 'No Match' || $credit->credit_card_debt == 0) {
            return response()->json([
                'match'       => 'fail',
                'debt_amount' => 0,
                'request_id'  => $request_id,
            ], 201);
        }

        $user->update([
            'fd_request_id'       => $credit->fd_request_id,
            'credit_score'        => $credit->credit_score,
            'credit_card_debt'    => $credit->credit_card_debt,
            'mortgage_balance'    => $credit->mortgage_balance,
            'student_loan_balance'=> $credit->student_loan_balance,
            'collection_balance'  => $credit->collection_balance,
        ]);

        return response()->json([
            'match'       => 'success',
            'debt_amount' => !empty($user->credit_card_debt) ? $user->credit_card_debt : 0,
            'mortgage_bal_amount' => !empty($user->mortgage_balance) ? $user->mortgage_balance : 0,
            'collection_bal_amount' => !empty($user->collection_balance) ? $user->collection_balance : 0,
            'score' => $user->credit_score,
            'request_id' => $request_id
        ], 201);
    }
}
