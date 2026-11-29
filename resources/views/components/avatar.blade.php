@props(['pet', 'tamanho' => 'm'])
@php
    // Cor estável por pet, a partir do id, para diferenciar animais sem foto.
    $cores = ['#24594F', '#3D5A80', '#7A4E2D', '#5B4B8A', '#2F6F8F', '#6B5B2E'];
    $cor = $cores[$pet->id % count($cores)];
@endphp
<span {{ $attributes->merge(['class' => 'avatar avatar--' . $tamanho]) }} style="--avatar: {{ $cor }}">
    @if ($pet->fotoUrl())
        <img src="{{ $pet->fotoUrl() }}" alt="" loading="lazy">
    @else
        <span aria-hidden="true">{{ $pet->inicial() }}</span>
    @endif
</span>
