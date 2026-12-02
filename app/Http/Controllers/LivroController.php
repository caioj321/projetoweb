<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class LivroController extends Controller
{
function listarLivro(){
    $livros = Livro::all();

    return view('livro', compact('livros'));
}
function adicionarLivro(Request $request){
    $data = new Livro();
    $data->titulo=$request->titulo;
    $data->autor=$request->autor;
    $data->nPaginas=$request->nPaginas;

    if($data->save()){
        return redirect(route('principal'))->with("sucess", "Livro adicionado com sucesso, consulte o acervo.");
    } else {
         redirect(route('principal'))->with("error", "Erro ao sugerir livro, tente novamente.");
        }
    }
}