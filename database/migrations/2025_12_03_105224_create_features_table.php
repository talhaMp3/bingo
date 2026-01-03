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
        Schema::create('features', function (Blueprint $table) {
            $table->id();

            // "feature" = small cards, "center" = main image block
            $table->enum('type', ['feature', 'center'])->default('feature');

            // For feature cards
            $table->string('title')->nullable();        // Wide Range of Bicycles
            $table->text('description')->nullable();    // Discover an extensive selection...
            $table->string('icon_path')->nullable();    // assets/images/feature-icon-1.png

            // For center image block
            $table->string('main_image_path')->nullable(); // assets/images/feature-cyclecity.png

            
            $table->enum('position', ['left', 'right', 'center'])->default('left');

            // Order within that position (1,2,...)
            $table->unsignedTinyInteger('sort_order')->default(0);

            // Section on/off per item
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
