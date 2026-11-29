@extends('layouts.app', ['titulo' => 'Pets'])

@section('conteudo')
    <div class="cabecalho-pagina">
        <div>
            <h1>Pets</h1>
            <p>{{ $pets->count() === 1 ? '1 pet cadastrado' : $pets->count() . ' pets cadastrados' }}</p>
        </div>
        <div class="cabecalho-pagina__acoes">
            <a class="botao" href="{{ route('pets.create') }}"><x-icone nome="mais" :tamanho="20" />Cadastrar pet</a>
        </div>
    </div>

    @if ($pets->isEmpty())
        <div class="vazio">
            <p>Nenhum pet cadastrado ainda.</p>
            <p><a href="{{ route('pets.create') }}">Cadastrar o primeiro pet</a></p>
        </div>
    @else
        <div class="lista-pets">
            @foreach ($pets as $pet)
                <a class="cartao-pet" href="{{ route('pets.show', $pet) }}">
                    <x-avatar :pet="$pet" />
                    <div>
                        <h2>{{ $pet->nome }}</h2>
                        <p>{{ $pet->especie }}{{ $pet->raca ? ', ' . $pet->raca : '' }}</p>
                        <p>{{ $pet->cuidados_count === 1 ? '1 registro' : $pet->cuidados_count . ' registros' }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
