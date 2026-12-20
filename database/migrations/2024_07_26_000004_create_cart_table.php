<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->increments('id');
            $table->string('itemName', 255);
            $table->decimal('price', 12, 0);
            $table->string('image', 255);
            $table->integer('quantity');
            $table->string('catName', 255);
            $table->string('email', 255);
            $table->decimal('total_price', 12, 2);

            $table->foreign('email')->references('email')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
