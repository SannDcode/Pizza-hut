<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menuitem', function (Blueprint $table) {
            $table->increments('itemId');
            $table->string('itemName', 255);
            $table->string('catName', 255);
            $table->decimal('price', 12, 0);
            $table->enum('status', ['Available', 'Unavailable'])->default('Available');
            $table->text('description');
            $table->string('image', 255);
            $table->timestamp('dateCreated')->useCurrent();
            $table->timestamp('updatedDate')->useCurrent()->useCurrentOnUpdate();
            $table->boolean('is_popular')->default(false);

            $table->index('catName');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menuitem');
    }
};
