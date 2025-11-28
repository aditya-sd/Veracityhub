<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $user = new \App\Models\User();
        $user->name = 'Demo';
        $user->email = 'tech@demo.com';
        $user->password = Hash::make('aA12345$');
        $user->save();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
