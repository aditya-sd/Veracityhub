<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController
{
    public function index(Request $request)
    {
        $date = $request->input('filter_date', now()->toDateString());

        return view('dashboard.index', [
            'date' => $date,
            'balance' => 32440.99,
            'planType' => 'Pro Monthly',
            'autoRecharge' => false,
            'softPulls' => 83,
            'matchRate' => 87.2,
            'blockedPhones' => 69,
            'activities' => [
                ['type' => 'Billing', 'message' => 'Card Charged - $35.00', 'time' => 'Today'],
                ['type' => 'API', 'message' => 'Soft Pull Match - 3 records', 'time' => 'Today'],
            ]
        ]);
    }


}
