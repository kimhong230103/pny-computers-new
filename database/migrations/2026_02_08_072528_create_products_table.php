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
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->integer('view')->default(0);
            $table->string('slug')->unique();
            $table->boolean('status')->default(true);
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('created_by');
            $table->decimal('original_price', 10, 2)->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('qty')->default(0);
            $table->decimal('discount', 5, 2)->default(0);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
