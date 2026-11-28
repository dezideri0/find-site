<?php

namespace App\Http\Controllers;

use App\Models\Ponto;

class PontoController extends Controller
{
    public function index()
    {
        // with('medalha') busca a medalha de cada ponto de uma vez só
        $pontos = Ponto::with('medalha')->orderBy('codigo')->get();

        return view('pontos', compact('pontos'));
    }
}