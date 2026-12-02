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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid()->primary();
            $table->foreignUuid('business_id')->references('uuid')->on('businesses')->cascadeOnDelete();
            $table->string('name', 255);
            $table->text('sku')->unique();
            $table->text('description')->nullable();
            $table->string('unit'); // pcs, kg, box
            $table->boolean('is_active')->default(true);
            $table->decimal('price', 12, 2)->default(0.00);
            $table->decimal('cost', 12, 2)->default(0.00);
            $table->integer('quantity')->default(0);
            $table->integer('reorder_level')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
