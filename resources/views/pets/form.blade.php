@php $editando = $pet->exists; @endphp
@extends('layouts.app', ['titulo' => $editando ? 'Editar ' . $pet->nome : 'Cadastrar pet'])

@section('conteudo')
    <a class="voltar" href="{{ $editando ? route('pets.show', $pet) : route('pets.index') }}">{{ $editando ? $pet->nome : 'Pets' }}</a>
    <div class="cabecalho-pagina">
        <h1>{{ $editando ? 'Editar dados' : 'Cadastrar pet' }}</h1>
    </div>

    <section class="bloco">
        <form class="formulario formulario--duas" method="POST" enctype="multipart/form-data" novalidate
              action="{{ $editando ? route('pets.update', $pet) : route('pets.store') }}">
            @csrf
            @if ($editando) @method('PUT') @endif

            <div class="campo">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text" maxlength="80" required value="{{ old('nome', $pet->nome) }}"
                       @error('nome') aria-invalid="true" aria-describedby="erro-nome" @enderror>
                <x-erro campo="nome" />
            </div>

            <div class="campo">
                <label for="especie">Espécie</label>
                <select id="especie" name="especie" required @error('especie') aria-invalid="true" aria-describedby="erro-especie" @enderror>
                    <option value="">Escolha</option>
                    @foreach (\App\Models\Pet::ESPECIES as $especie)
                        <option value="{{ $especie }}" @selected(old('especie', $pet->especie) === $especie)>{{ $especie }}</option>
                    @endforeach
                </select>
                <x-erro campo="especie" />
            </div>

            <div class="campo">
                <label for="raca">Raça <span class="opcional">(opcional)</span></label>
                <input id="raca" name="raca" type="text" maxlength="80" value="{{ old('raca', $pet->raca) }}">
                <x-erro campo="raca" />
            </div>

            <div class="campo">
                <label for="sexo">Sexo <span class="opcional">(opcional)</span></label>
                <select id="sexo" name="sexo">
                    <option value="">Não informado</option>
                    @foreach (\App\Models\Pet::SEXOS as $valor => $texto)
                        <option value="{{ $valor }}" @selected(old('sexo', $pet->sexo) === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label for="data_nascimento">Data de nascimento <span class="opcional">(opcional)</span></label>
                <input id="data_nascimento" name="data_nascimento" type="date" max="{{ now()->toDateString() }}"
                       value="{{ old('data_nascimento', $pet->data_nascimento?->toDateString()) }}"
                       @error('data_nascimento') aria-invalid="true" aria-describedby="erro-data_nascimento" @enderror>
                <x-erro campo="data_nascimento" />
            </div>

            <div class="campo">
                <label for="idade_aproximada">Ou idade aproximada <span class="opcional">(opcional)</span></label>
                <input id="idade_aproximada" name="idade_aproximada" type="text" maxlength="40" placeholder="Ex.: 3 anos"
                       value="{{ old('idade_aproximada', $pet->idade_aproximada) }}">
                <x-erro campo="idade_aproximada" />
            </div>

            <div class="campo">
                <label for="peso_kg">Peso atual em kg <span class="opcional">(opcional)</span></label>
                <input id="peso_kg" name="peso_kg" type="number" inputmode="decimal" step="0.01" min="0.01"
                       value="{{ old('peso_kg', $pet->peso_kg) }}"
                       @error('peso_kg') aria-invalid="true" aria-describedby="erro-peso_kg" @enderror>
                <x-erro campo="peso_kg" />
            </div>

            <div class="campo">
                <label for="foto">Foto <span class="opcional">(opcional)</span></label>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png"
                       aria-describedby="ajuda-foto @error('foto') erro-foto @enderror">
                <p class="campo__ajuda" id="ajuda-foto">JPG ou PNG, até 5 MB.</p>
                <x-erro campo="foto" />
                @if ($editando && $pet->foto_path)
                    <label class="caixa"><input type="checkbox" name="remover_foto" value="1"> Remover a foto atual</label>
                @endif
            </div>

            <div class="campo campo--inteiro">
                <label for="observacoes">Observações <span class="opcional">(opcional)</span></label>
                <textarea id="observacoes" name="observacoes" maxlength="2000"
                          aria-describedby="ajuda-obs">{{ old('observacoes', $pet->observacoes) }}</textarea>
                <p class="campo__ajuda" id="ajuda-obs">Alergias, condições de saúde e orientações do veterinário.</p>
                <x-erro campo="observacoes" />
            </div>

            <div class="acoes-form campo--inteiro">
                <button type="submit" class="botao">{{ $editando ? 'Salvar alterações' : 'Cadastrar pet' }}</button>
                <a href="{{ $editando ? route('pets.show', $pet) : route('pets.index') }}">Cancelar</a>
            </div>
        </form>
    </section>

    @if ($editando)
        <section class="bloco zona-perigo" aria-labelledby="titulo-excluir">
            <h2 id="titulo-excluir">Excluir {{ $pet->nome }}</h2>
            <p>Todos os registros de cuidado e lembretes de {{ $pet->nome }} também serão apagados. Não é possível desfazer.</p>
            <form class="formulario" method="POST" action="{{ route('pets.destroy', $pet) }}" novalidate>
                @csrf @method('DELETE')
                <div class="campo">
                    <label class="caixa">
                        <input type="checkbox" name="confirmar" value="1" required
                               @error('confirmar') aria-invalid="true" aria-describedby="erro-confirmar" @enderror>
                        <span>Entendo que os registros e lembretes de {{ $pet->nome }} serão apagados.</span>
                    </label>
                    <x-erro campo="confirmar" />
                </div>
                <div><button type="submit" class="botao botao--perigo">Excluir pet</button></div>
            </form>
        </section>
    @endif
@endsection
