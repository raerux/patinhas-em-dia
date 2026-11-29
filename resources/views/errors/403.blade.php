@extends('layouts.simples', ['titulo' => 'Acesso negado'])

@section('conteudo')
    <div class="texto-longo">
        <h1>Acesso negado</h1>
        <p>Você não tem permissão para abrir esta página.</p>
        <p><a class="botao" href="{{ url('/') }}">Ir para o início</a></p>
    </div>
@endsection
