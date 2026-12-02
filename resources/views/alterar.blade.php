@extends('layout')
@section('title', 'Menu de Opções')

@section('content')
<div>
    <h1 class="ms-auto me-auto mt-3" style="width: 500px"><b>Alteração de Credênciais</b></h1>
    <h2 class="ms-auto me-auto mt-3" style="width: 500px"><small>Altere seu nome e senha.</small></h2>
    <form action="{{route('alterar.put')}}" method="POST" class="ms-auto me-auto mt-3" style="width: 500px">
        @csrf
        @method("PUT")
        <div class="mb-3 mt-3">
        <label class="form-label">Digite seu ID</label>
        <input type="text" name="id" class="form-control" placeholder="digite o seu ID" required>
        <div class="mb-3 mt-3">
        <label class="form-label">Novo Nome de Usuário</label>
        <input type="text" name="name" class="form-control" placeholder="Digite um nome" required>
        <div class="mb-3 mt-3">
        <label class="form-label">Nova Senha</label>
        <input type="password" name="password" class="form-control" placeholder="Digite uma senha" required>
        </div>
        <input type="submit" name="acacete" value="Alterar Dados" class="btn-solid theme-primary">
    </form>
    <a href="{{route('opcoes')}}" class="btn btn-dark">Voltar</a>
</div>
@endsection