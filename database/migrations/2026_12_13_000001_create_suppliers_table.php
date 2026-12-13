<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // Razão social / nome
            $table->string('trade_name')->nullable();     // Nome fantasia
            $table->string('document', 20)->nullable();   // CNPJ ou CPF
            $table->string('category', 30)->index();      // insumos, bebidas, embalagens...
            $table->string('contact_name')->nullable();   // Pessoa de contato
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
