<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menucategory', function (Blueprint $table) {
            $table->increments('catId');
            $table->string('catName', 255)->unique();
            $table->timestamp('dateCreated')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menucategory');
    }
};
