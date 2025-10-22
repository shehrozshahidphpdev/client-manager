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
        Schema::create('clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('client_name');
            $table->string('email')->unique();
            $table->string('phone_no')->nullable();
            $table->string('whatsapp')->nullable();
            $table->enum('gender', ['Male', 'Female'])->nullable()->default('Male');
            $table->string('designation')->nullable();
            $table->string('city')->nullable();
            $table->string('country');
            $table->string('timezone');
            $table->string('industry')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};