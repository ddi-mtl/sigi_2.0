@extends('relatorio.layout')
@section('titulo', 'Configuração')

@php use App\Support\RelatorioCalculo as Calc; @endphp

@section('conteudo')
<div class="mb-3">
    <h1 class="r-title">Configuração</h1>
    <p class="r-sub">Áreas, responsáveis e indicadores. O director da direcção e o coordenador/chefe do departamento ligados a uma área são responsáveis automaticamente.</p>
</div>

<div class="row g-3">
    <div class="col-xxl-5">
        <div class="r-card mb-3">
            <div class="r-card-h"><h3>Atribuir acesso</h3></div>
            <div class="r-card-b">
                <form method="POST" action="{{ route('relatorio.membro.adicionar') }}" class="row g-2">
                    @csrf
                    <div class="col-md-5">
                        <select name="user_id" class="form-select" required>
                            <option value="">Colaborador…</option>
                            @foreach($utilizadores as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="papel" class="form-select" required>
                            <option value="responsavel">Responsável</option>
                            <option value="aprovador">Aprovador GGA</option>
                            <option value="consulta">Consulta (dashboard)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="area_id" class="form-select">
                            <option value="">Área</option>
                            @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->codigo }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid"><button class="btn btn-primary">Adicionar</button></div>
                </form>
                <div class="r-help mt-2">A área só é usada para "Responsável". Aprovadores e consulta vêem todas as áreas.</div>

                @if($globais->count())
                    <div class="mt-3">
                        @foreach($globais as $m)
                            <span class="r-pill {{ $m->papel === 'aprovador' ? 'warn' : 'info' }} me-1 mb-1">
                                {{ optional($m->user)->name }} · {{ $m->papel === 'aprovador' ? 'Aprovador' : 'Consulta' }}
                                <form method="POST" action="{{ route('relatorio.membro.remover', $m) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-link btn-sm p-0 ms-1 text-reset" title="Remover">×</button></form>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="r-card">
            <div class="r-card-h"><h3>Áreas</h3></div>
            <div class="table-responsive">
                <table class="r-table">
                    <thead><tr><th>Área</th><th>Ligada a</th><th>Responsáveis</th></tr></thead>
                    <tbody>
                    @foreach($areas as $a)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('relatorio.area.guardar') }}" class="d-flex flex-column gap-1">
                                    @csrf <input type="hidden" name="id" value="{{ $a->id }}">
                                    <input name="codigo" value="{{ $a->codigo }}" class="form-control form-control-sm fw-bold" style="max-width:110px">
                                    <input name="nome" value="{{ $a->nome }}" class="form-control form-control-sm">
                                    <select name="direccao_id" class="form-select form-select-sm">
                                        <option value="">Direcção: nenhuma</option>
                                        @foreach($direccoes as $d)<option value="{{ $d->id }}" @selected($a->direccao_id == $d->id)>{{ $d->sigla }} · {{ $d->direccao }}</option>@endforeach
                                    </select>
                                    <select name="departamento_id" class="form-select form-select-sm">
                                        <option value="">Departamento: nenhum</option>
                                        @foreach($departamentos as $d)<option value="{{ $d->id }}" @selected($a->departamento_id == $d->id)>{{ $d->sigla }} · {{ $d->departamento }}</option>@endforeach
                                    </select>
                                    <button class="btn btn-sm btn-light border">Guardar</button>
                                </form>
                            </td>
                            <td class="small">
                                @if($a->direccao)<div>Director: {{ optional(\App\Models\User::find($a->direccao->director))->name }}</div>@endif
                                @if($a->departamento)
                                    <div>Coordenador: {{ optional(\App\Models\User::find($a->departamento->coordenador))->name }}</div>
                                    <div>Chefe: {{ optional(\App\Models\User::find($a->departamento->chefe))->name }}</div>
                                @endif
                                @if(! $a->direccao && ! $a->departamento)<span class="r-help">Sem ligação: atribua responsáveis à mão</span>@endif
                            </td>
                            <td>
                                @forelse($a->membros->where('papel', 'responsavel') as $m)
                                    <span class="r-pill info mb-1">{{ optional($m->user)->name }}
                                        <form method="POST" action="{{ route('relatorio.membro.remover', $m) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-link btn-sm p-0 ms-1 text-reset" title="Remover">×</button></form>
                                    </span>
                                @empty
                                    <span class="r-help">—</span>
                                @endforelse
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="r-card-b border-top">
                <form method="POST" action="{{ route('relatorio.area.guardar') }}" class="row g-2">
                    @csrf
                    <div class="col-3"><input name="codigo" class="form-control form-control-sm" placeholder="Código" required></div>
                    <div class="col-6"><input name="nome" class="form-control form-control-sm" placeholder="Nome da nova área" required></div>
                    <div class="col-3 d-grid"><button class="btn btn-sm btn-primary">Nova área</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xxl-7">
        <div class="r-card">
            <div class="r-card-h"><h3>Indicadores</h3><span class="r-help">Alterar a meta só afecta registos novos. Os já registados guardam a meta da altura.</span></div>
            <div class="table-responsive">
                <table class="r-table">
                    <thead><tr><th>Código</th><th>Área</th><th>Indicador</th><th>Período</th><th>Unid.</th><th>Meta</th><th>Sentido</th><th>Activo</th><th></th></tr></thead>
                    <tbody>
                    @foreach($indicadores as $i)
                        @php $f = 'f-ind-' . $i->id; @endphp
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('relatorio.indicador.guardar') }}" id="{{ $f }}">@csrf <input type="hidden" name="id" value="{{ $i->id }}"></form>
                                <input form="{{ $f }}" name="codigo" value="{{ $i->codigo }}" class="form-control form-control-sm" style="width:70px">
                            </td>
                            <td><select form="{{ $f }}" name="area_id" class="form-select form-select-sm">@foreach($areas as $a)<option value="{{ $a->id }}" @selected($i->area_id == $a->id)>{{ $a->codigo }}</option>@endforeach</select></td>
                            <td><input form="{{ $f }}" name="indicador" value="{{ $i->indicador }}" class="form-control form-control-sm" style="min-width:180px">
                                <input form="{{ $f }}" name="observacao" value="{{ $i->observacao }}" class="form-control form-control-sm mt-1" placeholder="Observação"></td>
                            <td><input form="{{ $f }}" name="periodo" value="{{ $i->periodo }}" class="form-control form-control-sm" style="width:110px"></td>
                            <td><input form="{{ $f }}" name="unidade" value="{{ $i->unidade }}" class="form-control form-control-sm" style="width:70px"></td>
                            <td><input form="{{ $f }}" name="meta" value="{{ $i->meta !== null ? rtrim(rtrim(number_format($i->meta, 4, ',', ''), '0'), ',') : '' }}" class="form-control form-control-sm r-input-num" style="width:130px" placeholder="sem meta"></td>
                            <td><select form="{{ $f }}" name="sentido" class="form-select form-select-sm"><option value=">=" @selected($i->sentido === '>=')>≥</option><option value="<=" @selected($i->sentido === '<=')>≤</option></select></td>
                            <td class="text-center"><input form="{{ $f }}" type="checkbox" name="activo" value="1" class="form-check-input" @checked($i->activo)></td>
                            <td><button form="{{ $f }}" class="btn btn-sm btn-light border">Guardar</button></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="r-card-b border-top">
                <h3 class="h6 fw-bold">Novo indicador</h3>
                <form method="POST" action="{{ route('relatorio.indicador.guardar') }}" class="row g-2">
                    @csrf <input type="hidden" name="activo" value="1">
                    <div class="col-md-2"><input name="codigo" class="form-control form-control-sm" placeholder="K23" required></div>
                    <div class="col-md-2"><select name="area_id" class="form-select form-select-sm" required>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->codigo }}</option>@endforeach</select></div>
                    <div class="col-md-4"><input name="indicador" class="form-control form-control-sm" placeholder="Nome do indicador" required></div>
                    <div class="col-md-2"><input name="periodo" class="form-control form-control-sm" placeholder="Dia, Semana…"></div>
                    <div class="col-md-2"><input name="unidade" class="form-control form-control-sm" placeholder="Kz, %, nº"></div>
                    <div class="col-md-3"><input name="meta" class="form-control form-control-sm" placeholder="Meta"></div>
                    <div class="col-md-2"><select name="sentido" class="form-select form-select-sm"><option value=">=">≥ maior é melhor</option><option value="<=">≤ menor é melhor</option></select></div>
                    <div class="col-md-5"><input name="observacao" class="form-control form-control-sm" placeholder="Observação"></div>
                    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary">Criar</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
