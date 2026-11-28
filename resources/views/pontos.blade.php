<x-find-layout titulo="Pontos turísticos">
    <h1>Pontos turísticos</h1>
    <p class="sub">Os 5 lugares de Pinhais que fazem parte da caça ao tesouro do FIND</p>

    <div class="grade">
        @foreach ($pontos as $ponto)
            <div class="card">
                <h2>{{ $ponto->nome }}</h2>
                <p class="local">📍 {{ $ponto->local }}</p>
                <p class="local">{{ $ponto->referencia }}</p>
                <p class="desc">{{ $ponto->descricao }}</p>
                <div class="recompensa">🏅 {{ $ponto->medalha->nome }} · +{{ $ponto->medalha->xp }} XP</div>
            </div>
        @endforeach
    </div>
</x-find-layout>