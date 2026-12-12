<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->string('sku', 60)->unique();
            $table->text('description')->nullable();
            $table->json('specs')->nullable();
            $table->decimal('price', 12, 2);
            $table->integer('warranty_months')->default(12);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
