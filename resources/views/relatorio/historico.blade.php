@extends('relatorio.layout')
@section('titulo', 'Histórico')

@php use App\Support\RelatorioCalculo as Calc; @endphp

@section('conteudo')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1 class="r-title">Histórico</h1>
        <p class="r-sub">Todos os valores reportados, com quem reportou e quem validou. Cada alteração fica registada.</p>
    </div>
    <a href="{{ route('relatorio.exportar', request()->query()) }}" class="btn btn-success"><i class="uil-file-download-alt me-1"></i> Exportar Excel</a>
</div>

<form method="GET" class="r-card r-card-b mb-3">
    <div class="r-toolbar">
        <div><label class="form-label r-help mb-1">De</label><input type="date" name="de" value="{{ $filtros['de'] }}" class="form-control"></div>
        <div><label class="form-label r-help mb-1">Até</label><input type="date" name="ate" value="{{ $filtros['ate'] }}" class="form-control"></div>
        <div><label class="form-label r-help mb-1">Área</label>
            <select name="area" class="form-select"><option value="">Todas</option>
                @foreach($areas as $a)<option value="{{ $a->id }}" @selected($filtros['area'] == $a->id)>{{ $a->codigo }}</option>@endforeach
            </select></div>
        <div><label class="form-label r-help mb-1">Indicador</label>
            <select name="indicador" class="form-select"><option value="">Todos</option>
                @foreach($indicadores as $i)<option value="{{ $i->id }}" @selected($filtros['indicador'] == $i->id)>{{ $i->codigo }} · {{ $i->indicador }}</option>@endforeach
            </select></div>
        <div><label class="form-label r-help mb-1">Validação</label>
            <select name="estado" class="form-select"><option value="">Todas</option>
                @foreach(\App\Models\RelatorioRegisto::ESTADOS as $k => $v)<option value="{{ $k }}" @selected($filtros['estado'] === $k)>{{ $v }}</option>@endforeach
            </select></div>
        <button class="btn btn-primary">Filtrar</button>
    </div>
</form>

<div class="row g-3">
    <div class="col-xxl-9">
        <div class="r-card">
            <div class="table-responsive">
                <table class="r-table">
                    <thead><tr>
                        <th>Data</th><th>Área</th><th>Indicador</th><th class="num">Meta</th><th class="num">Realizado</th>
                        <th>Estado</th><th>Validação</th><th>Responsável</th><th>Validado por</th><th></th>
                    </tr></thead>
                    <tbody>
                    @forelse($registos as $r)
                        @php $ind = $r->indicador; @endphp
                        <tr>
                            <td class="text-nowrap">{{ $r->data->format('d/m/Y') }}</td>
                            <td class="fw-bold">{{ optional($ind->area)->codigo }}</td>
                            <td>{{ $ind->indicador }} <span class="r-code">{{ $ind->codigo }}</span></td>
                            <td class="num">{{ Calc::fmt($r->meta, $ind->unidade) }}</td>
                            <td class="num fw-bold">{{ Calc::fmt($r->realizado, $ind->unidade) }}</td>
                            <td>@include('relatorio._estado', ['estado' => Calc::estado($r->meta, $r->realizado, $ind->sentido)])</td>
                            <td>@include('relatorio._validacao', ['estado' => $r->estado])</td>
                            <td>{{ optional($r->responsavel)->name }}</td>
                            <td>{{ optional($r->validador)->name }}</td>
                            <td><a href="{{ route('relatorio.alteracoes', $r) }}" class="btn btn-sm btn-light border" title="Alterações"><i class="uil-history"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="r-help p-4 text-center">Sem registos para estes filtros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($registos->hasPages())<div class="r-card-b">{{ $registos->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
    <div class="col-xxl-3">
        <div class="r-card">
            <div class="r-card-h"><h3>Fechos diários</h3></div>
            <ul class="list-group list-group-flush">
                @forelse($fechos as $f)
                    <li class="list-group-item">
                        <a href="{{ route('relatorio.dashboard', ['data' => $f->data->toDateString()]) }}" class="fw-bold">{{ $f->data->format('d/m/Y') }}</a>
                        <div class="r-help">por {{ optional($f->utilizador)->name }} · {{ $f->fechado_em->format('d/m H:i') }}</div>
                    </li>
                @empty
                    <li class="list-group-item r-help">Ainda não há dias fechados.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
