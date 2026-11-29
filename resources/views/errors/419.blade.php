@extends('layouts.simples', ['titulo' => 'A sessão expirou'])

@section('conteudo')
    <div class="texto-longo">
        <h1>A sessão expirou</h1>
        <p>Por segurança, a página ficou muito tempo aberta. Volte e envie o formulário de novo.</p>
        <p><a class="botao" href="{{ url('/') }}">Ir para o início</a></p>
    </div>
@endsection
