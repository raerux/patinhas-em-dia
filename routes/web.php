<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ContaController;
use App\Http\Controllers\CuidadoController;
use App\Http\Controllers\HistoricoController;
use App\Http\Controllers\LembreteController;
use App\Http\Controllers\PainelController;
use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'painel' : 'login'));
Route::view('/privacidade', 'paginas.privacidade')->name('privacidade');

// Acesso (RF-001, RF-002, RF-003)
Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [RegisterController::class, 'create'])->name('register');
    Route::post('/cadastro', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/esqueci-a-senha', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/esqueci-a-senha', [PasswordResetController::class, 'store'])->name('password.email');
    Route::get('/redefinir-senha/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/redefinir-senha', [PasswordResetController::class, 'update'])->name('password.update');
});

// Telas internas exigem login (RNF-003)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/painel', PainelController::class)->name('painel');

    // Pets (RF-004, RF-005)
    Route::resource('pets', PetController::class);

    // Histórico e resumo em PDF (RF-008, RF-009)
    Route::get('/pets/{pet}/historico', [HistoricoController::class, 'index'])->name('pets.historico');
    Route::get('/pets/{pet}/resumo.pdf', [HistoricoController::class, 'resumo'])->name('pets.resumo');

    // Registros de cuidado (RF-006, RF-007)
    Route::get('/cuidados/novo', [CuidadoController::class, 'create'])->name('cuidados.create');
    Route::post('/cuidados', [CuidadoController::class, 'store'])->name('cuidados.store');
    Route::get('/cuidados/{cuidado}/editar', [CuidadoController::class, 'edit'])->name('cuidados.edit');
    Route::put('/cuidados/{cuidado}', [CuidadoController::class, 'update'])->name('cuidados.update');
    Route::delete('/cuidados/{cuidado}', [CuidadoController::class, 'destroy'])->name('cuidados.destroy');

    // Lembretes (RF-010, RF-011, RF-012)
    Route::resource('lembretes', LembreteController::class)->except('show');
    Route::post('/lembretes/{lembrete}/concluir', [LembreteController::class, 'concluirProxima'])->name('lembretes.concluir');
    Route::post('/ocorrencias/{ocorrencia}/concluir', [LembreteController::class, 'concluirOcorrencia'])->name('ocorrencias.concluir');

    // Minha conta (RF-013)
    Route::get('/conta', [ContaController::class, 'edit'])->name('conta.edit');
    Route::put('/conta', [ContaController::class, 'update'])->name('conta.update');
    Route::put('/conta/senha', [ContaController::class, 'senha'])->name('conta.senha');
    Route::delete('/conta', [ContaController::class, 'destroy'])->name('conta.destroy');
});
