<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();

            // Sabor 1 e sabor 2 (meio a meio). Se o produto for apagado, o pedido mantém a descrição.
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('second_product_id')->nullable()->constrained('products')->nullOnDelete();

            $table->string('category', 20);                    // pizza | sanduiche | outro
            $table->string('description');                     // ex.: Pizza ½ Calabresa + ½ Quatro Queijos
            $table->string('border', 60)->nullable();          // borda escolhida
            $table->decimal('border_price', 10, 2)->default(0);
            $table->decimal('base_price', 10, 2);              // preço automático (maior sabor)
            $table->decimal('unit_price', 10, 2);              // preço usado (pode ter sido editado)
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->string('notes')->nullable();               // ex.: sem cebola
            $table->decimal('total', 10, 2);                   // (unit_price + border_price) x quantidade
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
