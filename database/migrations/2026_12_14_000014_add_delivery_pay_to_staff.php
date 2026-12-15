<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Forma de pagamento do colaborador: por diária ou por entrega
        Schema::table('staff_members', function (Blueprint $table) {
            $table->string('pay_type', 10)->default('diaria')->after('is_courier'); // diaria | entrega
        });

        // Pagamento por entrega: quantas entregas o pagamento quitou
        Schema::table('staff_payments', function (Blueprint $table) {
            $table->unsignedInteger('deliveries_count')->nullable()->after('days_count');
        });

        // Pedido entregue já pago ao motoboy (evita pagar a mesma entrega duas vezes)
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('courier_payment_id')->nullable()->after('courier_id')
                ->constrained('staff_payments')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_payment_id');
        });

        Schema::table('staff_payments', function (Blueprint $table) {
            $table->dropColumn('deliveries_count');
        });

        Schema::table('staff_members', function (Blueprint $table) {
            $table->dropColumn('pay_type');
        });
    }
};
