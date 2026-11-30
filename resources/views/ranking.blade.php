<x-find-layout titulo="Ranking">
    <h1>Ranking geral</h1>
    <p class="sub">Os jogadores com mais XP no FIND</p>

    @forelse ($jogadores as $jogador)
        <div class="jogador {{ $loop->iteration <= 3 ? 'top' : '' }}">
            <span class="pos">
        @if ($loop->iteration === 1) 🥇 @elseif ($loop->iteration === 2) 🥈 @elseif ($loop->iteration === 3) 🥉 @else {{ $loop->iteration }}º @endif
    </span>
            <div class="info">
                <div class="nome">{{ $jogador->name }}</div>
                <div class="medalhas">{{ $jogador->medalhas->count() }} medalhas</div>
            </div>
            <span class="xp">{{ $jogador->xp }} XP</span>
        </div>
    @empty
        <p>Nenhum jogador ainda.</p>
    @endforelse
</x-find-layout>