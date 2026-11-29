<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.head')
</head>
<body>
<div class="acesso">
    <aside class="acesso__marca" aria-hidden="true">
        <span class="marca"><x-icone nome="pata" :tamanho="30" />Patinhas em Dia</span>
        <p class="acesso__frase">Remédio, ração e vacina sempre em dia.</p>
        <p class="acesso__apoio">Registre os cuidados do seu pet em segundos, receba lembretes na hora certa e leve o histórico pronto para o veterinário.</p>
        <div class="acesso__pegadas">
            @for ($i = 0; $i < 5; $i++)
                <x-icone nome="pata" :tamanho="96" />
            @endfor
        </div>
    </aside>
    <main id="conteudo" class="acesso__form">
        <div class="acesso__caixa">
            <span class="marca"><x-icone nome="pata" :tamanho="28" />Patinhas em Dia</span>
            @include('partials.avisos')
            @yield('conteudo')
        </div>
    </main>
</div>
<script src="{{ asset('js/app.js') }}?v=1" defer></script>
</body>
</html>
