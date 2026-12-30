<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Semua produk lama otomatis berkondisi "baik".
            $table->string('condition', 20)->default('baik');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->index('condition');
            $table->index('supplier_id');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['condition']);
            $table->dropIndex(['supplier_id']);
            $table->dropColumn(['condition', 'supplier_id']);
        });
    }
};
