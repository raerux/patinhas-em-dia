{{-- Lista "para concluir": ocorrências vencidas ($vencidas) e lembretes que ainda vencem hoje ($hoje). --}}
@if ($vencidas->isEmpty() && $hoje->isEmpty())
    <div class="vazio">
        <p>Nada pendente para hoje.</p>
        <p><a href="{{ route('lembretes.create') }}">Criar um lembrete</a></p>
    </div>
@else
    <ul class="agenda">
        @foreach ($vencidas as $ocorrencia)
            @php $lembrete = $ocorrencia->lembrete; @endphp
            <li class="vencida">
                <span class="agenda__hora">
                    {{ $ocorrencia->previsto_para->format('H:i') }}
                    <small>{{ $ocorrencia->previsto_para->isToday() ? 'atrasado' : $ocorrencia->previsto_para->format('d/m') }}</small>
                </span>
                <span class="agenda__texto">
                    <strong>{{ $lembrete->titulo }}</strong>
                    <span>{{ $lembrete->tipo->label() }} de {{ $lembrete->pet->nome }}</span>
                </span>
                <form method="POST" action="{{ route('ocorrencias.concluir', $ocorrencia) }}">
                    @csrf
                    <button type="submit" class="botao botao--pequeno" aria-label="Marcar {{ $lembrete->titulo }} de {{ $lembrete->pet->nome }} como feito">
                        <x-icone nome="check" :tamanho="18" />Feito
                    </button>
                </form>
            </li>
        @endforeach
        @foreach ($hoje as $lembrete)
            <li>
                <span class="agenda__hora">
                    {{ $lembrete->proxima_ocorrencia->format('H:i') }}
                    <small>hoje</small>
                </span>
                <span class="agenda__texto">
                    <strong>{{ $lembrete->titulo }}</strong>
                    <span>{{ $lembrete->tipo->label() }} de {{ $lembrete->pet->nome }}</span>
                </span>
                <form method="POST" action="{{ route('lembretes.concluir', $lembrete) }}">
                    @csrf
                    <button type="submit" class="botao botao--secundario botao--pequeno" aria-label="Marcar {{ $lembrete->titulo }} de {{ $lembrete->pet->nome }} como feito">
                        <x-icone nome="check" :tamanho="18" />Feito
                    </button>
                </form>
            </li>
        @endforeach
    </ul>
@endif
