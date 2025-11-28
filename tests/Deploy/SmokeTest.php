<?php
// tests/Deploy/SmokeTest.php

use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use App\Models\ApiToken;

test('status JSON loads', function () {
    // If you don’t have /status.json yet, swap for /api/health
    getJson('/v2/health')->assertOk();
})->group('deploy');

test('verify.start demo path works', function () {
    $this->withHeader('X-Api-Token', '801ab102-807f-4831-b52c-fa4027b2ccfe')
        ->postJson('/v2/verify/start', ['phone_number' => '7777777777'])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('phone', '+17777777777');
})->group('deploy');

test('verify.carrier demo path works', function () {
    $this->withHeader('X-Api-Token', '801ab102-807f-4831-b52c-fa4027b2ccfe')
        ->postJson('/v2/verify/carrier', ['phone_number' => '7777777777'])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.carrier_name', 'Demo Carrier');
})->group('deploy');
