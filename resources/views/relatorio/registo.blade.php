@extends('relatorio.layout')
@section('titulo', 'Registo diário')

@php use App\Support\RelatorioCalculo as Calc; @endphp

@section('conteudo')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1 class="r-title">Registo diário</h1>
        <p class="r-sub">Preencha os valores da sua área para {{ \Carbon\Carbon::parse($data)->format('d/m/Y') }}. Os cálculos de desvio e estado são feitos automaticamente.</p>
    </div>
    <form method="GET" class="r-toolbar">
        <div>
            <label class="form-label r-help mb-1">Data</label>
            <input type="date" name="data" value="{{ $data }}" max="{{ now()->toDateString() }}" class="form-control" onchange="this.form.submit()">
        </div>
        @if($todasAreas->count() > 1)
            <div>
                <label class="form-label r-help mb-1">Área</label>
                <select name="area" class="form-select" onchange="this.form.submit()">
                    @unless(Auth::user()->hasRole('supervisor'))<option value="">Todas as minhas áreas</option>@endunless
                    @foreach($todasAreas as $a)
                        <option value="{{ $a->id }}" @selected((string) $areaSel === (string) $a->id || (! $areaSel && $areas->count() === 1 && $areas->first()->id === $a->id))>{{ $a->codigo }} · {{ $a->nome }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    </form>
</div>

@if($fecho)
    <div class="r-lock mb-3"><i class="uil-lock me-1"></i> Este dia foi fechado pelo GGA em {{ $fecho->fechado_em->format('d/m/Y H:i') }}. Os valores estão só para consulta.</div>
@endif

@if($areas->isEmpty())
    <div class="r-card r-card-b">Não tem áreas atribuídas. Peça ao administrador do SIGI para o associar a uma área em Relatório › Configuração.</div>
@else
<form method="POST" action="{{ route('relatorio.guardar') }}" enctype="multipart/form-data" id="form-registo">
    @csrf
    <input type="hidden" name="data" value="{{ $data }}">
    <input type="hidden" name="area" value="{{ $areaSel }}">

    @foreach($areas as $area)
        <div class="r-card mb-3">
            <div class="r-card-h">
                <h3>{{ $area->codigo }} · {{ $area->nome }}</h3>
                @php
                    $regsArea = $area->indicadores->map(fn ($i) => $registos->get($i->id))->filter();
                @endphp
                <span class="r-help">{{ $regsArea->whereIn('estado', ['submetido', 'validado'])->count() }} de {{ $area->indicadores->count() }} submetidos</span>
            </div>
            <div class="table-responsive">
                <table class="r-table">
                    <thead>
                        <tr>
                            <th>Indicador</th>
                            <th class="num">Meta</th>
                            <th style="width:160px">Realizado</th>
                            <th>Fonte / corte</th>
                            <th>Nota</th>
                            <th>Evidência</th>
                            <th>Validação</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($area->indicadores as $ind)
                        @php
                            $r = $registos->get($ind->id);
                            $bloqueado = $fecho || ($r && $r->estado === 'validado');
                            $valor = old("linhas.{$ind->id}.realizado", $r && $r->realizado !== null ? rtrim(rtrim(number_format($r->realizado, 4, ',', ''), '0'), ',') : '');
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $ind->indicador }}</div>
                                <div class="r-code">{{ $ind->codigo }} · {{ $ind->periodo }} · {{ $ind->sentido === '>=' ? 'quanto maior, melhor' : 'quanto menor, melhor' }}</div>
                            </td>
                            <td class="num">{{ Calc::fmt($ind->meta, $ind->unidade) }}</td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <input type="text" inputmode="decimal" class="form-control r-input-num" name="linhas[{{ $ind->id }}][realizado]" value="{{ $valor }}" @disabled($bloqueado) placeholder="0">
                                    @if($ind->unidade)<span class="input-group-text">{{ $ind->unidade }}</span>@endif
                                </div>
                                <input type="hidden" name="linhas[{{ $ind->id }}][versao]" value="{{ $r ? optional($r->updated_at)->timestamp : '' }}" @disabled($bloqueado)>
                            </td>
                            <td><input type="text" class="form-control form-control-sm" name="linhas[{{ $ind->id }}][fonte]" value="{{ old("linhas.{$ind->id}.fonte", $r->fonte ?? '') }}" maxlength="150" @disabled($bloqueado) placeholder="Ex.: extracto 17h"></td>
                            <td><textarea class="form-control form-control-sm" rows="1" name="linhas[{{ $ind->id }}][nota]" maxlength="2000" @disabled($bloqueado)>{{ old("linhas.{$ind->id}.nota", $r->nota ?? '') }}</textarea></td>
                            <td style="min-width:180px">
                                @if($r && $r->evidencia)
                                    <a href="{{ route('relatorio.evidencia', $r) }}" class="d-block small text-truncate" style="max-width:180px"><i class="uil-paperclip"></i> {{ $r->evidencia_nome }}</a>
                                @endif
                                @unless($bloqueado)
                                    <input type="file" class="form-control form-control-sm" name="evidencia[{{ $ind->id }}]">
                                @endunless
                            </td>
                            <td>
                                @if($r)
                                    @include('relatorio._validacao', ['estado' => $r->estado])
                                    @if($r->estado === 'devolvido' && $r->comentario_validacao)
                                        <div class="small text-danger mt-1" style="max-width:200px">{{ $r->comentario_validacao }}</div>
                                    @endif
                                    <div class="mt-1"><a href="{{ route('relatorio.alteracoes', $r) }}" class="r-help">Ver alterações</a></div>
                                @else
                                    <span class="r-pill neutral">Por preencher</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="r-help">Esta área ainda não tem indicadores activos.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    @unless($fecho)
        <div class="r-sticky-actions d-flex flex-wrap gap-2 justify-content-end">
            <span class="r-help me-auto align-self-center">O rascunho não conta para o dashboard. Ao submeter, o GGA recebe para validação.</span>
            <button type="submit" name="acao" value="guardar" class="btn btn-light border"><i class="uil-save me-1"></i> Guardar rascunho</button>
            <button type="submit" name="acao" value="submeter" class="btn btn-primary"><i class="uil-message me-1"></i> Submeter ao GGA</button>
        </div>
    @endunless
</form>
@endif
@endsection
