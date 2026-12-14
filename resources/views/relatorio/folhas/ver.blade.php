@extends('relatorio.layout')
@section('titulo', $folha['curto'])

@php
    use App\Support\RelatorioFolhas as Folhas;
    $entrada = collect($folha['colunas'])->where('tipo', '!=', 'calc');
    $valoresEditar = $editar ? $editar->valores : [];
    $corEstado = function ($v) {
        return [
            'Concluído' => 'ok', 'Pago' => 'ok', 'Resolvido' => 'ok', 'Validado' => 'ok', 'Reconciliado' => 'ok', 'Activo' => 'ok', 'OK' => 'ok',
            'Rejeitado' => 'bad', 'Cancelado' => 'neutral', 'Divergente' => 'bad', 'Repor' => 'bad',
            'Aberto' => 'warn', 'Em curso' => 'info', 'Em análise' => 'info', 'Por aprovar' => 'warn', 'Por confirmar' => 'warn', 'Por validar' => 'warn',
        ][$v] ?? null;
    };
@endphp

@section('conteudo')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <a href="{{ route('relatorio.folhas') }}" class="r-help"><i class="uil-arrow-left"></i> Folhas por área</a>
        <h1 class="r-title mt-1">{{ $folha['titulo'] }}</h1>
        <p class="r-sub">Área {{ $folha['area'] }} · {{ $linhas->total() }} {{ $linhas->total() === 1 ? 'linha' : 'linhas' }}@unless($podeEditar) · só consulta @endunless</p>
    </div>
    <div class="d-flex gap-2">
        @if($podeEditar && ! $editar)
            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#form-linha"><i class="uil-plus me-1"></i> Nova linha</button>
        @endif
        <a href="{{ route('relatorio.folhas.exportar', array_merge(['slug' => $folha['slug']], $filtros)) }}" class="btn btn-success"><i class="uil-file-download-alt me-1"></i> Excel</a>
    </div>
</div>

@if($podeEditar)
<div class="collapse {{ $editar || $errors->any() || session('avisos') ? 'show' : '' }} mb-3" id="form-linha">
    <form method="POST" action="{{ route('relatorio.folhas.guardar', $folha['slug']) }}" class="r-card">
        @csrf
        @if($editar)
            <input type="hidden" name="id" value="{{ $editar->id }}">
            <input type="hidden" name="versao" value="{{ optional($editar->updated_at)->timestamp }}">
        @endif
        <div class="r-card-h"><h3>{{ $editar ? 'Editar linha' : 'Nova linha' }}</h3>
            <span class="r-help">Colunas calculadas ({{ collect($folha['colunas'])->where('tipo', 'calc')->pluck('rotulo')->join(', ') ?: 'nenhuma' }}) são preenchidas pelo sistema.</span></div>
        <div class="r-card-b">
            <div class="row g-2">
                @foreach($entrada as $col)
                    @php $nome = "v[{$col['chave']}]"; $val = old("v.{$col['chave']}", Folhas::paraCampo($col, $valoresEditar[$col['chave']] ?? null)); @endphp
                    <div class="{{ $col['tipo'] === 'textolongo' ? 'col-md-6' : 'col-6 col-md-3 col-xl-2' }}">
                        <label class="form-label r-help mb-1">{{ $col['rotulo'] }}@if($col['unidade'] && $col['unidade'] !== 'dias') ({{ $col['unidade'] }})@endif</label>
                        @switch($col['tipo'])
                            @case('data')
                                <input type="date" name="{{ $nome }}" value="{{ $val }}" class="form-control form-control-sm">
                                @break
                            @case('lista')
                                <select name="{{ $nome }}" class="form-select form-select-sm">
                                    <option value=""></option>
                                    @foreach($col['opcoes'] as $o)<option value="{{ $o }}" @selected($val === $o)>{{ $o }}</option>@endforeach
                                </select>
                                @break
                            @case('numero')
                                <input type="text" inputmode="decimal" name="{{ $nome }}" value="{{ $val }}" class="form-control form-control-sm r-input-num">
                                @break
                            @case('textolongo')
                                <textarea name="{{ $nome }}" rows="2" maxlength="2000" class="form-control form-control-sm">{{ $val }}</textarea>
                                @break
                            @default
                                <input type="text" name="{{ $nome }}" value="{{ $val }}" maxlength="255" class="form-control form-control-sm">
                        @endswitch
                    </div>
                @endforeach
            </div>
            <div class="d-flex gap-2 justify-content-end mt-3">
                @if($editar)<a href="{{ route('relatorio.folhas.ver', $folha['slug']) }}" class="btn btn-light border">Cancelar</a>@endif
                <button class="btn btn-primary"><i class="uil-save me-1"></i> Guardar</button>
            </div>
        </div>
    </form>
</div>
@endif

<form method="GET" class="r-card r-card-b mb-3">
    <div class="r-toolbar">
        <div><label class="form-label r-help mb-1">De</label><input type="date" name="de" value="{{ $filtros['de'] ?? '' }}" class="form-control"></div>
        <div><label class="form-label r-help mb-1">Até</label><input type="date" name="ate" value="{{ $filtros['ate'] ?? '' }}" class="form-control"></div>
        <div><label class="form-label r-help mb-1">Pesquisar</label><input type="text" name="q" value="{{ $filtros['q'] ?? '' }}" class="form-control" placeholder="Texto em qualquer coluna"></div>
        <button class="btn btn-primary">Filtrar</button>
        @if(array_filter($filtros))<a href="{{ route('relatorio.folhas.ver', $folha['slug']) }}" class="btn btn-light border">Limpar</a>@endif
    </div>
</form>

<div class="r-card">
    <div class="table-responsive">
        <table class="r-table">
            <thead><tr>
                @foreach($folha['colunas'] as $col)
                    <th class="{{ in_array($col['tipo'], ['numero', 'calc']) ? 'num' : '' }}">{{ $col['rotulo'] }}@if($col['tipo'] === 'calc') <i class="uil-calculator-alt" title="Calculado pelo sistema"></i>@endif</th>
                @endforeach
                <th></th>
            </tr></thead>
            <tbody>
            @forelse($linhas as $l)
                @php $v = Folhas::calcular($folha['slug'], $l->valores ?? []); @endphp
                <tr>
                    @foreach($folha['colunas'] as $col)
                        @php $txt = Folhas::mostrar($col, $v[$col['chave']] ?? null); $cor = $corEstado($v[$col['chave']] ?? null); @endphp
                        <td class="{{ in_array($col['tipo'], ['numero', 'calc']) ? 'num' : '' }} {{ $col['tipo'] === 'calc' ? 'fw-bold' : '' }} {{ $col['tipo'] === 'data' || in_array($col['chave'], ['id', 'referencia']) ? 'text-nowrap' : '' }}" @if($col['tipo'] === 'textolongo') style="min-width:220px" @endif>
                            @if($cor && $txt !== '')<span class="r-pill {{ $cor }}">{{ $txt }}</span>
                            @elseif($col['chave'] === 'dias_atraso' && ($v['dias_atraso'] ?? 0) > 0)<span class="r-delta-down">{{ $txt }}</span>
                            @else{{ $txt }}@endif
                        </td>
                    @endforeach
                    <td class="text-nowrap">
                        @if($podeEditar)
                            <a href="{{ route('relatorio.folhas.ver', ['slug' => $folha['slug'], 'editar' => $l->id]) }}" class="btn btn-sm btn-light border" title="Editar"><i class="uil-pen"></i></a>
                            <form method="POST" action="{{ route('relatorio.folhas.apagar', [$folha['slug'], $l->id]) }}" class="d-inline" onsubmit="return confirm('Apagar esta linha? Fica guardada no registo de alterações.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border text-danger" title="Apagar"><i class="uil-trash-alt"></i></button>
                            </form>
                        @endif
                        <a href="{{ route('relatorio.folhas.alteracoes', [$folha['slug'], $l->id]) }}" class="btn btn-sm btn-light border" title="Alterações"><i class="uil-history"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($folha['colunas']) + 1 }}" class="r-help p-4 text-center">Ainda sem linhas nesta folha.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($linhas->hasPages())<div class="r-card-b">{{ $linhas->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
