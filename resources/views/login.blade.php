@extends('layout')
@section('title', 'Login')

@section('content')
<div>
    <div class="container">
    <div class="mt-5">
      @if($errors->any())
      <div class="col-12">
        @foreach($errors->all() as $error)
          <div class="alert alert-danger">{{$error}}</div>
          @endforeach
      </div>
      @endif

      @if(session()->has('error'))
          <div class="alert alert-danger">{{session('error')}}</div>
      @endif
            @if(session()->has('sucess'))
          <div class="alert alert-sucess">{{session('sucess')}}</div>
      @endif
    </div>
    <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <h1 class="ms-auto me-auto mt-3" style="width: 500px"><b>Biblioteca WebTes</b></h1>
    <form action="{{route('login.post')}}" method="POST" class="ms-auto me-auto mt-3" style="width: 500px">
        @csrf
  <div class="mb-3 mt-3">
    <label class="form-label">Nome de Usuário</label>
    <input type="text" class="form-control" name="name" placeholder="Digite seu nome de usuário">
  <div class="mb-3 mt-3">
    <label class="form-label">Senha</label>
    <input type="password" class="form-control" name="password" placeholder="Digite sua senha">
  </div>
  <button type="submit" class="btn-solid theme-primary">Entrar</button>
</form>
<a href="/cadastro">Cadastrar-se</a>
</div>
    </div>
@endsection