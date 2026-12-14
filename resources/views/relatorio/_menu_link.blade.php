{{-- Link para o módulo Relatório, incluído no menu lateral de cada perfil.
     O try/catch evita que o menu falhe se as migrations ainda não tiverem sido corridas. --}}
@php
    try {
        $mostrarRelatorio = Auth::check() && \App\Support\RelatorioAcesso::para()->temAcesso();
    } catch (\Throwable $e) {
        $mostrarRelatorio = false;
    }
@endphp
@if($mostrarRelatorio)
    <li class="side-nav-item">
        <a href="{{ route('relatorio.inicio') }}" class="side-nav-link">
            <i class="uil-chart-growth"></i>
            <span class="badge bg-primary float-end">Novo</span>
            <span> Relatório diário </span>
        </a>
    </li>
@endif
