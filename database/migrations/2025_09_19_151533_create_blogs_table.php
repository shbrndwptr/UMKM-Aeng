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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index();
            $table->string('slug', 50)->unique();
            $table->string('title', 150)->index();
            $table->string('short_description');
            $table->longText('content');
            $table->string('thumbnail');
            $table->timestamp('post_date');
            $table->enum('status', ['Publish', 'Unpublish'])->default('Publish');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
