<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mesas do salão
        Schema::create('salon_tables', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('number')->unique();
            $table->unsignedTinyInteger('seats')->default(4);
            $table->string('area', 40)->nullable();   // Ex.: Salão, Varanda
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salon_tables');
    }
};
