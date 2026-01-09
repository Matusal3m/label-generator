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
            $table->foreignId('label_id')->nullable()->references('id')->on('labels');

            $table->string('code')->primary();
            $table->string('name');
            $table->integer('price');
            $table->string('unit');
            $table->timestamps();
        });

        Schema::create('labels', function (Blueprint $table) {
            $table->foreign('product_code')->references('code')->on('products');
            $table->string('path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
