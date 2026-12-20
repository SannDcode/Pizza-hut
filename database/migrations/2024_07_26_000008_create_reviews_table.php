<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->increments('review_id');
            $table->string('email', 255);
            $table->unsignedInteger('order_id')->nullable();
            $table->integer('rating');
            $table->text('review_text')->nullable();
            $table->date('review_date')->nullable();
            $table->enum('status', ['approved', 'pending', 'rejected'])->default('pending');
            $table->text('response')->nullable();

            $table->foreign('email')->references('email')->on('users')->onDelete('cascade');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
