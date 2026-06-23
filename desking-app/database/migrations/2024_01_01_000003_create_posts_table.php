<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['article', 'review', 'ranking', 'page'])->default('article');
            $table->enum('status', ['draft', 'published', 'scheduled'])->default('draft');
            $table->longText('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('featured_image_alt')->nullable();

            // SEO
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->json('seo_tags')->nullable();
            $table->string('canonical_url')->nullable();
            $table->boolean('noindex')->default(false);

            // Authors
            $table->foreignId('author_id')->nullable()->constrained('authors')->nullOnDelete();
            $table->foreignId('co_author_id')->nullable()->constrained('authors')->nullOnDelete();
            $table->foreignId('reviewed_by_id')->nullable()->constrained('authors')->nullOnDelete();

            // Review specific
            $table->string('software_name')->nullable();
            $table->string('software_logo')->nullable();
            $table->string('software_website')->nullable();
            $table->string('affiliate_url')->nullable();
            $table->decimal('rating', 3, 1)->nullable();
            $table->text('summary')->nullable();
            $table->json('pros')->nullable();
            $table->json('cons')->nullable();
            $table->text('verdict')->nullable();
            $table->string('software_category')->nullable();
            $table->decimal('starting_price')->nullable();
            $table->boolean('has_free_plan')->default(false);

            // Social / OG
            $table->string('og_image')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();

            $table->timestamp('published_at')->nullable();
            $table->integer('view_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('posts'); }
};
