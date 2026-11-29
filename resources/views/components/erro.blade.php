@props(['campo', 'bag' => 'default'])
@error($campo, $bag)
    <p class="campo__erro" id="erro-{{ str_replace(['.', '[', ']'], '-', $campo) }}">{{ $message }}</p>
@enderror
