<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();

            // Nomor dokumen pembelian yang unik
            $table->string('purchase_number', 50)->unique();

            // Tanggal pembelian
            $table->date('purchase_date');

            // Status dokumen
            $table->string('status', 20)->default('draft');

            // Total nilai pembelian
            $table->decimal('total_amount', 14, 2)->default(0);

            // Catatan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['purchase_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
