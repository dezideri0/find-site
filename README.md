# FIND — Site

Site do **FIND**, uma caça ao tesouro urbana pelos pontos turísticos de Pinhais (PR).
O jogo acontece no aplicativo; o site apresenta o projeto, mostra os pontos turísticos
e reúne o perfil dos jogadores (XP e medalhas) e o ranking geral.

Projeto final da disciplina de Programação de Aplicações Web (IFPR).
Autor: Nicolas Luz Dezidério.

## Funcionalidades
- Página inicial apresentando o FIND
- Pontos turísticos (5 pontos de Pinhais, cada um com sua medalha)
- Cadastro e login de jogadores
- Perfil com XP, posição no ranking e medalhas conquistadas
- Ranking geral por XP
- Layout responsivo (celular, tablet e PC)

## Tecnologias
- Back-end: PHP com Laravel 13 (Livewire starter kit para autenticação)
- Banco de dados: MySQL / MariaDB
- Front-end: Blade (templates do Laravel) e CSS

## Como rodar
Requisitos: PHP, Composer, Node.js e um servidor MySQL/MariaDB.

```bash
git clone https://github.com/dezideri0/find-site.git
cd find-site
composer install
npm install
npm run build
cp .env.example .env        # no Windows (cmd): copy .env.example .env
php artisan key:generate
```

Crie um banco vazio chamado `find_site` e ajuste estas linhas no `.env`:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=find_site
DB_USERNAME=root
DB_PASSWORD=
```

Crie as tabelas e os dados de exemplo, e inicie o servidor:

```bash
php artisan migrate --seed
php artisan serve
```

Abra http://localhost:8000.

## Contas de exemplo
Todas com a senha `password`: `ana@exemplo.com`, `bruno@exemplo.com`,
`carla@exemplo.com`, `diego@exemplo.com`, `elisa@exemplo.com`, `felipe@exemplo.com`.

## Estrutura do banco
- `users`: jogadores (inclui a coluna `xp`)
- `pontos`: pontos turísticos
- `medalhas`: uma medalha por ponto
- `medalha_user`: quais medalhas cada jogador conquistou

> Neste projeto o XP e as medalhas dos jogadores são dados de exemplo (seeders).
> A integração em tempo real com o aplicativo fica como trabalho futuro.