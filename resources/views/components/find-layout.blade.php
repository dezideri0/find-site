@props(['titulo' => 'FIND'])
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0e0e11">
    <title>{{ $titulo }} | FIND</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <style>
        /* paleta em variáveis: para mudar uma cor do site inteiro, basta trocar aqui */
        :root {
            --bg: #0e0e11;
            --surface: #1a1a1f;
            --surface-2: #232329;
            --borda: #2e2e36;
            --texto: #f4f4f5;
            --suave: #a1a1aa;
            --destaque: #00f88f;   /* verde da logo */
            --amarelo: #fcc844;    /* amarelo do pin da logo */
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; flex-direction: column;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif; line-height: 1.5;
            color: var(--texto);
            background: radial-gradient(900px 400px at 50% -120px, rgba(0, 248, 143, .12), transparent), var(--bg);
        }
        a { color: var(--destaque); }
        h1 { margin: 0 0 8px; }
        h2 { margin: 36px 0 16px; font-size: 1.35rem; }

        /* topo fixo com leve transparência */
        header {
            position: sticky; top: 0; z-index: 10;
            background: rgba(14, 14, 17, .85); backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--borda);
        }
        nav {
            max-width: 960px; margin: 0 auto; padding: 10px 16px;
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
        }
        .logo { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.3rem; text-decoration: none; color: var(--texto); }
        .logo img { height: 36px; width: auto; display: block; }
        .links { display: flex; gap: 4px; align-items: center; flex-wrap: wrap; }
        .links a, .sair {
            padding: 7px 12px; border-radius: 8px; text-decoration: none; color: var(--texto);
            background: none; border: 0; font: inherit; cursor: pointer;
        }
        .links a:hover, .sair:hover { background: var(--surface-2); color: var(--destaque); }

        main { flex: 1; width: 100%; max-width: 960px; margin: 0 auto; padding: 32px 16px; }
        footer { border-top: 1px solid var(--borda); text-align: center; color: var(--suave); font-size: .85rem; padding: 24px 16px; }

        .sub { color: var(--suave); margin-top: 0; }

        /* página inicial */
        .hero { padding: 40px 0 32px; text-align: center; }
        .hero-logo { display: block; width: 190px; max-width: 55%; height: auto; margin: 0 auto 20px; }
        .hero h1 { font-size: clamp(2rem, 6vw, 3rem); line-height: 1.15; margin-bottom: 12px; }
        .hero .sub { max-width: 560px; margin: 0 auto; font-size: 1.05rem; }
        .botoes { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 24px; justify-content: center; }
        .botao {
            display: inline-block; background: var(--destaque); color: #04140c !important; font-weight: 700;
            padding: 12px 22px; border-radius: 12px; text-decoration: none; transition: transform .15s, filter .15s;
        }
        .botao:hover { transform: translateY(-2px); filter: brightness(1.08); }
        .botao.sec { background: var(--surface-2); color: var(--texto) !important; border: 1px solid var(--borda); }

        /* grades responsivas: as colunas se ajustam sozinhas à largura da tela */
        .grade { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
        .grade.estreita { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }

        .card {
            background: var(--surface); border: 1px solid var(--borda); border-radius: 14px; padding: 18px;
            transition: transform .15s, border-color .15s;
        }
        .card:hover { transform: translateY(-3px); border-color: var(--destaque); }
        .card h2 { margin: 0 0 6px; font-size: 1.15rem; }
        .card h3 { margin: 0 0 6px; }
        .card p { margin: 0; color: #d4d4d8; }
        .local { color: var(--suave); font-size: .85rem; margin: 2px 0; }
        .desc { margin: 10px 0; }
        .recompensa { color: var(--amarelo); font-weight: 600; font-size: .9rem; }

        /* ranking */
        .jogador {
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
            background: var(--surface); border: 1px solid var(--borda); border-radius: 14px;
            padding: 14px 18px; margin-bottom: 10px;
        }
        .jogador.top { border-color: rgba(252, 200, 68, .45); background: linear-gradient(90deg, rgba(252, 200, 68, .09), var(--surface)); }
        .pos { font-size: 1.35rem; font-weight: 700; width: 2.6rem; }
        .info { flex: 1; min-width: 140px; }
        .nome { font-weight: 600; }
        .medalhas { font-size: .8rem; color: var(--suave); }
        .xp { font-weight: 700; color: var(--amarelo); }

        /* perfil: medalhas */
        .medalha { background: var(--surface); border: 1px solid var(--borda); border-radius: 14px; padding: 18px; text-align: center; }
        .medalha:not(.bloqueada) { border-color: rgba(252, 200, 68, .45); box-shadow: 0 0 24px rgba(252, 200, 68, .08); }
        .bloqueada { opacity: .4; }
        .icone { font-size: 2.2rem; }
        .ponto { font-size: .8rem; color: var(--suave); }

        @media (max-width: 480px) {
            .hero { padding: 28px 0 24px; }
            main { padding: 24px 16px; }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a class="logo" href="{{ route('home') }}"><img src="/icone-find.png" alt="FIND"><span>FIND</span></a>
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