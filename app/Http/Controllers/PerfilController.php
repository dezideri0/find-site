<?php

namespace App\Http\Controllers;

use App\Models\Medalha;
use App\Models\User;

class PerfilController extends Controller
{
    public function show()
    {
        $user = request()->user();                      // jogador logado
        $ganhas = $user->medalhas->pluck('id');         // ids das medalhas que ele já tem
        $medalhas = Medalha::with('ponto')->get();      // todas, pra mostrar também as que faltam

        // posição = quantos têm mais XP que ele + 1 (empatados dividem a mesma posição)
        $posicao = User::where('xp', '>', $user->xp)->count() + 1;

        return view('perfil', compact('user', 'ganhas', 'medalhas', 'posicao'));
    }
}