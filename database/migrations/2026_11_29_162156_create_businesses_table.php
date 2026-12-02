<?php

use App\Enums\BusinessStatusEnum;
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
        Schema::create('businesses', function (Blueprint $table) {
            $table->uuid()->primary();
            $table->string('name', 255)->nullable(false)->unique();
            $table->text('slug')->unique();
            $table->string('email', 255)->nullable()->unique();
            $table->string('phone')->nullable()->unique();
            $table->text('address')->unique();
            $table->char('currency', 3)->default('PHP');
            $table->text('logo')->nullable();
            $table->text('status')->default(BusinessStatusEnum::default());
            $table->timestamps();

            $table->index([
                'status',
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
