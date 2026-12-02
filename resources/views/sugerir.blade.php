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
        <input type="text" name="titulo" class="form-control" placeholder="Titulo do Livro" required>
    <div class="mb-3">
        <label class="form-label">Autor</label>
        <input type="text" name="autor" class="form-control" placeholder="Nome do Autor" required>
    <div class="mb-3">
        <label class="form-label">Número de Páginas</label>
        <input type="text" name="nPaginas" class="form-control" placeholder="Número de Páginas" required>
    </div>
    <button type="submit" class="btn-solid theme-primary">Sugerir Livro</button>
    </form>
    <a href="{{route('livro')}}" class="btn btn-dark">Voltar</a>
</div>

@endsection