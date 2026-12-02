@extends('layout')
@section('title', 'Opções')

@section('content')

<div>
    <div>
    <h1><b>Menu de Opções</b></h1>
    </div>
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
    <a href="{{route('alterar')}}" class="btn btn-secondary">Alterar Credênciais</a>
    <a href="{{route('excluir')}}" class="btn btn-secondary">Excluir Conta</a>
    <a href="{{route('principal')}}" class="btn btn-secondary">Voltar</a>
</div>