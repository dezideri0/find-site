<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // up = o que acontece quando rodamos "migrate"
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // XP total do jogador: número inteiro sem sinal, começa em 0
            $table->unsignedInteger('xp')->default(0);
        });
    }

    // down = como desfazer (usado no "migrate:rollback")
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('xp');
        });
    }
};
