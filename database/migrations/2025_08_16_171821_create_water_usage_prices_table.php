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
        Schema::create('water_usage_prices', function (Blueprint $table) {
            $table->id();
            $table->decimal('volume', 10, 2)->comment('in liter');
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('water_usage_prices');
    }
};
