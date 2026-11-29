{{-- Seletor de tipo de cuidado. Parâmetros: $selecionado (string|null), $idPrefixo --}}
<fieldset class="campo">
    <legend>Tipo de cuidado</legend>
    <div class="carimbos" @error('tipo') aria-describedby="erro-tipo" @enderror>
        @foreach (\App\Enums\TipoCuidado::cases() as $tipo)
            <label class="carimbo">
                <input type="radio" name="tipo" value="{{ $tipo->value }}" @checked($selecionado === $tipo->value) required>
                <span><x-icone :nome="$tipo->value" :tamanho="26" />{{ $tipo->label() }}</span>
            </label>
        @endforeach
    </div>
    <x-erro campo="tipo" />
</fieldset>
