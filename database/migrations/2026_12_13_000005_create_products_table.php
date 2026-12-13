<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Itens do cardápio (pizzas, sanduíches e outros)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20)->index();      // pizza | sanduiche | outro
            $table->string('name', 100);                   // Sabor / nome do item
            $table->text('ingredients')->nullable();       // Lista de ingredientes (JSON)
            $table->decimal('price', 10, 2);               // Valor de venda
            $table->decimal('cost', 10, 2)->default(0);    // Custo do item
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->timestamps();

            $table->unique(['category', 'name']);          // não repete o mesmo sabor na mesma categoria
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
