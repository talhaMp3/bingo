<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_page', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image');
            $table->string('circle_image')->nullable();
            $table->text('heading');
            $table->text('description')->nullable();
            $table->string('primary_btn_text', 100)->nullable();
            $table->string('primary_btn_link')->nullable();
            $table->string('secondary_btn_text', 100)->nullable();
            $table->string('secondary_btn_link')->nullable();
            $table->json('features')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_page');
    }
};
