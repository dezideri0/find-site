<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pontos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();        // P01, P02... (igual à tabela do relatório)
            $table->string('nome');                    // Parque das Águas
            $table->string('referencia')->nullable();  // "Próximo ao lago principal"
            $table->string('local')->nullable();       // bairro / região
            $table->text('descricao')->nullable();     // texto que aparece na página do site
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pontos');
    }
};