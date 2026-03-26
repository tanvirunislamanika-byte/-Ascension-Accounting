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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->unique();
            $table->string('image')->nullable();
            $table->string('education')->nullable();
            $table->string('country')->nullable();
            $table->enum('user_type', ['user', 'pro_user'])->default('user');
            $table->string('password');

            // Personal Info
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('present_address')->nullable();
            $table->string('present_city')->nullable();
            $table->string('present_country')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('nationality')->nullable();
            $table->string('passport_or_nid')->nullable();

            // Verification
            $table->boolean('is_verified')->default(0);

            // Laravel timestamps
            $table->timestamps();
            $table->softDeletes(); // optional: allows soft deletes
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
