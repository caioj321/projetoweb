<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    function alterarUsuario(Request $request){
    $user = User::find($request->id);
    $user->name=$request->name;
    $user->password=$request->password;
    $user->save();  
    if($user->save()){
        return redirect(route('opcoes'))->with("sucess", "Credênciais atualizadas com sucesso.");
    } else {
        return redirect(route('opcoes'))->with("error", "Falha ao atualizar usuário.");
        }
    }

    function excluirUsuario(Request $request){
        $user = User::destroy($request->id);
        if($user){
            return redirect(route('login'))->with("sucess", "Usuário deletado com sucesso.");
        } else {
            return redirect(route('principal'))->with("error", "Falha ao excluir usuário: Usuário Inexistente.");
        }
    }
}
