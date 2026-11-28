<?php

namespace App\Http\Controllers;

use App\Models\User;

class RankingController extends Controller
{
    public function index()
    {
        // with('medalhas') já busca as medalhas de todos de uma vez (evita 1 consulta por jogador)
        $jogadores = User::with('medalhas')
            ->orderByDesc('xp')   // maior XP primeiro
            ->orderBy('name')     // desempate: ordem alfabética
            ->get();

        return view('ranking', compact('jogadores'));
    }
}