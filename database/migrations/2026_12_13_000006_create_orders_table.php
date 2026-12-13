<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // quem registrou

            // Cliente
            $table->string('customer_name', 100);
            $table->string('customer_phone', 20)->nullable();

            // Tipo: delivery | retirada | salao
            $table->string('type', 20)->index();
            $table->string('address')->nullable();
            $table->string('table_number', 10)->nullable();

            // Status: recebido | preparo | entrega | retirada | concluido | cancelado
            $table->string('status', 20)->default('recebido')->index();
            $table->timestamp('status_changed_at')->nullable();

            // Pagamento
            $table->string('payment_method', 20);
            $table->decimal('change_for', 10, 2)->nullable();   // troco para
            $table->decimal('subtotal', 10, 2);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
