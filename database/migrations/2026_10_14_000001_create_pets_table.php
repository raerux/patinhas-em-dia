<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // RF-004 / RN-001: cada pet pertence a um único tutor.
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nome', 80);
            $table->string('especie', 30);
            $table->string('raca', 80)->nullable();
            $table->string('sexo', 10)->nullable();
            $table->date('data_nascimento')->nullable();
            $table->string('idade_aproximada', 40)->nullable();
            $table->decimal('peso_kg', 6, 2)->nullable();
            $table->string('foto_path')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
