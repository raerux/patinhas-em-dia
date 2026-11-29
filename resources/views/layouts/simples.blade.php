<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.head')
</head>
<body>
<header class="topo">
    <div class="topo__interno">
        <a class="marca" href="{{ url('/') }}"><x-icone nome="pata" :tamanho="28" />Patinhas em Dia</a>
    </div>
</header>
<main id="conteudo" class="conteudo">
    @yield('conteudo')
</main>
</body>
</html>
