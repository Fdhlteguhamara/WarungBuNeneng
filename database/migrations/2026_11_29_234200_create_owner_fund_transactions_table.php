<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('owner_fund_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->decimal('amount', 14, 2);
            $table->date('occurred_at');
            $table->text('note')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['occurred_at', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('owner_fund_transactions');
    }
};
