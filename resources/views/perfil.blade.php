<x-find-layout titulo="Meu perfil">
    <h1>{{ $user->name }}</h1>
    <p class="sub">{{ $user->xp }} XP · {{ $posicao }}º no ranking</p>

    <h2>Medalhas ({{ $ganhas->count() }} de {{ $medalhas->count() }})</h2>

    <div class="grade estreita">
        @foreach ($medalhas as $medalha)
            @php $tem = $ganhas->contains($medalha->id); @endphp
            <div class="medalha {{ $tem ? '' : 'bloqueada' }}">
                <div class="icone">{{ $tem ? '🏅' : '🔒' }}</div>
                <div class="nome">{{ $medalha->nome }}</div>
                <div class="ponto">{{ $medalha->ponto->nome }}</div>
                <div class="xp">+{{ $medalha->xp }} XP</div>
            </div>
        @endforeach
    </div>
</x-find-layout>