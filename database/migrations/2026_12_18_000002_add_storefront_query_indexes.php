<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['is_active', 'created_at', 'id'], 'products_active_created_idx');
            $table->index(['category_id', 'is_active', 'created_at', 'id'], 'products_category_active_created_idx');
            $table->index(['category_id', 'is_active', 'updated_at', 'id'], 'products_category_active_updated_idx');
            $table->index(['is_active', 'is_featured', 'updated_at'], 'products_featured_updated_idx');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_active_created_idx');
            $table->dropIndex('products_category_active_created_idx');
            $table->dropIndex('products_category_active_updated_idx');
            $table->dropIndex('products_featured_updated_idx');
        });
    }
};
