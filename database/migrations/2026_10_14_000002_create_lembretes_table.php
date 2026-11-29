<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // RF-010: lembretes pontuais ou recorrentes.
        Schema::create('lembretes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->string('titulo', 120);
            $table->string('tipo', 20);
            $table->dateTime('primeira_ocorrencia');
            $table->string('recorrencia', 10);
            $table->unsignedTinyInteger('intervalo_horas')->nullable();
            $table->date('termina_em')->nullable();
            $table->dateTime('proxima_ocorrencia')->nullable()->index();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        // Cada data/hora gerada por um lembrete é uma ocorrência (RF-011, RF-012).
        Schema::create('lembrete_ocorrencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lembrete_id')->constrained('lembretes')->cascadeOnDelete();
            $table->dateTime('previsto_para');
            $table->dateTime('concluida_em')->nullable();
            $table->dateTime('notificada_em')->nullable();
            $table->unsignedBigInteger('cuidado_id')->nullable();
            $table->timestamps();

            $table->unique(['lembrete_id', 'previsto_para']);
            $table->index(['concluida_em', 'previsto_para']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lembrete_ocorrencias');
        Schema::dropIfExists('lembretes');
    }
};
