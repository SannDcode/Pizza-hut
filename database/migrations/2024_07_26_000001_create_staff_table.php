<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->increments('id');
            $table->string('firstName', 50);
            $table->string('lastName', 50);
            $table->string('email', 100)->unique();
            $table->string('contact', 15)->nullable();
            $table->enum('role', ['superadmin', 'admin', 'delivery boy', 'waiter']);
            $table->string('password', 255);
            $table->timestamp('createdAt')->useCurrent();
            $table->timestamp('updatedAt')->useCurrent()->useCurrentOnUpdate();
            $table->string('profile_image', 255)->default('default.jpg');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
