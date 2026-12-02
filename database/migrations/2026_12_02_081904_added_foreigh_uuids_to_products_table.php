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
        Schema::table('products', function (Blueprint $table) {
            $table->foreignUuid('category_id')->nullable()->references('uuid')->on('categories')->cascadeOnDelete();
            $table->foreignUuid('supplier_id')->nullable()->references('uuid')->on('suppliers')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id', 'supplier_id']);
            $table->dropColumn(['category_id', 'supplier_id']);
        });
    }
};
