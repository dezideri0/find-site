<?php

namespace Database\Seeders;

use App\Models\Ponto;
use Illuminate\Database\Seeder;

class DescricoesSeeder extends Seeder
{
    public function run(): void
    {
        // textos baseados só no que está na sua tabela de mapeamento; revise e ajuste se quiser
        $descricoes = [
            'P01' => 'Parque com lago, pontes e áreas ao ar livre, ótimo para caminhar no fim da tarde e ver as capivaras que vivem por ali.',
            'P02' => 'Área verde no coração da cidade, com árvores nativas, canto de pássaros e trilha de caminhada.',
            'P03' => 'Espaço tradicional de manobras e encontros, ao lado da Paróquia N. Sra. da Luz, com feira livre às quintas-feiras.',
            'P04' => 'Parque às margens do Rio Atuba, com pista de caminhada e pedalada ao longo do rio.',
            'P05' => 'Polo gastronômico e turístico oficial de Pinhais, conhecido pela tradição artesanal e pela produção de bebidas locais.',
        ];

        foreach ($descricoes as $codigo => $texto) {
            Ponto::where('codigo', $codigo)->update(['descricao' => $texto]);
        }
    }
}