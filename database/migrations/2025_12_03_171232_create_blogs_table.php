<?php
// database/migrations/2025_12_03_000000_create_blogs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();

            // Basic info
            $table->string('title');
            $table->string('slug')->unique();

            // Category / label on top: NEWS / CYCLECITY
            $table->string('category')->nullable();      // e.g. "NEWS"
            $table->string('sub_category')->nullable();  // e.g. "CYCLECITY"

            // Banner image
            $table->string('banner_image')->nullable();  // e.g. "blog-details-banner.png"

            // Main content sections (use longText for flexibility)
            $table->longText('excerpt')->nullable();     // short intro, if needed
            $table->longText('content_top')->nullable(); // first big content block
            $table->longText('content_middle')->nullable();
            $table->longText('content_bottom')->nullable();

            // Two side images in the middle section
            $table->string('image_one')->nullable();     // "blog-details-img-1.png"
            $table->string('image_two')->nullable();     // "blog-details-img-2.png"

            // Quoted card block
            $table->text('quote_text')->nullable();
            $table->string('quote_author')->nullable();

            // Meta info
            $table->date('published_at')->nullable();
            $table->unsignedBigInteger('author_id')->nullable(); // link to users table if needed
            $table->boolean('is_published')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
