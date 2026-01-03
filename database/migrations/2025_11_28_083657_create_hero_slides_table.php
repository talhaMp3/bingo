<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->string('btn1_text', 100)->nullable();
            $table->string('btn1_link')->nullable();
            $table->string('btn2_text', 100)->nullable();
            $table->string('btn2_link')->nullable();
            $table->string('badge_text', 50)->nullable();
            $table->string('price_text', 50)->nullable();
            $table->string('image');
            $table->integer('sort_order')->default(0);
            $table->enum('status', ['active', 'inactive'])->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
