<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ranking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ranking_post_id')->constrained('posts')->cascadeOnDelete();
            $table->foreignId('review_post_id')->constrained('posts')->cascadeOnDelete();
            $table->integer('position')->default(0);
            $table->string('badge')->nullable(); // "Best Choice", "Best for Small Business"
            $table->text('summary_override')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ranking_items'); }
};
