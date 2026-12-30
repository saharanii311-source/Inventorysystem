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
            $table->string('sku', 50)->unique();
            $table->string('name');
            $table->string('category')->default('Umum');
            $table->decimal('stock', 12,2)->default(0);
            $table->decimal('minimum_stock', 12, 2)->default(0);
            $table->decimal('selling_price', 14, 2)->default(0);
            $table->timestamps();
            $table->index(['name', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
