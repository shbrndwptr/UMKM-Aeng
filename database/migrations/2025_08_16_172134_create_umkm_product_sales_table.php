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
        Schema::create('umkm_product_sales', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index()->unique();
            $table->foreignId('umkm_id')->constrained('umkms')->restrictOnDelete();
            $table->foreignId('umkm_user_id')->constrained('umkm_users')->restrictOnDelete();
            $table->string('customer_name')->nullable();
            $table->dateTime('transaction_date');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_rates', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->decimal('payment_amount', 10, 2);
            $table->decimal('return_amount', 10, 2);
            $table->enum('status', ['Unpaid', 'Paid'])->default('Unpaid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umkm_product_sales');
    }
};
