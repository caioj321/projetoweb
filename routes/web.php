<?php

use App\Http\Controllers\AuthManager;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});


Route::get('/login', [AuthManager::class, 'login'])->name('login');
Route::post('/login', [AuthManager::class, 'loginPost'])->name('login.post');
Route::get('/cadastro', [AuthManager::class, 'cadastro'])->name('cadastro');
Route::post('/cadastro', [AuthManager::class, 'cadastroPost'])->name('cadastro.post');
Route::post('/logout', [AuthManager::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function(){

Route::get('/principal', [AuthManager::class, 'principal'])->name('principal');
Route::get('/opcoes', [AuthManager::class, 'opcoes'])->name('opcoes');
Route::get('/opcoes/alterar', [AuthManager::class, 'alterar'])->name('alterar');
Route::put('/opcoes/alterar', [UserController::class, 'alterarUsuario'])->name('alterar.put');
Route::get('/opcoes/excluir', [AuthManager::class, 'excluir'])->name('excluir');
Route::delete('/opcoes/excluir', [UserController::class, 'excluirUsuario'])->name('excluir.delete');
Route::get('/livro', [LivroController::class, 'listarLivro'])->name('livro');
Route::get('livro/sugerir', [AuthManager::class, 'sugerir'])->name('sugerir');
Route::post('livro/sugerir', [LivroController::class, 'adicionarLivro'])->name('sugerir.post');
});

    