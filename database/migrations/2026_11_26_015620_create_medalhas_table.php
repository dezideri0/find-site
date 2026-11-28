<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('medalhas', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ponto_id')->constrained('pontos')->cascadeOnDelete(); // liga a medalha ao ponto
    $table->unique('ponto_id');                // 1 medalha por ponto
    $table->string('nome');                    // Guardião das Águas
    $table->unsignedInteger('xp')->default(100);
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medalhas');
    }
};
