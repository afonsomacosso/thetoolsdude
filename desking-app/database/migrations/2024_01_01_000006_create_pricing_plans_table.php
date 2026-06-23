<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('billing_period')->nullable(); // month, year, one-time
            $table->string('currency', 10)->default('USD');
            $table->json('features')->nullable();
            $table->string('affiliate_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('badge')->nullable(); // "Most Popular", "Best Value"
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pricing_plans'); }
};
