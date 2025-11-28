<?php
// tests/Fakes/FakeTwilioVerifyRepository.php
namespace Tests\Fakes;

class FakeTwilioVerifyRepository
{
    public bool $sendShouldFail = false;
    public bool $checkShouldPass = true;
    public ?array $carrier = ['carrier_name' => 'AT&T', 'carrier_type' => 'mobile'];

    /** Controller calls: sendTwilioCode($rawTenDigits, $verifySid) */
    public function sendTwilioCode(string $raw, string $sid)
    {
        if ($this->sendShouldFail) {
            return false; // controller treats bool false as failure
        }
        return ['sid' => 'VE_TEST_SID_123'];
    }

    /** Controller calls: checkTwilioCode($rawTenDigits, $code, $verifySid) */
    public function checkTwilioCode(string $raw, string $code, string $sid): bool
    {
        return $this->checkShouldPass;
    }

    /** Controller calls: getCarrierInfo($e164) */
    public function getCarrierInfo(string $e164): ?array
    {
        return $this->carrier;
    }
}

