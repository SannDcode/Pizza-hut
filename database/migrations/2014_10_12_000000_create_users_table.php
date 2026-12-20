<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('email', 255)->primary();
            $table->string('firstName', 255);
            $table->string('lastName', 255);
            $table->string('contact', 15);
            $table->string('password', 255);
            $table->timestamp('dateCreated')->useCurrent();
            $table->string('profile_image', 255)->default('default.jpg');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
