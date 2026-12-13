<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Um registro por dia trabalhado. Sem pagamento vinculado = pendente.
        Schema::create('staff_work_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_member_id')->constrained('staff_members')->cascadeOnDelete();
            $table->foreignId('staff_payment_id')->nullable()->constrained('staff_payments')->nullOnDelete();
            $table->date('work_date');
            $table->decimal('amount', 10, 2);   // valor do dia (diária + extras)
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['staff_member_id', 'work_date']); // não permite lançar o mesmo dia duas vezes
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_work_days');
    }
};
