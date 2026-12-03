<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('test', function(){
    return "teste";
});
Route::get('listar', [ApiController::class, 'listar']); // Lista todos os usuários na database
Route::post('cadastraAPI', [ApiController::class, 'cadastrarAPI']);
Route::put('alteraAPI', [ApiController::class, 'alterarAPI']);
Route::delete('excluiAPI', [ApiController::class, 'excluirAPI']);