<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Colaborador que faz entregas (aparece na lista de motoboys)
        Schema::table('staff_members', function (Blueprint $table) {
            $table->boolean('is_courier')->default(false)->after('role')->index();
        });

        // Motoboy que levou o pedido
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('courier_id')->nullable()->after('customer_id')
                ->constrained('staff_members')->nullOnDelete();
        });

        // Quem já está cadastrado como Motoboy ou Entregador vira motoboy automaticamente
        DB::table('staff_members')
            ->where(function ($q) {
                $q->whereRaw('LOWER(role) LIKE ?', ['%motoboy%'])
                  ->orWhereRaw('LOWER(role) LIKE ?', ['%entregador%']);
            })
            ->update(['is_courier' => true]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_id');
        });

        Schema::table('staff_members', function (Blueprint $table) {
            $table->dropColumn('is_courier');
        });
    }
};
