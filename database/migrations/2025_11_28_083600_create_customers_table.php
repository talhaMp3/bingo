<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100);
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password')->nullable();
            $table->text('profile_image')->nullable();
            $table->string('remember_token')->nullable();
            $table->timestamp('remember_expires')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->boolean('email_verified')->default(false);
            $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            $table->string('google_id')->nullable();
            $table->enum('login_type', ['email', 'google'])->default('email');
            $table->timestamps();

            $table->index('email');
            $table->index('google_id');
            $table->index('remember_token');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};