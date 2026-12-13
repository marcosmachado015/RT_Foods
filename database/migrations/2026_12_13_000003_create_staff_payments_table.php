<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cada pagamento quita um grupo de dias trabalhados
        Schema::create('staff_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_member_id')->constrained('staff_members')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // quem registrou
            $table->date('paid_at');
            $table->date('period_start');
            $table->date('period_end');
            $table->unsignedInteger('days_count');
            $table->decimal('amount', 10, 2);
            $table->string('method', 20)->default('pix');     // pix | dinheiro | transferencia
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_payments');
    }
};
