<?php

namespace Database\Seeders;

use App\Models\Medalha;
use App\Models\Ponto;
use App\Models\User;
use Illuminate\Database\Seeder;

class FindSeeder extends Seeder
{
    public function run(): void
    {
        // dados reais da tabela de mapeamento do relatório
        $pontos = [
            ['P01', 'Parque das Águas',    'Próximo ao lago principal',             'Parque das Águas',                           'Guardião das Águas'],
            ['P02', 'Bosque Municipal',    'Trilha de caminhada',                   'Bosque Municipal',                           'Explorador da Natureza'],
            ['P03', 'Praça do Skate',      'Próximo à Paróquia N. Sra. da Luz',     'Camilo di Lellis / Bairro Estância Pinhais', 'Radical de Pinhais'],
            ['P04', 'Parque Linear Atuba', 'Pista de caminhada',                    'Margem do Rio Atuba',                        'Trilheiro do Atuba'],
            ['P05', 'Rota da Cerveja',     'Polo gastronômico e turístico oficial', 'Parque das Águas',                           'Explorador da Rota'],
        ];

        foreach ($pontos as [$codigo, $nome, $ref, $local, $medalha]) {
            $ponto = Ponto::create([
                'codigo' => $codigo,
                'nome' => $nome,
                'referencia' => $ref,
                'local' => $local,
            ]);

            // cada ponto tem 1 medalha que vale 100 XP
            $ponto->medalha()->create(['nome' => $medalha, 'xp' => 100]);
        }

        // jogadores de exemplo (senha de todos: "password")
        $medalhas = Medalha::all();

        foreach (['Ana', 'Bruno', 'Carla', 'Diego', 'Elisa', 'Felipe'] as $nome) {
            $user = User::create([
                'name' => $nome,
                'email' => strtolower($nome).'@exemplo.com',
                'password' => 'password', // o model já embaralha (hash) sozinho
            ]);

            $ganhas = $medalhas->random(rand(1, 5));          // cada um ganhou de 1 a 5 medalhas
            $user->medalhas()->attach($ganhas->pluck('id'));  // grava na tabela medalha_user

            // XP = soma das medalhas, pra ficar coerente com o ranking
            $user->forceFill(['xp' => $ganhas->sum('xp')])->save();
        }
    }
}