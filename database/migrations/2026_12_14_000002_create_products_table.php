<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('products', function (Blueprint $table) { $table->id(); $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete(); $table->string('name', 160); $table->string('slug')->unique(); $table->string('sku', 80)->unique(); $table->text('description')->nullable(); $table->decimal('price', 12, 2); $table->decimal('compare_at_price', 12, 2)->nullable(); $table->unsignedInteger('stock')->default(0); $table->text('image_url')->nullable(); $table->boolean('is_featured')->default(false); $table->boolean('is_active')->default(true); $table->timestamps(); $table->index(['is_active', 'is_featured']); }); }
    public function down(): void { Schema::dropIfExists('products'); }
};
