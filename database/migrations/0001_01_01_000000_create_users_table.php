<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the users table and Laravel's supporting authentication tables.
     */
    public function up(): void
    {
        // Store registered user accounts.
        Schema::create('users', function (Blueprint $table) {

            // Primary key for each user.
            $table->id('uid');

            // Username must be unique.
            $table->string('username', 30)->unique();

            // Password is stored as a hashed value by the application.
            $table->string('password');

            // Email address must be unique.
            $table->string('email', 100)->unique();

            // Automatically store creation and update timestamps.
            $table->timestamps();
        });


        // Laravel table used for password reset functionality.
        Schema::create('password_reset_tokens', function (Blueprint $table) {

            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });


        // Store database sessions used by the application.
        Schema::create('sessions', function (Blueprint $table) {

            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }


    /**
     * Remove the tables created by this migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};