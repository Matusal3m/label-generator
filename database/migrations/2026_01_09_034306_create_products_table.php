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
            $table->string('code')->primary();
            $table->string('name');
            $table->integer('price');
            $table->string('unit');
            $table->timestamps();

            $table->foreignId('label_id')->nullable()->references('id')->on('labels');
        });

        Schema::create('labels', function (Blueprint $table) {
            $table->increments('id');
            $table->string('path');
            $table->foreignId('product_code')->references('code')->on('products');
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
