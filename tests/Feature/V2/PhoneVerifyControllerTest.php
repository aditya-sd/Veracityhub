<?php

// tests/Feature/V2/PhoneVerifyControllerTest.php
use App\Models\PhoneVerification;
use Illuminate\Support\Facades\Route;
use Mockery;
use Tests\Fakes\FakeTwilioVerifyRepository;
use Tests\Fakes\FakeTrestleRepository;

use function Pest\Laravel\{postJson, assertDatabaseHas, assertDatabaseMissing, travelTo};

beforeEach(function () {
    // Force production env to exercise throttle logic in start()
    config()->set('app.env', 'production');

    // Bind fakes
    $this->twilio = new FakeTwilioVerifyRepository();
    $this->trestle = new FakeTrestleRepository();
    $this->app->instance(App\Repositories\TwilioVerifyRepository::class, $this->twilio);
    $this->app->instance(App\Repositories\TrestleRepository::class, $this->trestle);

    // Inject authed_token like your auth middleware would
    Route::middleware(function ($request, $next) {
        $request->attributes->set('authed_token', (object)['twilio_verify_sid' => 'VSID_TEST_ABC']);
        return $next($request);
    })->group(function () {
        // If your app loads routes/api.php automatically, you don't need to re-declare routes here.
        // Keep this group to ensure the attribute is added.
    });

    // Mock ResponseMapper::build to pass through context unchanged
    // NOTE: alias mock must be defined before class is loaded
    Mockery::mock('alias:App\Support\ResponseMapper')
        ->shouldReceive('build')
        ->andReturnUsing(fn ($endpoint, $context, $apiTokenId) => $context);
});

/** =========================
 *  start()
 *  POST /api/verify/start
 *  ========================= */
test('start: validation fails without phone_number', function () {
    postJson('/api/verify/start', [])->assertStatus(422);
});

test('start: demo path returns canned success', function () {
    postJson('/api/verify/start', ['phone_number' => '7777777777'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'status'  => 'pending',
            'phone'   => '+17777777777',
        ]);
});

test('start: first request creates pending record, returns carrier + sid', function () {
    $res = postJson('/api/verify/start', ['phone_number' => '8135551212'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'status'  => 'pending',
            'message' => 'Verification code sent.',
            'phone'   => '+18135551212',
            'carrier_name' => 'AT&T',
            'carrier_type' => 'mobile',
        ]);

    assertDatabaseHas('phone_verifications', [
        'phone_number' => '+18135551212',
        'status'       => 'pending',
        'twilio_sid'   => 'VE_TEST_SID_123',
    ]);
});

test('start: throttles second request within two minutes', function () {
    PhoneVerification::factory()->create([
        'phone_number' => '+18135551212',
        'status'       => 'pending',
        'created_at'   => now(), // within 2 minutes
    ]);

    postJson('/api/verify/start', ['phone_number' => '8135551212'])
        ->assertStatus(400)
        ->assertJson([
            'success' => false,
            'message' => 'We recently sent a verification code to this phone number. Please wait 2 minutes before trying again.',
        ]);
});

test('start: allows retry after two minutes and resets pending', function () {
    PhoneVerification::factory()->create([
        'phone_number' => '+18135551212',
        'status'       => 'pending',
        'created_at'   => now()->subMinutes(3),
    ]);

    postJson('/api/verify/start', ['phone_number' => '8135551212'])
        ->assertOk()
        ->assertJson(['success' => true, 'status' => 'pending']);
});

test('start: returns 400 when Twilio send fails', function () {
    $this->twilio->sendShouldFail = true;

    postJson('/api/verify/start', ['phone_number' => '8135551212'])
        ->assertStatus(400)
        ->assertJson([
            'success' => false,
            'status'  => 'pending',
            'message' => 'Failed to send verification code.',
            'phone'   => '+18135551212',
        ]);
});

/** =========================
 *  complete()
 *  POST /api/verify/complete
 *  ========================= */
test('complete: validation fails without required fields', function () {
    postJson('/api/verify/complete', [])->assertStatus(422);
});

test('complete: demo path returns canned verified payload', function () {
    postJson('/api/verify/complete', ['phone_number' => '7777777777', 'code' => '123456'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Code verified successfully.',
            'data' => ['status' => 'verified'],
        ]);
});

test('complete: errors when no pending record exists', function () {
    postJson('/api/verify/complete', ['phone_number' => '8135551212', 'code' => '123456'])
        ->assertStatus(400)
        ->assertJson(['success' => false, 'message' => 'No pending verification for this phone number.']);
});

test('complete: invalid code returns 400 and increments attempts', function () {
    PhoneVerification::factory()->create([
        'phone_number' => '+18135551212',
        'status'       => 'pending',
        'attempts'     => 0,
    ]);

    $this->twilio->checkShouldPass = false;

    postJson('/api/verify/complete', ['phone_number' => '8135551212', 'code' => '000000'])
        ->assertStatus(400)
        ->assertJson(['success' => false, 'message' => 'Invalid code.']);

    expect(PhoneVerification::where('phone_number', '+18135551212')->value('attempts'))->toBe(1);
});

test('complete: valid code appends trestle data, marks verified, returns payload', function () {
    PhoneVerification::factory()->create([
        'phone_number' => '+18135551212',
        'status'       => 'pending',
        'attempts'     => 0,
    ]);

    $res = postJson('/api/verify/complete', [
        'phone_number' => '8135551212',
        'code'         => '123456',
        'data'         => ['foo' => 'bar'], // optional meta provided by client (if you merge it later)
    ])->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Code verified successfully.',
            'data'    => [
                'phone'  => '+18135551212',
                'status' => 'verified',
            ],
        ]);

    $pv = PhoneVerification::where('phone_number', '+18135551212')->first();
    expect($pv->status)->toBe('verified');
    expect($pv->verified_at)->not->toBeNull();
    expect($pv->meta)->toMatchArray($this->trestle->payload);
});

/** =========================
 *  carrierInfo()
 *  POST /api/verify/carrier
 *  ========================= */
test('carrierInfo: validation fails without phone_number', function () {
    postJson('/api/verify/carrier', [])->assertStatus(422);
});

test('carrierInfo: demo path returns canned carrier info', function () {
    postJson('/api/verify/carrier', ['phone_number' => '7777777777'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                'carrier_name' => 'Demo Carrier',
                'carrier_type' => 'mobile',
            ],
        ]);
});

test('carrierInfo: success returns carrier payload', function () {
    $this->twilio->carrier = ['carrier_name' => 'Verizon', 'carrier_type' => 'mobile'];

    postJson('/api/verify/carrier', ['phone_number' => '8135551212'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'data' => ['carrier_name' => 'Verizon', 'carrier_type' => 'mobile'],
            'message' => 'Carrier info retrieved.',
        ]);
});

test('carrierInfo: failure returns 400 and message', function () {
    $this->twilio->carrier = null;

    postJson('/api/verify/carrier', ['phone_number' => '8135551212'])
        ->assertStatus(400)
        ->assertJson(['success' => false, 'message' => 'Failed to fetch carrier info.']);
});

/** =========================
 *  dataAppend()
 *  POST /api/data/append
 *  ========================= */
test('dataAppend: validation fails without phone_number', function () {
    postJson('/api/data/append', [])->assertStatus(422);
});

test('dataAppend: demo path returns mapped demo payload', function () {
    postJson('/api/data/append', ['phone_number' => '7777777777'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data Appended',
            'data' => ['status' => 'verified'],
        ]);
});

test('dataAppend: existing meta short-circuit returns mapped data without trestle call', function () {
    PhoneVerification::factory()->create([
        'phone_number' => '+18135551212',
        'status'       => 'verified',
        'meta'         => ['first_name' => 'Cached', 'last_name' => 'User'],
        'verified_at'  => now()->subDay(),
    ]);

    postJson('/api/data/append', ['phone_number' => '8135551212'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data Appended',
            'data'    => [
                'phone'  => '+18135551212',
                'status' => 'verified',
                'meta'   => ['first_name' => 'Cached', 'last_name' => 'User'],
            ],
        ]);
});

test('dataAppend: fresh record pulls trestle, sets verified, returns mapped payload', function () {
    postJson('/api/data/append', ['phone_number' => '8135551212'])
        ->assertOk()
        ->assertJson([
            'success' => true,
            'data'    => [
                'phone'  => '+18135551212',
                'status' => 'verified',
                'meta'   => [
                    'first_name' => 'Testy',
                    'last_name'  => 'McTestface',
                ],
            ],
        ]);

    $pv = PhoneVerification::where('phone_number', '+18135551212')->first();
    expect($pv->status)->toBe('verified');
    expect($pv->verified_at)->not->toBeNull();
    expect($pv->meta)->toMatchArray($this->trestle->payload);
});

