<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Cliente cadastrado (preenchido automaticamente ao registrar o pedido)
            $table->foreignId('customer_id')->nullable()->after('user_id')->constrained('customers')->nullOnDelete();

            // Momento em que o pedido ficou pronto (saiu da cozinha) - usado no tempo médio de preparo
            $table->timestamp('ready_at')->nullable()->after('status_changed_at');
        });

        // Cria os clientes a partir dos pedidos que já existem
        $orders = DB::table('orders')->orderBy('id')->get(['id', 'customer_name', 'customer_phone', 'address', 'created_at']);

        foreach ($orders as $order) {
            $query = DB::table('customers');
            $order->customer_phone
                ? $query->where('phone', $order->customer_phone)
                : $query->whereNull('phone')->whereRaw('LOWER(name) = ?', [mb_strtolower($order->customer_name)]);

            $customerId = $query->value('id');

            if (! $customerId) {
                $customerId = DB::table('customers')->insertGetId([
                    'name'       => $order->customer_name,
                    'phone'      => $order->customer_phone,
                    'address'    => $order->address,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->created_at,
                ]);
            }

            DB::table('orders')->where('id', $order->id)->update(['customer_id' => $customerId]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropColumn('ready_at');
        });
    }
};
