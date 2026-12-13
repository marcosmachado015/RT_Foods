<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);                  // Ex.: Mussarela, Farinha de trigo
            $table->string('unit', 5);                    // un | kg
            $table->decimal('quantity', 10, 3);           // aceita 2,500 kg
            $table->decimal('unit_price', 10, 2);         // valor por unidade ou por kg
            $table->date('entry_date');                   // data de entrada
            $table->date('expiry_date')->nullable();      // data de validade
            $table->timestamps();

            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_items');
    }
};
