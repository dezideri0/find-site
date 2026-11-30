<x-find-layout titulo="Início">
    <section class="hero">
        <img class="hero-logo" src="/logo-find.png" alt="FIND">
        <h1>Descubra Pinhais jogando</h1>
        <p class="sub">O FIND é uma caça ao tesouro urbana: leia QR Codes em pontos turísticos, resolva charadas e ganhe XP e medalhas.</p>
        <div class="botoes">
            <a class="botao" href="{{ route('pontos') }}">Ver pontos turísticos</a>
            <a class="botao sec" href="{{ route('ranking') }}">Ver ranking</a>
        </div>
    </section>

    <h2>Como funciona</h2>
    <div class="grade">
        <div class="card"><h3>1. Encontre o QR Code</h3><p>Vá até o ponto turístico e leia o QR Code afixado no local.</p></div>
        <div class="card"><h3>2. Resolva a charada</h3><p>Responda ao desafio sobre a história e a cultura do lugar.</p></div>
        <div class="card"><h3>3. Ganhe recompensas</h3><p>Acertou? Receba XP e uma medalha para a sua coleção.</p></div>
    </div>

    <h2>Duas versões</h2>
    <div class="grade">
        <div class="card"><h3>📱 Aplicativo</h3><p>É onde o jogo acontece: mapa, leitor de QR Code, charadas e medalhas.</p></div>
        <div class="card"><h3>🌐 Site</h3><p>Apresenta o FIND, mostra os pontos turísticos e reúne o seu perfil e o ranking geral.</p></div>
    </div>
</x-find-layout>