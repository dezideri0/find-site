<?php

use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PontoController;
use App\Http\Controllers\RankingController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/pontos', [PontoController::class, 'index'])->name('pontos');   // pública
Route::get('/ranking', [RankingController::class, 'index'])->name('ranking'); // pública

Route::middleware(['auth', 'verified'])->group(function () {
   Route::redirect('dashboard', '/perfil')->name('dashboard');
    Route::get('perfil', [PerfilController::class, 'show'])->name('perfil'); // só logado
});

require __DIR__.'/settings.php';