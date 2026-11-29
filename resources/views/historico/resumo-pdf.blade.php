<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Resumo de {{ $pet->nome }}</title>
<style>
    @page { margin: 28px 34px 40px; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #1D2B3A; }
    h1 { font-size: 19px; margin: 0 0 2px; color: #18413A; }
    h2 { font-size: 13px; margin: 18px 0 6px; padding-bottom: 3px; border-bottom: 1.5px solid #24594F; color: #18413A; }
    .sub { color: #4F5B6B; margin: 0 0 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; vertical-align: top; padding: 5px 6px; border-bottom: 1px solid #D3DCD4; }
    th { background: #E1EDE8; font-size: 9.5px; }
    .dados td { border: 0; padding: 2px 6px 2px 0; }
    .dados td.r { color: #4F5B6B; width: 110px; }
    .vazio { color: #4F5B6B; font-style: italic; margin: 0; }
    .rodape { position: fixed; bottom: -24px; left: 0; right: 0; font-size: 8.5px; color: #4F5B6B; }
    .col-data { width: 100px; }
    td:first-child { white-space: nowrap; }
</style>
</head>
<body>
    <div class="rodape">
        Gerado em {{ $geradoEm->format('d/m/Y \à\s H:i') }} pelo Patinhas em Dia. Dados informados pelo tutor; não substituem a avaliação do médico-veterinário.
    </div>

    <h1>Resumo de cuidados: {{ $pet->nome }}</h1>
    <p class="sub">Período de {{ $de->format('d/m/Y') }} a {{ $ate->format('d/m/Y') }}</p>

    <table class="dados">
        <tr><td class="r">Espécie</td><td>{{ $pet->especie }}{{ $pet->raca ? ', ' . $pet->raca : '' }}</td></tr>
        @if ($pet->sexoTexto())<tr><td class="r">Sexo</td><td>{{ $pet->sexoTexto() }}</td></tr>@endif
        @if ($pet->idadeTexto())<tr><td class="r">Idade</td><td>{{ $pet->idadeTexto() }}</td></tr>@endif
        @if ($pet->pesoTexto())<tr><td class="r">Peso cadastrado</td><td>{{ $pet->pesoTexto() }}</td></tr>@endif
        @if ($pet->observacoes)<tr><td class="r">Observações</td><td>{{ $pet->observacoes }}</td></tr>@endif
        <tr><td class="r">Tutor</td><td>{{ $tutor->name }} ({{ $tutor->email }})</td></tr>
    </table>

    @foreach ($tipos as $tipo)
        @php $lista = $registros->get($tipo->value, collect()); @endphp
        <h2>{{ $tipo->label() }}</h2>
        @if ($lista->isEmpty())
            <p class="vazio">Nenhum registro no período.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th class="col-data">Data e hora</th>
                        @if ($tipo === \App\Enums\TipoCuidado::Peso)<th>Peso</th>@endif
                        @if ($tipo === \App\Enums\TipoCuidado::Medicacao)<th>Medicamento</th><th>Dose</th>@endif
                        <th>Observação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lista as $c)
                        <tr>
                            <td>{{ $c->realizado_em->format('d/m/Y H:i') }}</td>
                            @if ($tipo === \App\Enums\TipoCuidado::Peso)<td>{{ $c->detalhe() }}</td>@endif
                            @if ($tipo === \App\Enums\TipoCuidado::Medicacao)<td>{{ $c->medicamento }}</td><td>{{ $c->dose }}</td>@endif
                            <td>{{ $c->observacao }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach
</body>
</html>
