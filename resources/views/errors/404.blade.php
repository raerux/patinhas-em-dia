@extends('layouts.simples', ['titulo' => 'Página não encontrada'])

@section('conteudo')
    <div class="texto-longo">
        <h1>Página não encontrada</h1>
        <p>O endereço não existe ou o conteúdo não está disponível para a sua conta.</p>
        <p><a class="botao" href="{{ url('/') }}">Ir para o início</a></p>
    </div>
@endsection
