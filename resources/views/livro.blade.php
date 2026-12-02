@extends('layout')
@section('title', 'Acervo de Livros')

@section('content')
<div>
    <h1><b>Livros Disponíveis</b></h1>
    <p><small>Livros disponíveis no acervo são apresentados na tabela abaixo.</small></p>
        <table class="table table-striped-columns">
        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Numero de Páginas</th>
            </tr>
        </thead>
            @foreach($livros as $livros)
            <tr>
                <td>{{$livros->id}}</td>
                
                <td>{{$livros->titulo}}</td>
                
                <td>{{$livros->autor}}</td>
                
                <td>{{$livros->nPaginas}}</td>
            </tr>
            @endforeach

    </table>
    <a href="{{route('sugerir')}}" class="btn btn-primary">Sugerir Livro</a>
    <a href="{{route('principal')}}" class="btn btn-dark">Voltar</a>
</div>