@extends('layouts.app', ['titulo' => 'Lembretes'])

@section('conteudo')
    <div class="cabecalho-pagina">
        <div>
            <h1>Lembretes</h1>
            <p>Avisos no painel e, se você quiser, por e-mail.</p>
        </div>
        <div class="cabecalho-pagina__acoes">
            <a class="botao" href="{{ route('lembretes.create') }}"><x-icone nome="mais" :tamanho="20" />Novo lembrete</a>
        </div>
    </div>

    <div class="grade-painel">
        <section class="bloco" aria-labelledby="titulo-concluir">
            <h2 id="titulo-concluir">Para hoje</h2>
            @include('partials.agenda')
        </section>

        <section class="bloco" aria-labelledby="titulo-ativos">
            <h2 id="titulo-ativos">Programados</h2>
            @if ($ativos->isEmpty())
                <div class="vazio">
                    <p>Nenhum lembrete programado.</p>
                    <p><a href="{{ route('lembretes.create') }}">Criar lembrete de remédio, vacina ou vermífugo</a></p>
                </div>
            @else
                <ul class="lista-lembretes">
                    @foreach ($ativos as $lembrete)
                        <li>
                            <div class="lista-lembretes__texto">
                                <x-avatar :pet="$lembrete->pet" tamanho="p" />
                                <div>
                                    <strong>{{ $lembrete->titulo }}</strong>
                                    <span>{{ $lembrete->pet->nome }}. {{ $lembrete->descricaoRecorrencia() }}.</span>
                                    <span>Próximo: {{ $lembrete->proxima_ocorrencia->format('d/m/Y \à\s H:i') }}</span>
                                </div>
                            </div>
                            <div class="lista-lembretes__acoes">
                                <a class="botao botao--secundario botao--pequeno" href="{{ route('lembretes.edit', $lembrete) }}">Editar</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    @if ($encerrados->isNotEmpty())
        <section class="bloco" aria-labelledby="titulo-encerrados" style="margin-top:1.25rem">
            <h2 id="titulo-encerrados">Encerrados</h2>
            <ul class="lista-lembretes">
                @foreach ($encerrados as $lembrete)
                    <li>
                        <div class="lista-lembretes__texto">
                            <x-avatar :pet="$lembrete->pet" tamanho="p" />
                            <div>
                                <strong>{{ $lembrete->titulo }}</strong>
                                <span>{{ $lembrete->pet->nome }}. {{ $lembrete->descricaoRecorrencia() }}.</span>
                            </div>
                        </div>
                        <div class="lista-lembretes__acoes">
                            <a href="{{ route('lembretes.edit', $lembrete) }}">Reprogramar</a>
                            <form method="POST" action="{{ route('lembretes.destroy', $lembrete) }}" data-confirmar="Excluir o lembrete {{ $lembrete->titulo }}?">
                                @csrf @method('DELETE')
                                <button type="submit" class="botao-texto botao-texto--perigo">Excluir</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
