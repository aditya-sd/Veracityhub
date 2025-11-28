<?php

// tests/Fakes/FakeTrestleRepository.php
namespace Tests\Fakes;

class FakeTrestleRepository
{
    public array $payload = [
        'first_name' => 'Testy',
        'last_name'  => 'McTestface',
        'address_1'  => '123 Test Ln',
        'city'       => 'Tampa',
        'state'      => 'FL',
        'zip_code'   => '33601',
        'email'      => 'test@example.com',
    ];

    /** Controller calls: reversePhoneDataLookup($e164) */
    public function reversePhoneDataLookup(string $e164): array
    {
        return $this->payload;
    }
}

