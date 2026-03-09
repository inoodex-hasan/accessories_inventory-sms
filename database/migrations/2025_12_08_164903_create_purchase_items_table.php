<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('purchase_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
        $table->foreignId('product_id')->constrained();
        $table->integer('qty')->default(1);
        $table->string('barcode_data')->unique()->nullable();
        $table->string('serial_number')->unique()->nullable();
        $table->decimal('unit_price', 12, 2);
        $table->decimal('total_price', 12, 2)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
