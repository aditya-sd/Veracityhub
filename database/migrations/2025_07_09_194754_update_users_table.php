<?php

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
        Schema::table('users', function (Blueprint $table) {
           $table->string('phone')->nullable();
           $table->string('address')->nullable();
           $table->string('city')->nullable();
           $table->string('state')->nullable();
           $table->string('zip_code')->nullable();
           $table->string('fd_request_id')->nullable();
           $table->integer('credit_score')->nullable();
           $table->integer('credit_card_debt')->nullable();
           $table->integer('mortgage_balance')->nullable();
           $table->integer('student_loan_balance')->nullable();
           $table->integer('collection_balance')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
