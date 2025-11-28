<?php
/**
 * Created by PhpStorm.
 * User: joshsolomon
 * Date: 4/15/24
 * Time: 4:58 PM
 */
namespace App\Repositories;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Twilio\Exceptions\ConfigurationException;
use Twilio\Exceptions\TwilioException;
use Twilio\Rest\Client;

class TwilioVerifyRepository
{
    /**
     * @param $phone_number
     * @return bool
     */
    public function sendTwilioCode($phone_number, $twilio_sid = null) {
        // Find your Account SID and Auth Token at twilio.com/console
        // and set the environment variables. See http://twil.io/secure
        $sid = config('services.twilio.account_sid');
        $token = config('services.twilio.auth_token');
        try {
            $twilio = new Client($sid, $token);

            $verify_service_sid = !empty($twilio_sid) ? $twilio_sid : config('services.twilio.verify_service_sid');

            $verification = $twilio->verify->v2->services($verify_service_sid)
                ->verifications
                ->create('+1' . $phone_number, "sms");

            if($verification->status == 'pending') {
                return true;
            }

            return false;
        } catch (ConfigurationException $e) {
        } catch (TwilioException $e) {
            Log::error('EnrollmentController > sendTwilioCode - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @param $phone_number
     * @param $code
     * @return bool
     */
    public function checkTwilioCode($phone_number, $code, $twilio_sid = null) {
        // Find your Account SID and Auth Token at twilio.com/console
        // and set the environment variables. See http://twil.io/secure
        $sid = config('services.twilio.account_sid');
        $token = config('services.twilio.auth_token');
        try {
            $twilio = new Client($sid, $token);

            $verify_service_sid = !empty($twilio_sid) ? $twilio_sid : config('services.twilio.verify_service_sid');

            $verification_check = $twilio->verify->v2->services($verify_service_sid)
                ->verificationChecks
                ->create([
                        "to" => "+1" . $phone_number,
                        "code" => $code
                    ]
                );

            if($verification_check->status == 'approved') {
                return true;
            }

            return false;
        } catch (ConfigurationException $e) {
        } catch (TwilioException $e) {
            Log::error('EnrollmentController > sendTwilioCode - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @param $phoneNumber
     * @return array|null
     */
    function getCarrierInfo($phoneNumber)
    {
        $sid = config('services.twilio.account_sid');
        $token = config('services.twilio.auth_token');

        try {
            $client = new Client($sid, $token);

            $lookup = $client->lookups
                ->v1
                ->phoneNumbers($phoneNumber)
                ->fetch(["type" => ["carrier"]]);

            return [
                'carrier_name' => $lookup->carrier['name'] ?? null,
                'carrier_type' => $lookup->carrier['type'] ?? null,
                'mobile_country_code' => $lookup->carrier['mobile_country_code'] ?? null,
                'mobile_network_code' => $lookup->carrier['mobile_network_code'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error("Twilio Lookup failed: " . $e->getMessage());
            return null;
        }
    }

}
