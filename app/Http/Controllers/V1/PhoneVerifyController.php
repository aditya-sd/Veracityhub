<?php

namespace App\Http\Controllers\V1;

use App\Repositories\TwilioVerifyRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class PhoneVerifyController extends Controller
{
    protected TwilioVerifyRepository $twilio;

    public function __construct(TwilioVerifyRepository $twilio, Request $request)
    {
        $this->twilio = $twilio;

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
            return response()->json(['message' => 'Daily request limit exceeded'], 401);
        }
    }

    /**
     * Send verification code to a phone number.
     */
    public function sendCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone_number' => 'required|digits:10', // US numbers without country code
        ]);

        $success = $this->twilio->sendTwilioCode($validated['phone_number']);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Verification code sent.' : 'Failed to send verification code.',
        ], $success ? 200 : 400);
    }

    /**
     * Check verification code.
     */
    public function checkCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone_number' => 'required|digits:10',
            'code'         => 'required|string',
        ]);

        $verified = $this->twilio->checkTwilioCode($validated['phone_number'], $validated['code']);

        return response()->json([
            'success' => $verified,
            'message' => $verified ? 'Code verified successfully.' : 'Invalid code.',
        ], $verified ? 200 : 400);
    }

    /**
     * Get carrier info for a phone number.
     */
    public function carrierInfo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone_number' => 'required|digits_between:10,15',
        ]);

        $carrier = $this->twilio->getCarrierInfo($validated['phone_number']);

        return response()->json([
            'success' => (bool) $carrier,
            'data'    => $carrier,
            'message' => $carrier ? 'Carrier info retrieved.' : 'Failed to fetch carrier info.',
        ], $carrier ? 200 : 400);
    }
}
