{{-- Um registro de cuidado. Parâmetros: $cuidado, $mostrarPet (bool), $acoes (bool) --}}
<li class="registro">
    <span class="registro__icone"><x-icone :nome="$cuidado->tipo->value" :tamanho="22" /></span>
    <div>
        <div class="registro__topo">
            <strong>{{ $cuidado->tipo->label() }}@if ($mostrarPet ?? false) <span class="texto-suave">de {{ $cuidado->pet->nome }}</span>@endif</strong>
            <time class="registro__quando" datetime="{{ $cuidado->realizado_em->toIso8601String() }}">
                {{ $cuidado->realizado_em->format('d/m/Y') }} às {{ $cuidado->realizado_em->format('H:i') }}
            </time>
        </div>
        @if ($cuidado->detalhe())
            <p class="registro__detalhe">{{ $cuidado->detalhe() }}</p>
        @endif
        @if ($cuidado->observacao)
            <p class="registro__obs">{{ $cuidado->observacao }}</p>
        @endif
        @if (($acoes ?? false) || $cuidado->foiAlterado())
            <div class="registro__rodape">
                @if ($cuidado->foiAlterado())
                    <span>Alterado em {{ $cuidado->updated_at->format('d/m/Y \à\s H:i') }}</span>
                @endif
                @if ($acoes ?? false)
                    <a href="{{ route('cuidados.edit', $cuidado) }}">Editar</a>
                    <form method="POST" action="{{ route('cuidados.destroy', $cuidado) }}" data-confirmar="Excluir este registro de {{ $cuidado->tipo->label() }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="botao-texto botao-texto--perigo">Excluir</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</li>
