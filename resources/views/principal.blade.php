@extends('layout')
@section('title', 'Menu Principal')
@section('content')

<div>
    <div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 70vh;">
<h1><b>Menu Inicial, Bem vindo</b></h1><br>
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

<a href="{{route('livro')}}" class="btn btn-primary">Ver acervo</a>
<a href="{{route('opcoes')}}" class="btn btn-primary">Menu de Opções</a>
<form action="{{route('logout')}}" method="POST">
    @csrf
    <button type="submit" class="btn btn-dark">Sair</button>
</form>
    </div>
@endsection