@php $editando = $lembrete->exists; @endphp
@extends('layouts.app', ['titulo' => $editando ? 'Editar lembrete' : 'Novo lembrete'])

@section('conteudo')
    <a class="voltar" href="{{ route('lembretes.index') }}">Lembretes</a>
    <div class="cabecalho-pagina">
        <h1>{{ $editando ? 'Editar lembrete' : 'Novo lembrete' }}</h1>
    </div>

    <section class="bloco">
        <form class="formulario formulario--duas" method="POST" novalidate
              action="{{ $editando ? route('lembretes.update', $lembrete) : route('lembretes.store') }}">
            @csrf
            @if ($editando) @method('PUT') @endif

            <div class="campo">
                <label for="titulo">Título</label>
                <input id="titulo" name="titulo" type="text" maxlength="120" required placeholder="Ex.: Antibiótico, Vacina V10"
                       value="{{ old('titulo', $lembrete->titulo) }}"
                       @error('titulo') aria-invalid="true" aria-describedby="erro-titulo" @enderror>
                <x-erro campo="titulo" />
            </div>

            <div class="campo">
                <label for="pet_id">Pet</label>
                <select id="pet_id" name="pet_id" required @error('pet_id') aria-invalid="true" aria-describedby="erro-pet_id" @enderror>
                    @foreach ($pets as $pet)
                        <option value="{{ $pet->id }}" @selected((int) old('pet_id', $lembrete->pet_id) === $pet->id)>{{ $pet->nome }}</option>
                    @endforeach
                </select>
                <x-erro campo="pet_id" />
            </div>

            <div class="campo">
                <label for="tipo">Tipo de cuidado</label>
                <select id="tipo" name="tipo" required>
                    @foreach (\App\Enums\TipoCuidado::cases() as $tipo)
                        <option value="{{ $tipo->value }}" @selected(old('tipo', $lembrete->tipo?->value) === $tipo->value)>{{ $tipo->label() }}</option>
                    @endforeach
                </select>
                <x-erro campo="tipo" />
            </div>

            <div class="campo">
                <label for="primeira_ocorrencia">Primeiro aviso</label>
                <input id="primeira_ocorrencia" name="primeira_ocorrencia" type="datetime-local" required
                       value="{{ old('primeira_ocorrencia', $lembrete->primeira_ocorrencia?->format('Y-m-d\TH:i')) }}"
                       @error('primeira_ocorrencia') aria-invalid="true" aria-describedby="erro-primeira_ocorrencia" @enderror>
                <x-erro campo="primeira_ocorrencia" />
            </div>

            <div class="campo">
                <label for="recorrencia">Repetir</label>
                <select id="recorrencia" name="recorrencia" required>
                    @foreach (\App\Enums\Recorrencia::cases() as $rec)
                        <option value="{{ $rec->value }}" @selected(old('recorrencia', $lembrete->recorrencia?->value) === $rec->value)>{{ $rec->label() }}</option>
                    @endforeach
                </select>
                <x-erro campo="recorrencia" />
            </div>

            <div class="campo" data-depende="recorrencia:horas">
                <label for="intervalo_horas">Intervalo em horas</label>
                <input id="intervalo_horas" name="intervalo_horas" type="number" min="1" max="24" step="1" placeholder="Ex.: 8"
                       value="{{ old('intervalo_horas', $lembrete->intervalo_horas) }}"
                       @error('intervalo_horas') aria-invalid="true" aria-describedby="erro-intervalo_horas" @enderror>
                <x-erro campo="intervalo_horas" />
            </div>

            <div class="campo" data-depende="recorrencia:horas,diaria,semanal,mensal">
                <label for="termina_em">Repetir até <span class="opcional">(opcional)</span></label>
                <input id="termina_em" name="termina_em" type="date"
                       value="{{ old('termina_em', $lembrete->termina_em?->toDateString()) }}"
                       aria-describedby="ajuda-termino @error('termina_em') erro-termina_em @enderror"
                       @error('termina_em') aria-invalid="true" @enderror>
                <p class="campo__ajuda" id="ajuda-termino">Deixe em branco para repetir sem data de término.</p>
                <x-erro campo="termina_em" />
            </div>

            @if ($editando && $lembrete->proxima_ocorrencia)
                <p class="campo--inteiro texto-suave pequeno">Próximo aviso programado: {{ $lembrete->proxima_ocorrencia->format('d/m/Y \à\s H:i') }}. Alterar o primeiro aviso reinicia a programação.</p>
            @endif

            <div class="acoes-form campo--inteiro">
                <button type="submit" class="botao">{{ $editando ? 'Salvar alterações' : 'Criar lembrete' }}</button>
                <a href="{{ route('lembretes.index') }}">Cancelar</a>
            </div>
        </form>
    </section>

    @if ($editando)
        <section class="bloco zona-perigo">
            <h2>Excluir lembrete</h2>
            <p>Os registros já criados por este lembrete continuam no histórico.</p>
            <form method="POST" action="{{ route('lembretes.destroy', $lembrete) }}" data-confirmar="Excluir o lembrete {{ $lembrete->titulo }}?">
                @csrf @method('DELETE')
                <button type="submit" class="botao botao--perigo">Excluir lembrete</button>
            </form>
        </section>
    @endif
@endsection
