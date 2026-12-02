@extends('layout')
@section('title', 'Menu de Opções')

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
  </div>
  <h1 class="ms-auto me-auto mt-3" style="width: 500px"><b>Excluir Conta</b></h1>
  <h2 class="ms-auto me-auto mt-3" style="width: 500px"> <small> Exclua sua conta do sistema.</small></h2>
    <form action="{{route('excluir.delete')}}" method="POST" class="ms-auto me-auto mt-3" style="width: 500px">
        @csrf
        @method("DELETE")
  <div class="mb-3 me-3">
    <label class="form-label">ID</label>
    <input type="text" class="form-control" name="id" placeholder="Digite seu ID" required>
  <button type="submit" class="btn-solid theme-primary">Deletar</button>
</form>
  <a href="{{route('opcoes')}}" class="btn btn-dark">Voltar</a>
</div>

@endsection