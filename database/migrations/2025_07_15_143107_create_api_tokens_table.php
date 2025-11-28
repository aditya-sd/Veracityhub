<?php

use App\Models\ApiToken;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->uuid('token')->unique();
            $table->integer('daily_request_limit')->default(100)->nullable();
            $table->integer('todays_total_requests')->default(0)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        //create token
        $api_token = new ApiToken();
        $api_token->name = 'FirstClient';
        $api_token->token = \Illuminate\Support\Str::uuid();
        $api_token->daily_request_limit = 100;
        $api_token->save();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_tokens');
    }
};
