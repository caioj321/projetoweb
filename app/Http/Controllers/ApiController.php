<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{

    function listar()
    {
        return User::all();
    }

    function cadastrarAPI(Request $request)
    {
        $rules = array(
            'name' => "required | min:2",
            'password' => "required"
        );
        $validation = Validator::make($request->all(), $rules);
        if ($validation->fails()) {
            return $validation->errors();
        } else {
            $user = new User();
            $user->name = $request->name;
            $user->password = $request->password;
            if ($user->save()) {
                return ["result" => "Usuário cadastrado."];
            } else {
                return ["result" => "Erro ao cadastrar."];
            }
        }
    }
    function alterarAPI(Request $request)
    {
        $rules = array(
            'id'=> "required",
            'name' => "required | min:2",
            'password' => "required"
        );
        $validation = Validator::make($request->all(), $rules);
        if ($validation->fails()) {
            return $validation->errors();
        } else {
            $user = User::find($request->id);
            $user->name = $request->name;
            $user->password = $request->password;
            $user->save();
            if ($user->save()) {
                return ["result" => "Alterado com sucesso."];
            } else {
                return ["result" => "Erro ao alterar."];
            }
        }
    }

    function excluirAPI(Request $request)
    {
        $rules = array(
            'id' => "required"
        );
        $validation = Validator::make($request->all(), $rules);
        if ($validation->fails()) {
            return $validation->errors();
        } else {
            $user = User::destroy($request->id);
            if ($user) {
                return ["result" => "Usuário excluido."];
            } else {
                return ["result" => "Erro ao excluir"];
            }
        }
    }
}
