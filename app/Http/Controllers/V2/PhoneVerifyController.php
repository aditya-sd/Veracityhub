<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Models\PhoneVerification;
use App\Repositories\TrestleRepository;
use App\Repositories\TwilioVerifyRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Support\ResponseMapper;
use stdClass;

class PhoneVerifyController extends Controller
{

    private function toE164US(string $tenDigits): string {
        $digits = preg_replace('/\D+/', '', $tenDigits);
        return '+1' . substr($digits, -10);
    }

    private function demoResponse($request_type_slug) {
        if($request_type_slug == 'start') {
            return response()->json([
                "success" => true,
                "status" => "pending",
                "carrier_name" => "Demo Carrier",
                "carrier_type" => "mobile",
                "message" => "Verification code sent.",
                "phone" => "+17777777777",
            ], 200);
        }

        if($request_type_slug == 'complete') {
            return response()->json([
                "success" => true,
                "message" => "Code verified successfully.",
                "data" => [
                    "phone" => "+16514568767",
                    "status" => "verified",
                    "meta" => [
                        "first_name" => "Demo",
                        "last_name" => "User",
                        "address_1" => "1234 Test Ave",
                        "address_2" => "Unit 101",
                        "city" => "Testerville",
                        "state" => "TE",
                        "zip_code" => "12345",
                        "email" => "demo@eracityhub.io",
                        "secondary_email" => "demo2@veracityhub.io",
                        "gender" => "M",
                        "dob" => "1990-01-01",
                    ],
                    "verified_at" => "2025-07-05T15:41:11+00:00",
                ],
            ], 200);
        }

        if($request_type_slug == 'append') {
            return response()->json([
                "success" => true,
                "message" => 'Data Appended',
                "data" => [
                    "phone" => "+16514568767",
                    "status" => "verified",
                    "meta" => [
                        "first_name" => "Demo",
                        "last_name" => "User",
                        "address_1" => "1234 Test Ave",
                        "address_2" => "Unit 101",
                        "city" => "Testerville",
                        "state" => "TE",
                        "zip_code" => "12345",
                        "email" => "demo@eracityhub.io",
                        "secondary_email" => "demo2@veracityhub.io",
                        "gender" => "M",
                        "dob" => "1990-01-01",
                    ],
                    "verified_at" => "2025-07-05T15:41:11+00:00",
                ],
            ], 200);
        }

        if($request_type_slug == 'carrierInfo') {
            return response()->json([
                "success" => true,
                "data" => [
                    "carrier_name" => "Demo Carrier",
                    "carrier_type" => "mobile",
                    "mobile_country_code" => "111",
                    "mobile_network_code" => "777",
                ],
                "message" => "Carrier info retrieved.",
            ], 200);
        }
    }

    protected TwilioVerifyRepository $twilio;
    protected TrestleRepository $trestleRepository;

    public function __construct(TwilioVerifyRepository $twilio, TrestleRepository $trestleRepository)
    {
        $this->twilio = $twilio;
        // Auth/limits handled by middleware 'api_token'
        $this->trestleRepository = $trestleRepository;
    }

    /**
     * Step 1: Start verification (send code).
     *
     * POST /api/verify/start
     * body: { phone_number: "2289990017" }
     */
    public function start(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|digits:10', // US 10 digits
            ]);

            $raw = $validated['phone_number'];
            $phone = $this->toE164US($raw); // +1XXXXXXXXXX

            //demo usecase
            if($phone == '+17777777777') {
                return $this->demoResponse('start');
            }

            // optional: deny if already verified recently
            $record = PhoneVerification::firstOrNew(['phone_number' => $phone]);
            if (empty($record->status)) {
                $record->status = 'pending';
                $record->last_request_ip = $request->ip();
                $record->save();
            } else {
                if (config('app.env') === 'production') {
                    if ($record->created_at->diffInMinutes() <= 2) {
                        return response()->json([
                            'success' => false,
                            'message' => 'We recently sent a verification code to this phone number. Please wait 2 minutes before trying again.',
                        ], 400);
                    } else {
                        $record->status = 'pending';
                        $record->last_request_ip = $request->ip();
                        $record->save();
                    }
                }
            }

            //get token from middleware
            $token = $request->attributes->get('authed_token');

            $twilioResult = $this->twilio->sendTwilioCode($raw, $token->twilio_verify_sid);
            // if your repo returns a SID, persist it:
            if (is_array($twilioResult) && isset($twilioResult['sid'])) {
                $record->twilio_sid = $twilioResult['sid'];
                $record->save();
            }

            $success = is_bool($twilioResult) ? $twilioResult : true;

            //get carrier data
            $carrier = $this->twilio->getCarrierInfo($phone);

            return response()->json([
                'success' => $success,
                'status' => 'pending',
                'carrier_name' => !empty($carrier) && isset($carrier['carrier_name']) ? $carrier['carrier_name'] : null,
                'carrier_type' => !empty($carrier) && isset($carrier['carrier_type']) ? $carrier['carrier_type'] : null,
                'message' => $success ? 'Verification code sent.' : 'Failed to send verification code.',
                'phone' => $phone,
            ], $success ? 200 : 400);
        } catch (\Exception $e) {
            Log::info('V2 > Phone Verify Controller > start > ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'General Error.',
                'data'    => null,
            ]);
        }
    }

    /**
     * Step 2: Complete verification (check code, append data, return payload).
     *
     * POST /api/verify/complete
     * body: { phone_number: "2289990017", code: "123456", data: { any: "thing" } }
     *
     * "data" is optional arbitrary JSON that we append/merge into meta.
     *
     * example success response
     * {
     * "success": true,
     * "message": "Code verified successfully.",
     * "data": {
     * "phone": "+16514568767",
     * "status": "verified",
     * "meta": {
     * "first_name": "James",
     * "last_name": "Hutterer",
     * "address_1": "General Delivery",
     * "address_2": null,
     * "city": "Saint Paul",
     * "state": "MN",
     * "zip_code": "55101",
     * "email": null,
     * "secondary_email": null,
     * "gender": null
     * },
     * "verified_at": "2025-09-05T15:41:11+00:00"
     * }
     * }
     */
    public function complete(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|digits:10',
                'code'         => 'required|string',
                'data'         => 'sometimes|array',
            ]);

            $raw   = $validated['phone_number'];
            $phone = $this->toE164US($raw);

            if($phone == '+17777777777') {
                return $this->demoResponse('complete');
            }

            // Check pending record
            $record = PhoneVerification::where('phone_number', $phone)->first();
            if (!$record || $record->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'No pending verification for this phone number.',
                ], 400);
            }

            //get token from middleware
            $token = $request->attributes->get('authed_token');

            // Verify code with Twilio
            $verified = $this->twilio->checkTwilioCode($raw, $validated['code'], $token->twilio_verify_sid);
            if (!$verified) {
                // bump attempts
                $record->increment('attempts');
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid code.',
                ], 400);
            }

            //run trestle data pull
            $trestle_data = $this->trestleRepository->reversePhoneDataLookup($phone);

            // Orchestrate "append data" + finalize
            $payload = DB::transaction(function () use ($record, $validated, $request, $phone, $trestle_data) {
                $record->meta = $trestle_data;

                $record->status = 'verified';
                $record->verified_at = now();
                $record->last_request_ip = $request->ip();
                $record->save();

                // Build the response payload you need to return to the client.
                // You can enrich this with carrier info, risk flags, etc.
                return [
                    'phone'       => $phone,
                    'status'      => 'verified',
                    'meta'        => $record->meta,   // appended data included
                    'verified_at' => $record->verified_at?->toIso8601String(),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Code verified successfully.',
                'data'    => $payload,
            ]);
        } catch (\Exception $e) {
            Log::info('V2 > Phone Verify Controller > complete > ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'General Error.',
                'data'    => null,
            ]);
        }
    }

    /**
     * Optional helper endpoint retained.
     */
    public function carrierInfo(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|digits_between:10,15',
            ]);

            $raw = $validated['phone_number'];
            $phone = $this->toE164US($raw); // +1XXXXXXXXXX

            if($phone == '+17777777777') {
                return $this->demoResponse('carrierInfo');
            }

            $carrier = $this->twilio->getCarrierInfo($phone);

            return response()->json([
                'success' => (bool) $carrier,
                'data'    => (object) $carrier,
                'message' => $carrier ? 'Carrier info retrieved.' : 'Failed to fetch carrier info.',
            ], $carrier ? 200 : 400);
        } catch (\Exception $e) {
            Log::info('V2 > Phone Verify Controller > carrierInfo > ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'General Error.',
                'data'    => null,
            ]);
        }

    }

    /**
     * Append data to a phone number
     *
     * POST /api/data/append
     * body: { phone_number: "2289990017", code: "123456", data: { any: "thing" } }
     *
     * "data" is optional arbitrary JSON that we append/merge into meta.
     *
     * example success response
     * {
     * "success": true,
     * "message": "Code verified successfully.",
     * "data": {
     * "phone": "+16514568767",
     * "status": "verified",
     * "meta": {
     * "first_name": "James",
     * "last_name": "Hutterer",
     * "address_1": "General Delivery",
     * "address_2": null,
     * "city": "Saint Paul",
     * "state": "MN",
     * "zip_code": "55101",
     * "email": null,
     * "secondary_email": null,
     * "gender": null
     * },
     * "verified_at": "2025-09-05T15:41:11+00:00"
     * }
     * }
     */
    public function dataAppend(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'phone_number' => 'required|digits:10',
                'data'         => 'sometimes|array',
            ]);

            $apiTokenId = $this->resolveApiTokenId($request);

            $raw   = $validated['phone_number'];
            $phone = $this->toE164US($raw);

            // DEMO
            if ($phone == '+17777777777') {
                $demo    = $this->demoResponse('append');
                $demoArr = $this->normalizeToArray($demo);
                $canonical = $demoArr['data'] ?? $demoArr;

                return $this->buildMappedResponse('data_append', $canonical, 'Data Appended', true, $apiTokenId);
            }

            $record = PhoneVerification::firstOrNew(['phone_number' => $phone]);

            if (!empty($record->meta)) {
                $canonical = [
                    'phone'       => $record->phone,
                    'status'      => 'verified',
                    'meta'        => $record->meta,
                    'verified_at' => $record->verified_at?->toIso8601String(),
                ];

                return $this->buildMappedResponse('data_append', $canonical, 'Data Appended', true, $apiTokenId);
            }

            $trestle_data = $this->trestleRepository->reversePhoneDataLookup($phone);

            $canonical = DB::transaction(function () use ($record, $request, $phone, $trestle_data) {
                $record->meta = $trestle_data;
                $record->status = 'verified';
                $record->verified_at = now();
                $record->last_request_ip = $request->ip();
                $record->save();

                return [
                    'phone'       => $phone,
                    'status'      => 'verified',
                    'meta'        => $record->meta,
                    'verified_at' => $record->verified_at?->toIso8601String(),
                ];
            });

            return $this->buildMappedResponse('data_append', $canonical, 'Code verified successfully.', true, $apiTokenId);

        } catch (\Throwable $e) {
            \Log::info('V2 > Phone Verify Controller > data append > '.$e->getMessage());

            return $this->buildMappedResponse('data_append', [], 'General Error.', false, $this->resolveApiTokenId($request));
        }
    }

    /**
     * Build a mapping-aware JSON response, scoped by api_token_id.
     */
    private function buildMappedResponse(
        string $endpoint,
        array $canonicalData,
        string $message,
        bool $success = true,
        $apiTokenId = null
    ): JsonResponse {
        $context = [
            'success' => $success,
            'message' => $message,
            'data'    => $canonicalData,
        ];

        $mapped = ResponseMapper::build($endpoint, $context, $apiTokenId);
        return response()->json($mapped);
    }

    /**
     * Pull api_token_id from the request.
     * - Sanctum: currentAccessToken()->id
     * - Passport or custom: read from header X-API-Token (guid)
     * - Fallback: null => global mappings only
     */
    private function resolveApiTokenId(\Illuminate\Http\Request $request)
    {
        // Custom/simple header
        $header = $request->header('X-API-Token');

        if (!empty($header)) {
            return $header;
        }

        return null;
    }

    /**
     * Normalize any JsonResponse/Response to an array for internal handling.
     */
    private function normalizeToArray($value): array
    {
        if ($value instanceof JsonResponse) {
            return $value->getData(true) ?? [];
        }
        if ($value instanceof \Illuminate\Http\Response) {
            $decoded = json_decode($value->getContent(), true);
            return is_array($decoded) ? $decoded : [];
        }
        return is_array($value) ? $value : (array) $value;
    }

}
