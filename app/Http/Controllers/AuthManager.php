<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthManager extends Controller
{
    function login(){
    return view('login');
    }

    function cadastro(){
        return view('cadastro');
    }

    function principal(){
        return view('principal');
    }

    function opcoes(){
        return view('opcoes');
    }

    function alterar(){
        return view('alterar');
    }

    function excluir(){
        return view('excluir');
    }

    function sugerir(){
        return view('sugerir');
    }

    function loginPost(Request $request) {
        
    $request->validate([
        'name' => 'required',
        'password' => 'required'
    ]);

    $credenciais = $request->only('name', 'password');
    if(Auth::attempt($credenciais)){

        return redirect()->intended(route('principal'));
        }
        return redirect(route('login'))->with("error", "Nome/Senha incorretos.");
    }

    function cadastroPost(Request $request){
        $request->validate([
            'name' => 'required',
            'password' => 'required'
    ]);

        $data['name'] = $request->name;
        $data['password'] = Hash::make($request->password);
        $user = User::create($data);
        if(!$user){
            return redirect(route('cadastro'))->with("error", "Falha ao completar o cadastro.");
        }
            return redirect()->intended(route('login'))->with("sucess", "Cadastro realizado.");
    }

    function logout(){
        return redirect(route('login'));
    }
}
