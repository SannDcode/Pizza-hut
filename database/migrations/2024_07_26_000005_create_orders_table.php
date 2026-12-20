<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('order_id');
            $table->string('email', 255);
            $table->string('firstName', 255);
            $table->string('lastName', 255);
            $table->string('phone', 15);
            $table->string('address', 200);
            $table->enum('pmode', ['Cash', 'QRIS', 'Card'])->default('Cash');
            $table->enum('payment_status', ['Pending', 'Successful', 'Rejected'])->default('Pending');
            $table->decimal('sub_total', 12, 2);
            $table->decimal('grand_total', 12, 2);
            $table->timestamp('order_date')->useCurrent();
            $table->enum('order_status', ['Pending', 'Completed', 'Cancelled', 'Processing', 'On the way'])->default('Pending');
            $table->string('cancel_reason', 255)->nullable();
            $table->string('note', 255)->default('');

            $table->foreign('email')->references('email')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
