@if ($paginator->hasPages())
    <nav class="paginacao" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span></span>
        @else
            <a class="botao botao--secundario botao--pequeno" href="{{ $paginator->previousPageUrl() }}" rel="prev">Registros mais recentes</a>
        @endif
        <span class="texto-suave pequeno">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="botao botao--secundario botao--pequeno" href="{{ $paginator->nextPageUrl() }}" rel="next">Registros mais antigos</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
