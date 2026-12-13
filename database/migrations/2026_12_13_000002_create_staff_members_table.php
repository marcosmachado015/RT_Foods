<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 20)->index();             // funcionario | freelancer
            $table->string('role', 60);                       // Função: pizzaiolo, motoboy, garçom...
            $table->string('phone', 20)->nullable();
            $table->string('document', 20)->nullable();       // CPF (opcional)
            $table->string('pix_key')->nullable();            // Chave PIX para pagamento
            $table->decimal('daily_rate', 10, 2)->default(0); // Valor da diária
            $table->date('started_at')->nullable();           // Data de início
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_members');
    }
};
