<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lançamentos manuais do caixa (despesas e entradas que não são pedidos)
        Schema::create('cash_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 3);                       // in | out
            $table->string('category', 30);
            $table->string('description', 150);
            $table->decimal('amount', 10, 2);
            $table->date('date');
            $table->string('payment_method', 20)->nullable();
            $table->timestamps();

            $table->index(['date', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_entries');
    }
};
