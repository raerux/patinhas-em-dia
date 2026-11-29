@extends('layouts.app', ['titulo' => 'Histórico de ' . $pet->nome])

@section('conteudo')
    <a class="voltar" href="{{ route('pets.show', $pet) }}">{{ $pet->nome }}</a>
    <div class="cabecalho-pagina">
        <div>
            <h1>Histórico de {{ $pet->nome }}</h1>
            <p>{{ $registros->total() === 1 ? '1 registro' : $registros->total() . ' registros' }}{{ $filtrado ? ' com os filtros escolhidos' : '' }}</p>
        </div>
        <div class="cabecalho-pagina__acoes">
            <a class="botao" href="{{ route('cuidados.create', ['pet' => $pet->id]) }}"><x-icone nome="mais" :tamanho="20" />Registrar cuidado</a>
        </div>
    </div>

    <div class="grade-historico">
        <div>
            <section class="bloco" aria-labelledby="titulo-filtros">
                <h2 id="titulo-filtros">Filtrar</h2>
                <form class="filtros" method="GET" action="{{ route('pets.historico', $pet) }}">
                    <div class="filtros__datas">
                        <div class="campo">
                            <label for="de">De</label>
                            <input id="de" name="de" type="date" value="{{ $filtros['de'] ?? '' }}">
                        </div>
                        <div class="campo">
                            <label for="ate">Até</label>
                            <input id="ate" name="ate" type="date" value="{{ $filtros['ate'] ?? '' }}"
                                   @error('ate') aria-invalid="true" aria-describedby="erro-ate" @enderror>
                            <x-erro campo="ate" />
                        </div>
                    </div>
                    <fieldset class="campo">
                        <legend>Tipos</legend>
                        <div class="chips">
                            @foreach ($tipos as $tipo)
                                <label class="chip">
                                    <input type="checkbox" name="tipos[]" value="{{ $tipo->value }}" @checked(in_array($tipo->value, $filtros['tipos'] ?? [], true))>
                                    <span>{{ $tipo->label() }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <div class="acoes-form">
                        <button type="submit" class="botao botao--pequeno">Aplicar filtros</button>
                        @if ($filtrado)<a href="{{ route('pets.historico', $pet) }}">Limpar</a>@endif
                    </div>
                </form>
            </section>

            <section class="bloco" aria-labelledby="titulo-resumo">
                <h2 id="titulo-resumo">Resumo para o veterinário</h2>
                <p class="texto-suave pequeno">PDF com medicações, vacinas, vermífugos, peso e observações de saúde do período.</p>
                <form class="filtros" method="GET" action="{{ route('pets.resumo', $pet) }}">
                    <div class="filtros__datas">
                        <div class="campo">
                            <label for="resumo-de">De</label>
                            <input id="resumo-de" name="de" type="date" required value="{{ $filtros['de'] ?? now()->subDays(30)->toDateString() }}">
                        </div>
                        <div class="campo">
                            <label for="resumo-ate">Até</label>
                            <input id="resumo-ate" name="ate" type="date" required value="{{ $filtros['ate'] ?? now()->toDateString() }}">
                        </div>
                    </div>
                    <div><button type="submit" class="botao botao--secundario botao--pequeno"><x-icone nome="documento" :tamanho="18" />Baixar resumo em PDF</button></div>
                </form>
            </section>
        </div>

        <section class="bloco" aria-label="Registros">
            @if ($registros->isEmpty())
                <div class="vazio">
                    @if ($filtrado)
                        <p>Nenhum registro encontrado para os filtros selecionados.</p>
                    @else
                        <p>Nenhum cuidado registrado para {{ $pet->nome }}.</p>
                        <p><a href="{{ route('cuidados.create', ['pet' => $pet->id]) }}">Registrar o primeiro cuidado</a></p>
                    @endif
                </div>
            @else
                <ul class="registros">
                    @foreach ($registros as $cuidado)
                        @include('partials.registro', ['cuidado' => $cuidado, 'acoes' => true])
                    @endforeach
                </ul>
                {{ $registros->links() }}
            @endif
        </section>
    </div>
@endsection
