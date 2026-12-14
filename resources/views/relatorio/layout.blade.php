@php
    $acesso = \App\Support\RelatorioAcesso::para();
    $rota = Route::currentRouteName();
@endphp
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Relatório') | Multitel SIGI</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/multitell.JPG') }}">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/relatorio-modulo.css') }}?v=1" rel="stylesheet">
</head>
<body class="relatorio">

<header class="r-topbar">
    <div class="container-fluid px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-3">
        <a class="r-brand" href="{{ route('relatorio.inicio') }}">
            <img src="{{ asset('assets/images/multitel.png') }}" alt="Multitel">
            <span>Relatório diário</span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <a class="r-back d-none d-md-inline" href="{{ route('dashboard') }}"><i class="uil-arrow-left"></i> Voltar ao SIGI</a>
            <span class="r-user d-flex align-items-center gap-2">
                <img src="{{ asset('assets/images/users/' . Auth::user()->avatar) }}" alt="" onerror="this.style.display='none'">
                <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
            </span>
        </div>
    </div>
    <nav class="r-nav">
        <div class="container-fluid px-3 px-lg-4">
            <ul class="nav">
                @if($acesso->preenche())
                    <li class="nav-item"><a class="nav-link {{ $rota === 'relatorio.registo' ? 'active' : '' }}" href="{{ route('relatorio.registo') }}"><i class="uil-edit-alt me-1"></i> Registo diário</a></li>
                @endif
                @if($acesso->aprovador())
                    <li class="nav-item"><a class="nav-link {{ $rota === 'relatorio.aprovacoes' ? 'active' : '' }}" href="{{ route('relatorio.aprovacoes') }}"><i class="uil-check-circle me-1"></i> Aprovações GGA</a></li>
                @endif
                @if($acesso->consulta())
                    <li class="nav-item"><a class="nav-link {{ $rota === 'relatorio.dashboard' ? 'active' : '' }}" href="{{ route('relatorio.dashboard') }}"><i class="uil-chart-line me-1"></i> Dashboard</a></li>
                @endif
                <li class="nav-item"><a class="nav-link {{ in_array($rota, ['relatorio.historico', 'relatorio.alteracoes']) ? 'active' : '' }}" href="{{ route('relatorio.historico') }}"><i class="uil-history me-1"></i> Histórico</a></li>
                <li class="nav-item"><a class="nav-link {{ str_starts_with((string) $rota, 'relatorio.folhas') ? 'active' : '' }}" href="{{ route('relatorio.folhas') }}"><i class="uil-table me-1"></i> Folhas por área</a></li>
                <li class="nav-item"><a class="nav-link {{ $rota === 'relatorio.guia' ? 'active' : '' }}" href="{{ route('relatorio.guia') }}"><i class="uil-question-circle me-1"></i> Guia</a></li>
                @if($acesso->admin())
                    <li class="nav-item"><a class="nav-link {{ $rota === 'relatorio.configuracao' ? 'active' : '' }}" href="{{ route('relatorio.configuracao') }}"><i class="uil-cog me-1"></i> Configuração</a></li>
                @endif
                <li class="nav-item d-md-none"><a class="nav-link" href="{{ route('dashboard') }}"><i class="uil-arrow-left me-1"></i> SIGI</a></li>
            </ul>
        </div>
    </nav>
</header>

<main class="r-page">
    <div class="container-fluid px-3 px-lg-4">
        @foreach (['sucesso' => 'success', 'erro' => 'danger', 'info' => 'info'] as $chave => $cor)
            @if(session($chave))
                <div class="alert alert-{{ $cor }} alert-dismissible fade show" role="alert">
                    {{ session($chave) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif
        @endforeach
        @if(session('avisos') && count(session('avisos')))
            <div class="alert alert-warning">
                <strong>Atenção:</strong>
                <ul class="mb-0">@foreach(session('avisos') as $a)<li>{{ $a }}</li>@endforeach</ul>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('conteudo')
    </div>
</main>

<script src="{{ asset('assets/js/vendor.min.js') }}"></script>
@stack('scripts')
</body>
</html>
