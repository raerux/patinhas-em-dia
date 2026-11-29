<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // RF-006: registros de cuidados já realizados.
        Schema::create('cuidados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lembrete_id')->nullable()->constrained('lembretes')->nullOnDelete();
            $table->string('tipo', 20);
            $table->dateTime('realizado_em');
            $table->text('observacao')->nullable();
            $table->decimal('peso_kg', 6, 2)->nullable();
            $table->string('medicamento', 120)->nullable();
            $table->string('dose', 60)->nullable();
            $table->timestamps();

            $table->index(['pet_id', 'realizado_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuidados');
    }
};
