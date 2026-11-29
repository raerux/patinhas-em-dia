{{-- Campos específicos por tipo (RF-006). Parâmetro opcional: $cuidado --}}
<div class="campos-extra" data-depende="tipo:peso">
    <div class="campo">
        <label for="peso_kg">Peso (kg)</label>
        <input id="peso_kg" name="peso_kg" type="number" inputmode="decimal" step="0.01" min="0.01"
               value="{{ old('peso_kg', isset($cuidado) ? $cuidado->peso_kg : null) }}"
               @error('peso_kg') aria-invalid="true" aria-describedby="erro-peso_kg" @enderror>
        <x-erro campo="peso_kg" />
    </div>
</div>
<div class="campos-extra campos-extra--dois" data-depende="tipo:medicacao">
    <div class="campo">
        <label for="medicamento">Medicamento</label>
        <input id="medicamento" name="medicamento" type="text" maxlength="120"
               value="{{ old('medicamento', isset($cuidado) ? $cuidado->medicamento : null) }}"
               @error('medicamento') aria-invalid="true" aria-describedby="erro-medicamento" @enderror>
        <x-erro campo="medicamento" />
    </div>
    <div class="campo">
        <label for="dose">Dose administrada</label>
        <input id="dose" name="dose" type="text" maxlength="60" placeholder="Ex.: 1 comprimido, 5 gotas"
               value="{{ old('dose', isset($cuidado) ? $cuidado->dose : null) }}"
               @error('dose') aria-invalid="true" aria-describedby="erro-dose" @enderror>
        <x-erro campo="dose" />
    </div>
</div>
