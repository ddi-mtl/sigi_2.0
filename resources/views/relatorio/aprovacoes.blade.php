@extends('relatorio.layout')
@section('titulo', 'Aprovações GGA')

@php use App\Support\RelatorioCalculo as Calc; @endphp

@section('conteudo')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1 class="r-title">Aprovações GGA</h1>
        <p class="r-sub">Valide ou devolva os valores submetidos e feche o dia quando estiver completo.</p>
    </div>
    <form method="GET" class="r-toolbar">
        <div>
            <label class="form-label r-help mb-1">Data</label>
            <input type="date" name="data" value="{{ $data }}" max="{{ now()->toDateString() }}" class="form-control" onchange="this.form.submit()">
        </div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="r-card r-kpi"><div class="r-kpi-l">Por validar</div><div class="r-kpi-v text-warning">{{ $resumo['por_validar'] }}</div><div class="r-kpi-s">submetidos e à espera</div></div></div>
    <div class="col-6 col-lg-3"><div class="r-card r-kpi"><div class="r-kpi-l">Validados</div><div class="r-kpi-v text-success">{{ $resumo['validados'] }}</div><div class="r-kpi-s">de {{ $resumo['total'] }} indicadores</div></div></div>
    <div class="col-6 col-lg-3"><div class="r-card r-kpi"><div class="r-kpi-l">Devolvidos</div><div class="r-kpi-v text-danger">{{ $resumo['devolvidos'] }}</div><div class="r-kpi-s">à espera de correcção</div></div></div>
    <div class="col-6 col-lg-3"><div class="r-card r-kpi"><div class="r-kpi-l">Em falta</div><div class="r-kpi-v">{{ $resumo['em_falta'] }}</div><div class="r-kpi-s">sem reporte neste dia</div></div></div>
</div>

@if($fecho)
    <div class="r-lock mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="uil-lock me-1"></i> Dia fechado por {{ optional($fecho->utilizador)->name }} em {{ $fecho->fechado_em->format('d/m/Y H:i') }}.</span>
        @if(Auth::user()->hasRole('supervisor'))
            <form method="POST" action="{{ route('relatorio.reabrir') }}" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="data" value="{{ $data }}">
                <input type="text" name="motivo" class="form-control form-control-sm" placeholder="Motivo da reabertura" required>
                <button class="btn btn-sm btn-outline-danger">Reabrir</button>
            </form>
        @endif
    </div>
@endif

<div class="row g-3">
    <div class="col-xxl-9">
        <div class="r-card">
            <div class="r-card-h">
                <h3>Registos submetidos em {{ \Carbon\Carbon::parse($data)->format('d/m/Y') }}</h3>
                @if(! $fecho)
                    <div class="d-flex gap-2">
                        @if($resumo['por_validar'])
                            <form method="POST" action="{{ route('relatorio.validar_todos') }}" onsubmit="return confirm('Validar todos os {{ $resumo['por_validar'] }} registos por validar?')">
                                @csrf <input type="hidden" name="data" value="{{ $data }}">
                                <button class="btn btn-sm btn-success"><i class="uil-check me-1"></i> Validar todos</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('relatorio.fechar') }}" onsubmit="return confirm('Fechar o dia? Depois de fechado, ninguém pode alterar os valores.')">
                            @csrf <input type="hidden" name="data" value="{{ $data }}">
                            <button class="btn btn-sm btn-dark" @disabled($resumo['por_validar'] > 0) title="{{ $resumo['por_validar'] ? 'Ainda há registos por validar' : '' }}"><i class="uil-lock me-1"></i> Fechar o dia</button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="table-responsive">
                <table class="r-table">
                    <thead><tr>
                        <th>Área</th><th>Indicador</th><th class="num">Meta</th><th class="num">Realizado</th><th>Estado</th>
                        <th>Responsável</th><th>Fonte / nota</th><th>Validação</th><th></th>
                    </tr></thead>
                    <tbody>
                    @forelse($registos as $r)
                        @php $ind = $r->indicador; $estado = Calc::estado($r->meta, $r->realizado, $ind->sentido); @endphp
                        <tr>
                            <td class="fw-bold">{{ optional($ind->area)->codigo }}</td>
                            <td>{{ $ind->indicador }}<div class="r-code">{{ $ind->codigo }}</div></td>
                            <td class="num">{{ Calc::fmt($r->meta, $ind->unidade) }}</td>
                            <td class="num fw-bold">{{ Calc::fmt($r->realizado, $ind->unidade) }}</td>
                            <td>@include('relatorio._estado', ['estado' => $estado])</td>
                            <td>{{ optional($r->responsavel)->name }}<div class="r-help">{{ optional($r->submetido_em)->format('d/m H:i') }}</div></td>
                            <td class="small" style="max-width:240px">
                                @if($r->fonte)<div><span class="r-help">Fonte:</span> {{ $r->fonte }}</div>@endif
                                @if($r->nota)<div>{{ \Illuminate\Support\Str::limit($r->nota, 120) }}</div>@endif
                                @if($r->evidencia)<a href="{{ route('relatorio.evidencia', $r) }}"><i class="uil-paperclip"></i> {{ \Illuminate\Support\Str::limit($r->evidencia_nome, 30) }}</a>@endif
                            </td>
                            <td>
                                @include('relatorio._validacao', ['estado' => $r->estado])
                                @if($r->comentario_validacao)<div class="small text-muted mt-1">{{ $r->comentario_validacao }}</div>@endif
                            </td>
                            <td class="text-nowrap">
                                @if(! $fecho)
                                    @if($r->estado === 'submetido')
                                        <form method="POST" action="{{ route('relatorio.decidir', $r) }}" class="d-inline">
                                            @csrf <input type="hidden" name="acao" value="validar">
                                            <button class="btn btn-sm btn-success" title="Validar"><i class="uil-check"></i></button>
                                        </form>
                                    @endif
                                    @if(in_array($r->estado, ['submetido', 'validado']))
                                        <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#dev{{ $r->id }}" title="Devolver"><i class="uil-redo"></i></button>
                                    @endif
                                @endif
                                <a href="{{ route('relatorio.alteracoes', $r) }}" class="btn btn-sm btn-light border" title="Alterações"><i class="uil-history"></i></a>
                            </td>
                        </tr>
                        @if(! $fecho && in_array($r->estado, ['submetido', 'validado']))
                            <tr class="collapse" id="dev{{ $r->id }}">
                                <td colspan="9">
                                    <form method="POST" action="{{ route('relatorio.decidir', $r) }}" class="d-flex gap-2">
                                        @csrf <input type="hidden" name="acao" value="devolver">
                                        <input type="text" name="comentario" class="form-control form-control-sm" placeholder="Motivo da devolução (o responsável vê esta mensagem)" required maxlength="500">
                                        <button class="btn btn-sm btn-danger">Devolver</button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="9" class="r-help p-4 text-center">Ainda não há registos submetidos para este dia.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xxl-3">
        <div class="r-card mb-3">
            <div class="r-card-h"><h3>Indicadores em falta</h3><span class="r-pill neutral">{{ $emFalta->count() }}</span></div>
            <div class="r-card-b p-0">
                <ul class="list-group list-group-flush">
                    @forelse($emFalta->groupBy('area') as $area => $itens)
                        <li class="list-group-item"><strong>{{ $area }}</strong> <span class="r-help">· {{ $itens->pluck('codigo')->join(', ') }}</span></li>
                    @empty
                        <li class="list-group-item r-help">Todas as áreas reportaram.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="r-card">
            <div class="r-card-h"><h3>Dias com pendentes</h3></div>
            <div class="r-card-b p-0">
                <ul class="list-group list-group-flush">
                    @forelse($pendentesDias as $p)
                        <li class="list-group-item d-flex justify-content-between">
                            <a href="{{ route('relatorio.aprovacoes', ['data' => \Carbon\Carbon::parse($p->data)->toDateString()]) }}">{{ \Carbon\Carbon::parse($p->data)->format('d/m/Y') }}</a>
                            <span class="r-pill warn">{{ $p->total }}</span>
                        </li>
                    @empty
                        <li class="list-group-item r-help">Nada pendente.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
