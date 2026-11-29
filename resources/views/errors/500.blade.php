@extends('layouts.simples', ['titulo' => 'Algo deu errado'])

@section('conteudo')
    <div class="texto-longo">
        <h1>Algo deu errado</h1>
        <p>O sistema encontrou um erro inesperado. Tente novamente em alguns instantes.</p>
        <p><a class="botao" href="{{ url('/') }}">Ir para o início</a></p>
    </div>
@endsection
