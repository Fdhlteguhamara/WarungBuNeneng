<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('unit_id')
                ->constrained('units')
                ->restrictOnDelete();

            $table->decimal('conversion_to_base', 14, 3);
            $table->decimal('purchase_price', 14, 2)->default(0);
            $table->decimal('sale_price', 14, 2)->default(0);

            $table->boolean('is_purchase_unit')->default(false);
            $table->boolean('is_sale_unit')->default(false);

            $table->timestamps();

            $table->unique(
                ['product_id', 'unit_id'],
                'product_units_product_unit_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_units');
    }
};
