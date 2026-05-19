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
        Schema::create('umkm_product_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_product_sale_id')->constrained('umkm_product_sales')->cascadeOnDelete();
            $table->foreignId('umkm_product_id')->constrained('umkm_products')->restrictOnDelete();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('total', 10, 2);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umkm_product_sale_items');
    }
};
