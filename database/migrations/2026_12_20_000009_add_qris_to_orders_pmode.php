<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `pmode` ENUM('Cash', 'QRIS', 'Card') NOT NULL DEFAULT 'Cash'");
    }

    public function down(): void
    {
        DB::statement("UPDATE `orders` SET `pmode` = 'Cash' WHERE `pmode` = 'QRIS'");
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `pmode` ENUM('Cash', 'Card') NOT NULL DEFAULT 'Cash'");
    }
};
