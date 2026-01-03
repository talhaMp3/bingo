<?php
// database/migrations/2025_12_03_000002_create_blog_comments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blog_comments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('blog_id')->constrained('blogs')->onDelete('cascade');

            // For replies
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('blog_comments')->onDelete('cascade');

            // Commenter info (public form in HTML)
            $table->string('name');
            $table->string('email');
            $table->text('comment');

            // Moderation
            $table->boolean('is_approved')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_comments');
    }
};
