@extends('layouts.app', ['titulo' => 'Painel'])

@section('conteudo')
    <div class="cabecalho-pagina">
        <div>
            <h1>Olá, {{ auth()->user()->primeiroNome() }}</h1>
            <p>{{ ucfirst(now()->translatedFormat('l, j \d\e F')) }}</p>
        </div>
    </div>

    @if ($pets->isEmpty())
        <section class="bloco">
            <h2>Comece cadastrando seu pet</h2>
            <p class="texto-suave">Com o pet cadastrado, você registra os cuidados do dia, consulta o histórico e programa lembretes de remédio, vacina e vermífugo.</p>
            <a class="botao" href="{{ route('pets.create') }}"><x-icone nome="mais" :tamanho="20" />Cadastrar pet</a>
        </section>
    @else
        <div class="grade-painel">
            <section class="bloco" aria-labelledby="titulo-hoje">
                <div class="bloco__titulo">
                    <h2 id="titulo-hoje">Para hoje</h2>
                    <a href="{{ route('lembretes.index') }}">Lembretes</a>
                </div>
                @include('partials.agenda')
            </section>

            <section class="registro-rapido" aria-labelledby="titulo-registro">
                <h2 id="titulo-registro">Registrar cuidado</h2>
                <p>Data e hora entram automaticamente.</p>
                <form class="formulario" method="POST" action="{{ route('cuidados.store') }}" novalidate>
                    @csrf
                    <input type="hidden" name="origem" value="painel">

                    @if ($pets->count() === 1)
                        <input type="hidden" name="pet_id" value="{{ $pets->first()->id }}">
                    @else
                        <fieldset class="campo">
                            <legend>Pet</legend>
                            <div class="escolha-pet">
                                @foreach ($pets as $pet)
                                    <label>
                                        <input type="radio" name="pet_id" value="{{ $pet->id }}" @checked((int) old('pet_id') === $pet->id) required>
                                        <span><x-avatar :pet="$pet" tamanho="p" />{{ $pet->nome }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <x-erro campo="pet_id" />
                        </fieldset>
                    @endif

                    @include('cuidados._carimbos', ['selecionado' => old('tipo')])
                    @include('cuidados._extras')

                    <div class="campo">
                        <label for="observacao">Observação <span class="opcional">(opcional)</span></label>
                        <input id="observacao" name="observacao" type="text" maxlength="2000" value="{{ old('observacao') }}">
                    </div>

                    <div class="acoes-form">
                        <button type="submit" class="botao">Salvar registro</button>
                        <a href="{{ route('cuidados.create') }}">Escolher outra data e hora</a>
                    </div>
                </form>
            </section>
        </div>

        <section class="bloco" aria-labelledby="titulo-pets" style="margin-top:1.25rem">
            <div class="bloco__titulo">
                <h2 id="titulo-pets">Seus pets</h2>
                <a href="{{ route('pets.index') }}">Ver todos</a>
            </div>
            <div class="faixa-pets">
                @foreach ($pets as $pet)
                    <a href="{{ route('pets.show', $pet) }}"><x-avatar :pet="$pet" /><span>{{ $pet->nome }}</span></a>
                @endforeach
                <a class="faixa-pets__novo" href="{{ route('pets.create') }}">
                    <span class="avatar avatar--m"><x-icone nome="mais" :tamanho="22" /></span><span>Novo pet</span>
                </a>
            </div>
        </section>

        <section class="bloco" aria-labelledby="titulo-recentes">
            <h2 id="titulo-recentes">Últimos registros</h2>
            @if ($recentes->isEmpty())
                <div class="vazio"><p>Os cuidados que você registrar aparecem aqui.</p></div>
            @else
                <ul class="registros">
                    @foreach ($recentes as $cuidado)
                        @include('partials.registro', ['cuidado' => $cuidado, 'mostrarPet' => true])
                    @endforeach
                </ul>
            @endif
        </section>
    @endif
@endsection
