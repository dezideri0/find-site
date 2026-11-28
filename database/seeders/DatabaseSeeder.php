<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // a ordem importa: primeiro pontos, medalhas e jogadores; depois as descrições
        $this->call([
            FindSeeder::class,
            DescricoesSeeder::class,
        ]);
    }
}