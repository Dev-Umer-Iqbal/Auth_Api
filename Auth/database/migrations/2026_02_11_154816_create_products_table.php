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
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Category se link
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2); // Normal price
        $table->decimal('wholesale_price', 10, 2)->nullable(); // Lisa ke B2B clients ke liye
        $table->integer('stock_quantity')->default(0);
        $table->string('image')->nullable();
        $table->timestamps();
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
