<?php
// tests/Pest.php
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(TestCase::class)->in('Feature', 'Unit', 'Deploy');
uses()->group('deploy')->in('Deploy');

// Optional: wrap each test in a transaction (rolls back if tests write)
// Note: requires InnoDB and that app code uses the default connection.
uses(DatabaseTransactions::class)->in('Deploy');

beforeEach(function () {
    $this->withHeader('Accept', 'application/json');
});
