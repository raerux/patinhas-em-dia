@props(['nome', 'tamanho' => 24])
@php
    $caminhos = [
        'pata' => '<ellipse cx="12" cy="16.2" rx="4.6" ry="3.8" fill="currentColor" stroke="none"/><circle cx="6.2" cy="10.6" r="2" fill="currentColor" stroke="none"/><circle cx="9.9" cy="6.9" r="2" fill="currentColor" stroke="none"/><circle cx="14.1" cy="6.9" r="2" fill="currentColor" stroke="none"/><circle cx="17.8" cy="10.6" r="2" fill="currentColor" stroke="none"/>',
        'alimentacao' => '<path d="M3 12.5h18"/><path d="M4.5 12.5c0 4 3.4 6.5 7.5 6.5s7.5-2.5 7.5-6.5"/><circle cx="9" cy="9.3" r="1.2"/><circle cx="12.6" cy="8.2" r="1.2"/><circle cx="15.6" cy="9.8" r="1"/>',
        'medicacao' => '<rect x="2.6" y="8.5" width="18.8" height="7" rx="3.5" transform="rotate(-35 12 12)"/><path d="M10 9.1 14 14.9"/>',
        'passeio' => '<path d="M6.5 17.5c3-.5 3.5-4.5 6.5-5.5s4-3.5 4.6-5" stroke-dasharray="2.2 2.6"/><circle cx="5" cy="18.5" r="2"/><circle cx="18.5" cy="5.5" r="2"/>',
        'higiene' => '<path d="M12 3.5c3 4 6 7.4 6 10.8a6 6 0 0 1-12 0c0-3.4 3-6.8 6-10.8z"/><path d="M9.3 14.6a2.8 2.8 0 0 0 2.4 2.5"/>',
        'peso' => '<rect x="3.5" y="4" width="17" height="16" rx="4"/><path d="M8 11a4 4 0 0 1 8 0"/><path d="m12 11 1.9-2.1"/>',
        'vacina' => '<path d="m18 2.5 3.5 3.5"/><path d="m17 7 2.8-2.8"/><path d="M19 9 9 19a1.2 1.2 0 0 1-1.7 0l-2.3-2.3a1.2 1.2 0 0 1 0-1.7L15 5"/><path d="m14 4 6 6"/><path d="m9.5 10.5 2 2"/><path d="m7 13 2 2"/><path d="m5 19-2.5 2.5"/>',
        'vermifugo' => '<circle cx="12" cy="12" r="8"/><path d="m6.6 17.4 10.8-10.8"/>',
        'consulta' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><path d="M12 8v8M8 12h8"/>',
        'observacao' => '<path d="M6 3.5h8.5L19 8v12.5H6z"/><path d="M14 3.5V8h5"/><path d="M9 12h7M9 15.5h5"/>',
        'painel' => '<path d="M4 11 12 4l8 7v9h-5.2v-5.8H9.2V20H4z"/>',
        'pets' => '<ellipse cx="12" cy="16.2" rx="4.4" ry="3.6"/><circle cx="6.2" cy="10.6" r="1.8"/><circle cx="9.9" cy="6.9" r="1.8"/><circle cx="14.1" cy="6.9" r="1.8"/><circle cx="17.8" cy="10.6" r="1.8"/>',
        'lembretes' => '<path d="M6 16v-5a6 6 0 0 1 12 0v5l1.6 2.2H4.4z"/><path d="M10 20.5a2 2 0 0 0 4 0"/>',
        'conta' => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1.4-3.8 4.2-5.7 7.5-5.7s6.1 1.9 7.5 5.7"/>',
        'relogio' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'mais' => '<path d="M12 5v14M5 12h14"/>',
        'documento' => '<path d="M6 3.5h8.5L19 8v12.5H6z"/><path d="M14 3.5V8h5"/><path d="M12 11v6m-2.5-2.5L12 17l2.5-2.5"/>',
        'editar' => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/>',
        'lixeira' => '<path d="M4.5 7h15"/><path d="M9.5 7V4.5h5V7"/><path d="M6.5 7l1 13h9l1-13"/>',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'icone']) }} width="{{ $tamanho }}" height="{{ $tamanho }}" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">{!! $caminhos[$nome] ?? '' !!}</svg>
