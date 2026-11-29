@extends('layouts.app', ['titulo' => $pet->nome])

@section('conteudo')
    <a class="voltar" href="{{ route('pets.index') }}">Pets</a>

    <div class="ficha">
        <section class="bloco ficha__perfil" aria-label="Dados de {{ $pet->nome }}">
            <x-avatar :pet="$pet" tamanho="g" />
            <h1>{{ $pet->nome }}</h1>
            <p class="texto-suave">{{ $pet->especie }}{{ $pet->raca ? ', ' . $pet->raca : '' }}</p>
            <dl class="dados">
                @if ($pet->sexoTexto())<div><dt>Sexo</dt><dd>{{ $pet->sexoTexto() }}</dd></div>@endif
                @if ($pet->idadeTexto())<div><dt>Idade</dt><dd>{{ $pet->idadeTexto() }}</dd></div>@endif
                @if ($pet->data_nascimento)<div><dt>Nascimento</dt><dd>{{ $pet->data_nascimento->format('d/m/Y') }}</dd></div>@endif
                @if ($pet->pesoTexto())<div><dt>Peso</dt><dd>{{ $pet->pesoTexto() }}</dd></div>@endif
            </dl>
            @if ($pet->observacoes)
                <div class="ficha__obs">
                    <h2>Observações</h2>
                    <p>{{ $pet->observacoes }}</p>
                </div>
            @endif
            <p style="margin-top:1.25rem"><a class="botao botao--secundario botao--pequeno" href="{{ route('pets.edit', $pet) }}"><x-icone nome="editar" :tamanho="18" />Editar dados</a></p>
        </section>

        <div>
            <section class="bloco">
                <div class="bloco__titulo">
                    <h2>Últimos cuidados</h2>
                    <a href="{{ route('pets.historico', $pet) }}">Histórico completo</a>
                </div>
                @if ($recentes->isEmpty())
                    <div class="vazio"><p>Nenhum cuidado registrado para {{ $pet->nome }}.</p></div>
                @else
                    <ul class="registros">
                        @foreach ($recentes as $cuidado)
                            @include('partials.registro', ['cuidado' => $cuidado, 'acoes' => true])
                        @endforeach
                    </ul>
                @endif
                <p style="margin:1rem 0 0"><a class="botao botao--pequeno" href="{{ route('cuidados.create', ['pet' => $pet->id]) }}"><x-icone nome="mais" :tamanho="18" />Registrar cuidado</a></p>
            </section>

            <section class="bloco">
                <div class="bloco__titulo">
                    <h2>Lembretes ativos</h2>
                    <a href="{{ route('lembretes.create', ['pet' => $pet->id]) }}">Novo lembrete</a>
                </div>
                @if ($lembretes->isEmpty())
                    <div class="vazio"><p>Nenhum lembrete ativo para {{ $pet->nome }}.</p></div>
                @else
                    <ul class="lista-lembretes">
                        @foreach ($lembretes as $lembrete)
                            <li>
                                <div class="lista-lembretes__texto">
                                    <x-icone :nome="$lembrete->tipo->value" />
                                    <div>
                                        <strong>{{ $lembrete->titulo }}</strong>
                                        <span>{{ $lembrete->descricaoRecorrencia() }}. Próximo: {{ $lembrete->proxima_ocorrencia->format('d/m \à\s H:i') }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('lembretes.edit', $lembrete) }}">Editar</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
