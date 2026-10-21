<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('purchase_id')
                ->constrained('purchases')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('product_unit_id')
                ->constrained('product_units')
                ->restrictOnDelete();

            // Snapshot satuan dan konversi saat pembelian
            $table->decimal('conversion_to_base', 14, 3);

            // Jumlah dalam satuan yang dibeli
            $table->decimal('quantity', 14, 3);

            // Harga per satuan pembelian
            $table->decimal('unit_cost', 14, 2);

            // Jumlah dalam satuan dasar
            $table->decimal('quantity_base', 14, 3);

            // Total nilai baris pembelian
            $table->decimal('subtotal', 14, 2);

            $table->timestamps();

            $table->index(['purchase_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
