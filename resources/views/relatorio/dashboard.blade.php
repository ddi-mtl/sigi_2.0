@extends('relatorio.layout')
@section('titulo', 'Dashboard')

@php use App\Support\RelatorioCalculo as Calc; @endphp

@section('conteudo')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1 class="r-title">Dashboard consolidado</h1>
        <p class="r-sub">
            Situação de {{ \Carbon\Carbon::parse($data)->format('d/m/Y') }}
            @if($fecho) · <span class="r-pill ok"><i class="uil-lock"></i> Dia fechado</span>
            @else · <span class="r-pill warn">Dia em aberto, valores podem mudar</span>@endif
        </p>
    </div>
    <form method="GET" class="r-toolbar">
        <div>
            <label class="form-label r-help mb-1">Data</label>
            <input type="date" name="data" value="{{ $data }}" max="{{ now()->toDateString() }}" class="form-control">
        </div>
        <div>
            <label class="form-label r-help mb-1">Comparar com</label>
            <input type="date" name="comparar" value="{{ $anterior }}" max="{{ now()->toDateString() }}" class="form-control">
        </div>
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="validados" value="1" id="soval" @checked($soValidados)>
            <label class="form-check-label" for="soval">Só validados</label>
        </div>
        <button class="btn btn-primary">Ver</button>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="r-card r-kpi">
        <div class="r-kpi-l">Na meta</div>
        <div class="r-kpi-v text-success">{{ $resumo['pct_meta'] !== null ? $resumo['pct_meta'] . ' %' : '—' }}</div>
        <div class="r-kpi-s">{{ $resumo['na_meta'] }} na meta · {{ $resumo['desvio'] }} com desvio</div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="r-card r-kpi">
        <div class="r-kpi-l">Reporte</div>
        <div class="r-kpi-v">{{ $resumo['pct_reporte'] !== null ? $resumo['pct_reporte'] . ' %' : '—' }}</div>
        <div class="r-kpi-s">{{ $resumo['com_dados'] }} de {{ $resumo['total'] }} indicadores reportados</div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="r-card r-kpi">
        <div class="r-kpi-l">Validados GGA</div>
        <div class="r-kpi-v">{{ $resumo['validados'] }}</div>
        <div class="r-kpi-s">{{ $resumo['por_validar'] }} por validar · {{ $resumo['devolvidos'] }} devolvidos</div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="r-card r-kpi">
        <div class="r-kpi-l">Em falta</div>
        <div class="r-kpi-v {{ $resumo['em_falta'] ? 'text-danger' : '' }}">{{ $resumo['em_falta'] }}</div>
        <div class="r-kpi-s">indicadores sem reporte</div>
    </div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><a href="{{ route('relatorio.folhas.ver', 'decisoes-dg') }}" class="r-card r-kpi d-block text-reset text-decoration-none">
        <div class="r-kpi-l">Decisões DG em aberto</div>
        <div class="r-kpi-v">{{ $controlo['decisoes_abertas'] }}</div>
        <div class="r-kpi-s {{ $controlo['decisoes_atraso'] ? 'text-danger fw-bold' : '' }}">{{ $controlo['decisoes_atraso'] }} com prazo ultrapassado</div>
    </a></div>
    <div class="col-md-4"><a href="{{ route('relatorio.folhas.ver', 'meritos') }}" class="r-card r-kpi d-block text-reset text-decoration-none">
        <div class="r-kpi-l">Méritos pendentes</div>
        <div class="r-kpi-v">{{ $controlo['meritos_pendentes'] }}</div>
        <div class="r-kpi-s">{{ $controlo['meritos_criticos'] }} de criticidade alta</div>
    </a></div>
    <div class="col-md-4"><a href="{{ route('relatorio.folhas.ver', 'reconciliacao') }}" class="r-card r-kpi d-block text-reset text-decoration-none">
        <div class="r-kpi-l">Divergências por reconciliar</div>
        <div class="r-kpi-v {{ $controlo['divergencias_abertas'] ? 'text-warning' : '' }}">{{ $controlo['divergencias_abertas'] }}</div>
        <div class="r-kpi-s">folha Reconciliação</div>
    </a></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="r-card h-100">
            <div class="r-card-h"><h3>% na meta por área</h3><span class="r-help">só indicadores com meta e valor</span></div>
            <div class="r-card-b"><div id="graf-areas" style="min-height:280px"></div></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="r-card h-100">
            <div class="r-card-h"><h3>Evolução</h3><span class="r-help">últimos {{ $tendencia->count() }} dias com reporte</span></div>
            <div class="r-card-b"><div id="graf-tendencia" style="min-height:280px"></div></div>
        </div>
    </div>
</div>

<div class="r-card">
    <div class="r-card-h">
        <h3>Indicadores</h3>
        <span class="r-help">@if($anterior) Comparação (Sintonia) com {{ \Carbon\Carbon::parse($anterior)->format('d/m/Y') }} @endif</span>
    </div>
    <div class="table-responsive">
        <table class="r-table">
            <thead><tr>
                <th>Indicador</th><th>Período</th><th class="num">Meta</th><th class="num">Realizado</th>
                <th class="num">Desvio favorável</th><th>Estado</th><th>Validação</th>
                @if($anterior)<th class="num">Anterior</th><th class="num">Variação</th>@endif
            </tr></thead>
            <tbody>
            @foreach($linhas->groupBy('area') as $area => $grupo)
                <tr class="r-area-row"><td colspan="{{ $anterior ? 9 : 7 }}">{{ $area }} · {{ $grupo->first()->area_nome }}</td></tr>
                @foreach($grupo as $l)
                    @php
                        $ant = $linhasAnt->get($l->codigo);
                        $antVal = $ant ? $ant->realizado : null;
                        $var = ($antVal !== null && $l->realizado !== null) ? $l->realizado - $antVal : null;
                        $melhor = ($var === null || abs($var) < 0.000001) ? null : ($l->sentido === '<=' ? $var < 0 : $var > 0);
                    @endphp
                    <tr>
                        <td>{{ $l->indicador }} <span class="r-code ms-1">{{ $l->codigo }}</span></td>
                        <td class="r-help">{{ $l->periodo }}</td>
                        <td class="num">{{ Calc::fmt($l->meta, $l->unidade) }}</td>
                        <td class="num fw-bold">{{ Calc::fmt($l->realizado, $l->unidade) }}</td>
                        <td class="num {{ $l->desvio !== null ? ($l->desvio >= 0 ? 'r-delta-up' : 'r-delta-down') : '' }}">
                            {{ $l->desvio !== null ? ($l->desvio >= 0 ? '+' : '') . Calc::fmt($l->desvio, $l->unidade) : '—' }}
                        </td>
                        <td>@include('relatorio._estado', ['estado' => $l->estado])</td>
                        <td>@include('relatorio._validacao', ['estado' => $l->validacao])</td>
                        @if($anterior)
                            <td class="num r-help">{{ Calc::fmt($antVal, $l->unidade) }}</td>
                            <td class="num {{ $melhor === null ? '' : ($melhor ? 'r-delta-up' : 'r-delta-down') }}">
                                {{ $var !== null ? ($var >= 0 ? '+' : '') . Calc::fmt($var, $l->unidade) : '—' }}
                            </td>
                        @endif
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/vendor/apexcharts.min.js') }}"></script>
<script>
(function () {
    var areas = @json($porArea);
    var tend = @json($tendencia);
    if (window.ApexCharts) {
        new ApexCharts(document.querySelector('#graf-areas'), {
            chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'inherit' },
            series: [{ name: '% na meta', data: areas.map(function (a) { return a.pct_meta; }) }],
            xaxis: { categories: areas.map(function (a) { return a.area; }) },
            yaxis: { max: 100, min: 0, labels: { formatter: function (v) { return Math.round(v) + ' %'; } } },
            plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
            colors: ['#0b5ed7'],
            dataLabels: { enabled: false },
            tooltip: { y: { formatter: function (v, o) { var a = areas[o.dataPointIndex]; return v === null ? 'sem dados' : v + ' % (' + a.na_meta + ' de ' + (a.na_meta + a.desvio) + ')'; } } },
            noData: { text: 'Sem dados' }
        }).render();
        new ApexCharts(document.querySelector('#graf-tendencia'), {
            chart: { type: 'line', height: 280, toolbar: { show: false }, fontFamily: 'inherit' },
            series: [
                { name: '% na meta', data: tend.map(function (t) { return t.pct_meta; }) },
                { name: '% de reporte', data: tend.map(function (t) { return t.pct_reporte; }) }
            ],
            xaxis: { categories: tend.map(function (t) { return t.data; }) },
            yaxis: { max: 100, min: 0, labels: { formatter: function (v) { return Math.round(v) + ' %'; } } },
            stroke: { width: 3, curve: 'smooth' },
            colors: ['#15803d', '#6b7280'],
            markers: { size: 4 },
            legend: { position: 'top' },
            noData: { text: 'Sem dados' }
        }).render();
    }
})();
</script>
@endpush
