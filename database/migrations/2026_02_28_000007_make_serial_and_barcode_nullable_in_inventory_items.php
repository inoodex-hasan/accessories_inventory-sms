<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('inventory_items')) {
            return;
        }

        // Keep unique indexes, only allow NULL values.
        DB::statement('ALTER TABLE `inventory_items` MODIFY `serial_number` VARCHAR(255) NULL');
        DB::statement('ALTER TABLE `inventory_items` MODIFY `barcode_data` VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('inventory_items')) {
            return;
        }

        DB::statement('ALTER TABLE `inventory_items` MODIFY `serial_number` VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE `inventory_items` MODIFY `barcode_data` VARCHAR(255) NOT NULL');
    }
};

