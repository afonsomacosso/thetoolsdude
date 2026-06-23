<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('reviewer_name');
            $table->string('reviewer_email')->nullable();
            $table->decimal('rating', 3, 1);
            $table->text('content');
            $table->boolean('approved')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('user_reviews'); }
};
