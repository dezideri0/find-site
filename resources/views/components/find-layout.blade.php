@props(['titulo' => 'FIND'])
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo }} | FIND</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, sans-serif;
            background: #18181b;
            color: #fafafa;
        }

        a {
            color: #facc15;
        }

        header {
            background: #27272a;
        }

        nav {
            max-width: 900px;
            margin: 0 auto;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .logo {
            font-weight: 800;
            font-size: 1.3rem;
            text-decoration: none;
        }

        .links {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .links a {
            text-decoration: none;
            color: #fafafa;
        }

        .links a:hover {
            color: #facc15;
        }

        main {
            max-width: 900px;
            margin: 0 auto;
            padding: 24px 16px;
        }

        footer {
            text-align: center;
            color: #a1a1aa;
            font-size: .85rem;
            padding: 24px 16px;
        }

        .sub {
            color: #a1a1aa;
            margin-top: 0;
        }

        .hero {
            padding: 32px 0;
        }

        .hero h1 {
            font-size: 2rem;
            margin: 0 0 8px;
        }

        .botoes {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 16px;
        }

        .botao {
            display: inline-block;
            background: #facc15;
            color: #18181b !important;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
        }

        .botao.sec {
            background: #27272a;
            color: #fafafa !important;
        }

        /* grade responsiva: as colunas se ajustam sozinhas à largura da tela */
        .grade {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }

        .card {
            background: #27272a;
            border-radius: 12px;
            padding: 16px;
        }

        .card h3 {
            margin: 0 0 6px;
        }

        .card p {
            margin: 0;
            color: #d4d4d8;
            line-height: 1.4;
        }

        /* estilos usados pelas páginas de pontos, ranking e perfil */
        .grade.estreita {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }

        .card h2 {
            margin: 0 0 4px;
            font-size: 1.15rem;
        }

        .local {
            color: #a1a1aa;
            font-size: .85rem;
            margin: 2px 0;
        }

        .desc {
            margin: 10px 0;
            line-height: 1.4;
        }

        .recompensa {
            color: #facc15;
            font-weight: 600;
            font-size: .9rem;
        }

        .jogador {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            background: #27272a;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 10px;
        }

        .pos {
            font-size: 1.25rem;
            font-weight: 700;
            width: 2.5rem;
        }

        .info {
            flex: 1;
            min-width: 140px;
        }

        .nome {
            font-weight: 600;
        }

        .medalhas {
            font-size: .8rem;
            color: #a1a1aa;
        }

        .xp {
            font-weight: 700;
            color: #facc15;
        }

        .medalha {
            background: #27272a;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
        }

        .bloqueada {
            opacity: .4;
        }

        .icone {
            font-size: 2rem;
        }

        .ponto {
            font-size: .8rem;
            color: #a1a1aa;
        }

        .sair {
            background: none;
            border: 0;
            padding: 0;
            font: inherit;
            color: #fafafa;
            cursor: pointer;
        }

        .sair:hover {
            color: #facc15;
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <a class="logo" href="{{ route('home') }}">FIND</a>
            <div class="links">
                <a href="{{ route('pontos') }}">Pontos</a>
                <a href="{{ route('ranking') }}">Ranking</a>
                {{-- @auth = quem está logado; @else = visitante --}}
                @auth
                <a href="{{ route('perfil') }}">Meu perfil</a>
                {{-- logout precisa ser POST com @csrf (proteção contra requisições forjadas) --}}
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="sair">Sair</button>
                </form>
                @else
                <a href="{{ route('login') }}">Entrar</a>
                <a href="{{ route('register') }}">Cadastrar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        {{-- $slot = o conteúdo de cada página entra aqui --}}
        {{ $slot }}
    </main>

    <footer>FIND · Projeto de Programação de Aplicações Web · IFPR</footer>
</body>

</html>