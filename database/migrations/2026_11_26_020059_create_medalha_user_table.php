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
        Schema::create('medalha_user', function (Blueprint $table) {
    $table->id();
    // chaves estrangeiras: se o usuário ou a medalha for apagado, a ligação some junto
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('medalha_id')->constrained()->cascadeOnDelete();
    $table->timestamps();                      // created_at = quando o jogador conquistou
    $table->unique(['user_id', 'medalha_id']); // impede ganhar a mesma medalha duas vezes
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medalha_user');
    }
};
