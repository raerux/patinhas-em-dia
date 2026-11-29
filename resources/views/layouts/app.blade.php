<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.head')
</head>
<body>
<a class="pular-link" href="#conteudo">Pular para o conteúdo</a>

@php
    $secoes = [
        ['rota' => 'painel', 'ativo' => ['painel', 'cuidados.*'], 'icone' => 'painel', 'texto' => 'Painel'],
        ['rota' => 'pets.index', 'ativo' => 'pets.*', 'icone' => 'pets', 'texto' => 'Pets'],
        ['rota' => 'lembretes.index', 'ativo' => 'lembretes.*', 'icone' => 'lembretes', 'texto' => 'Lembretes'],
        ['rota' => 'conta.edit', 'ativo' => 'conta.*', 'icone' => 'conta', 'texto' => 'Minha conta'],
    ];
@endphp

<header class="topo">
    <div class="topo__interno">
        <a class="marca" href="{{ route('painel') }}">
            <x-icone nome="pata" :tamanho="28" />
            Patinhas em Dia
        </a>
        <nav class="nav" aria-label="Principal">
            @foreach ($secoes as $secao)
                <a href="{{ route($secao['rota']) }}" @if (request()->routeIs($secao['ativo'])) aria-current="page" @endif>
                    <x-icone :nome="$secao['icone']" :tamanho="20" />{{ $secao['texto'] }}
                </a>
            @endforeach
        </nav>
        <form class="topo__sair" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="botao-texto">Sair</button>
        </form>
    </div>
</header>

<main id="conteudo" class="conteudo">
    @include('partials.avisos')
    @yield('conteudo')
</main>

<nav class="abas" aria-label="Principal (celular)">
    @foreach ($secoes as $secao)
        <a href="{{ route($secao['rota']) }}" @if (request()->routeIs($secao['ativo'])) aria-current="page" @endif>
            <x-icone :nome="$secao['icone']" :tamanho="22" />{{ $secao['texto'] === 'Minha conta' ? 'Conta' : $secao['texto'] }}
        </a>
    @endforeach
</nav>

<script src="{{ asset('js/app.js') }}?v=1" defer></script>
</body>
</html>
