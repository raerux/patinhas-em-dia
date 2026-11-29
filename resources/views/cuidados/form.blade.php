@php $editando = $cuidado->exists; @endphp
@extends('layouts.app', ['titulo' => $editando ? 'Editar registro' : 'Registrar cuidado'])

@section('conteudo')
    @if ($editando)
        <a class="voltar" href="{{ route('pets.historico', $cuidado->pet_id) }}">Histórico de {{ $cuidado->pet->nome }}</a>
    @else
        <a class="voltar" href="{{ route('painel') }}">Painel</a>
    @endif
    <div class="cabecalho-pagina">
        <h1>{{ $editando ? 'Editar registro' : 'Registrar cuidado' }}</h1>
    </div>

    <section class="bloco">
        <form class="formulario" method="POST" novalidate
              action="{{ $editando ? route('cuidados.update', $cuidado) : route('cuidados.store') }}">
            @csrf
            @if ($editando) @method('PUT') @endif

            <div class="formulario formulario--duas">
                <div class="campo">
                    <label for="pet_id">Pet</label>
                    <select id="pet_id" name="pet_id" required @error('pet_id') aria-invalid="true" aria-describedby="erro-pet_id" @enderror>
                        @foreach ($pets as $pet)
                            <option value="{{ $pet->id }}" @selected((int) old('pet_id', $cuidado->pet_id) === $pet->id)>{{ $pet->nome }}</option>
                        @endforeach
                    </select>
                    <x-erro campo="pet_id" />
                </div>
                <div class="campo">
                    <label for="realizado_em">Data e hora</label>
                    <input id="realizado_em" name="realizado_em" type="datetime-local" required
                           max="{{ now()->format('Y-m-d\TH:i') }}"
                           value="{{ old('realizado_em', $cuidado->realizado_em?->format('Y-m-d\TH:i')) }}"
                           @error('realizado_em') aria-invalid="true" aria-describedby="erro-realizado_em" @enderror>
                    <x-erro campo="realizado_em" />
                </div>
            </div>

            @include('cuidados._carimbos', ['selecionado' => old('tipo', $cuidado->tipo?->value)])
            @include('cuidados._extras', ['cuidado' => $cuidado])

            <div class="campo">
                <label for="observacao">Observação <span class="opcional">(opcional)</span></label>
                <textarea id="observacao" name="observacao" maxlength="2000">{{ old('observacao', $cuidado->observacao) }}</textarea>
                <x-erro campo="observacao" />
            </div>

            <div class="acoes-form">
                <button type="submit" class="botao">{{ $editando ? 'Salvar alterações' : 'Salvar registro' }}</button>
                <a href="{{ $editando ? route('pets.historico', $cuidado->pet_id) : route('painel') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
