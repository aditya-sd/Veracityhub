<?php

// database/factories/PhoneVerificationFactory.php
namespace Database\Factories;

use App\Models\PhoneVerification;
use Illuminate\Database\Eloquent\Factories\Factory;

class PhoneVerificationFactory extends Factory
{
    protected $model = PhoneVerification::class;

    public function definition(): array
    {
        return [
            'phone_number'   => '+18135551212',
            'status'         => 'pending',
            'twilio_sid'     => null,
            'attempts'       => 0,
            'meta'           => null,
            'verified_at'    => null,
            'last_request_ip'=> '127.0.0.1',
            'created_at'     => now(),
            'updated_at'     => now(),
        ];
    }
}

