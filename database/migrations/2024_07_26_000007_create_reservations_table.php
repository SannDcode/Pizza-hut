<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->increments('reservation_id');
            $table->string('email', 255);
            $table->string('name', 255);
            $table->string('contact', 15);
            $table->integer('noOfGuests');
            $table->time('reservedTime');
            $table->date('reservedDate');
            $table->timestamp('reservedAt')->useCurrent();
            $table->enum('status', ['Pending', 'On Process', 'Completed', 'Cancelled'])->default('Pending');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
