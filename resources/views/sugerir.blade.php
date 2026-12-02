@extends('layout')
@section('title', 'Acervo de Livros')

@section('content')
<div>
    <h1 class="ms-auto me-auto mt-3" style="width:500px"><b>Sugerir Livro</b></h1>
    <h2 class="ms-auto me-auto mt-3" style="width:500px"><small><i>Envie sua sugestão ao acervo</i></small></h2>
    <form action="{{route('sugerir.post')}}" method="POST"  class="ms-auto me-auto mt-3" style="width: 500px">
        @csrf
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" required>
    <div class="mb-3">
        <label class="form-label">Autor</label>
        <input type="text" name="autor" class="form-control" required>
    <div class="mb-3">
        <label class="form-label">Número de Páginas</label>
        <input type="text" name="nPaginas" class="form-control" required>
    </div>
    <button type="submit" class="btn-solid theme-primary">Sugerir Livro</button>
    </form>
    <a href="{{route('livro')}}" class="btn btn-dark">Voltar</a>
</div>

@endsection