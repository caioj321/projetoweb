@extends('layout')
@section('title', 'Acervo de Livros')

@section('content')
<div>
    <h1 class="text-center"><b>Livros Disponíveis</b></h1>
    <p><small>Livros disponíveis no acervo são apresentados na tabela abaixo.</small></p>

    <table class="table table-striped-columns">
        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Número de Páginas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($livros as $livro)
            <tr>
                <td>{{$livro->id}}</td>
                <td>{{$livro->titulo}}</td>
                <td>{{$livro->autor}}</td>
                <td>{{$livro->nPaginas}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{route('sugerir')}}" class="btn btn-primary">Sugerir Livro</a>
        <a href="{{route('principal')}}" class="btn btn-dark">Voltar</a>
    </div>
</div>
@endsection