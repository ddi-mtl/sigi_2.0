@extends('supervisor.layouts.supervisor')

@section('content')
@php
    $idsDirectores = $direccaos->pluck('director')->all();
    $porId = $colaboradores->keyBy('id');

    // membros de cada departamento (sem directores; inclui chefe e coordenador)
    $membrosPorDep = $departamentos->mapWithKeys(function ($d) use ($colaboradores, $meus, $idsDirectores) {
        $ids = $meus->where('departamento', $d->id)->pluck('colaborador')->all();
        $lista = $colaboradores->filter(function ($c) use ($ids, $d, $idsDirectores) {
            return !in_array($c->id, $idsDirectores)
                && (in_array($c->id, $ids) || $c->id == $d->coordenador || $c->id == $d->chefe);
        })->sortBy('name');
        return [$d->id => $lista];
    });

    $semCoordenador = $departamentos->filter(function ($d) use ($porId) { return !$porId->has($d->coordenador); })->count();
    $semChefe       = $departamentos->filter(function ($d) use ($porId) { return !$porId->has($d->chefe); })->count();
@endphp

@include('supervisor.modals.partials.org_css')

<div class="container-fluid">
    @include('supervisor.modals.add_departamento')
    @include('supervisor.modals.edit_departamento')
    @include('supervisor.modals.pop_colaborador')

    <!-- título -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Departamentos</li>
                    </ol>
                </div>
                <h4 class="page-title">Departamentos</h4>
            </div>
        </div>
    </div>

    @include('supervisor.modals.partials.org_alertas')

    <!-- barra de ferramentas -->
    <div class="card">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
                        <input type="text" id="dep-busca" class="form-control"
                               placeholder="Pesquisar departamento, chefe ou coordenador...">
                    </div>
                </div>
                <div class="col-lg-3">
                    <select id="dep-direccao" class="form-select">
                        <option value="">Todas as direções</option>
                        @foreach ($direccaos as $direccao)
                            <option value="{{ $direccao->id }}">{{ $direccao->direccao }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="dep-sem-coord">
                        <label class="form-check-label" for="dep-sem-coord">Sem coordenador</label>
                    </div>
                </div>
                <div class="col-lg-3 text-lg-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_departamento">
                        <i class="mdi mdi-plus-circle me-1"></i>Cadastrar departamento
                    </button>
                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#pop_colaborador">
                        <i class="mdi mdi-account-plus me-1"></i>Agregar
                    </button>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 mt-3 text-muted small">
                <span><i class="mdi mdi-sitemap me-1"></i><b>{{ $direccaos->count() }}</b> direções</span>
                <span><i class="mdi mdi-domain me-1"></i><b>{{ $departamentos->count() }}</b> departamentos</span>
                <span><i class="mdi mdi-account-off-outline me-1"></i><b>{{ $semCoordenador }}</b> sem coordenador</span>
                <span><i class="mdi mdi-account-off-outline me-1"></i><b>{{ $semChefe }}</b> sem chefe</span>
            </div>
        </div>
    </div>

    <!-- departamentos agrupados por direção -->
    @forelse ($direccaos as $direccao)
        @php
            $deps     = $departamentos->where('direccao', $direccao->id);
            $director = $porId->get($direccao->director);
        @endphp
        <section class="dir-section mb-3" data-direccao="{{ $direccao->id }}">
            <div class="card org-dir-header mb-3">
                <div class="card-body py-2 d-flex flex-wrap align-items-center gap-3">
                    <div class="flex-grow-1 org-minw0">
                        <h5 class="mb-0 text-uppercase">
                            {{ $direccao->direccao }}
                            <span class="badge bg-secondary ms-1">{{ $deps->count() }}</span>
                        </h5>
                        <small class="text-muted">{{ $direccao->sigla }}</small>
                    </div>
                    <div>
                        <div class="org-label mb-0">Director</div>
                        @include('supervisor.modals.partials.pessoa', ['pessoa' => $director, 'vazio' => 'Sem director'])
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse ($deps as $departamento)
                    @php
                        $chefe    = $porId->get($departamento->chefe);
                        $coord    = $porId->get($departamento->coordenador);
                        $membros  = $membrosPorDep[$departamento->id];
                        $chefeVal = ($chefe && $chefe->id == $direccao->director) ? 'director' : $departamento->chefe;
                        $coordVal = ($coord && $coord->id == $direccao->director) ? 'director' : $departamento->coordenador;
                        $busca    = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(
                                        $departamento->departamento . ' ' . $departamento->sigla . ' '
                                        . optional($chefe)->name . ' ' . optional($coord)->name));
                    @endphp
                    <div class="col-xl-4 col-md-6 mb-3 dep-item"
                         data-direccao="{{ $direccao->id }}"
                         data-semcoord="{{ $coord ? '0' : '1' }}"
                         data-busca="{{ $busca }}">
                        <div class="card org-card">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="org-minw0">
                                        <h5 class="mt-0 mb-1">{{ $departamento->departamento }}</h5>
                                        <span class="badge bg-light text-dark border">{{ $departamento->sigla }}</span>
                                    </div>
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-vertical font-18"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="#" class="dropdown-item" data-bs-toggle="modal"
                                               data-bs-target="#membros-departamento-{{ $departamento->id }}">
                                                <i class="mdi mdi-account-multiple me-2"></i>Ver colaboradores
                                            </a>
                                            <a href="#" class="dropdown-item" data-bs-toggle="modal"
                                               data-bs-target="#membros-departamento-{{ $departamento->id }}">
                                                <i class="mdi mdi-account-star me-2"></i>Definir coordenador
                                            </a>
                                            <a href="#" class="dropdown-item" data-bs-toggle="modal"
                                               data-bs-target="#pop_colaborador"
                                               data-departamento="{{ $departamento->id }}">
                                                <i class="mdi mdi-plus-circle-outline me-2"></i>Adicionar colaborador
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="#" class="dropdown-item" data-bs-toggle="modal"
                                               data-bs-target="#editar_departamento"
                                               data-id="{{ $departamento->id }}"
                                               data-nome="{{ $departamento->departamento }}"
                                               data-sigla="{{ $departamento->sigla }}"
                                               data-direccao="{{ $departamento->direccao }}"
                                               data-chefe="{{ $chefeVal }}"
                                               data-coordenador="{{ $coordVal }}">
                                                <i class="mdi mdi-pencil me-2"></i>Editar departamento
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-muted small mb-3">
                                    <i class="mdi mdi-account-multiple me-1"></i><b>{{ $membros->count() }}</b> colaboradores
                                    <span class="mx-1">·</span>
                                    <i class="mdi mdi-calendar-blank me-1"></i>{{ optional($departamento->created_at)->format('d/m/Y') }}
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-12">
                                        <div class="org-label">Chefe</div>
                                        @include('supervisor.modals.partials.pessoa', [
                                            'pessoa' => $chefe,
                                            'vazio'  => 'Sem chefe',
                                            'nota'   => ($chefe && $chefe->id == $direccao->director) ? 'Director (por omissão)' : null,
                                        ])
                                    </div>
                                    <div class="col-12">
                                        <div class="org-label">Coordenador</div>
                                        @include('supervisor.modals.partials.pessoa', [
                                            'pessoa' => $coord,
                                            'vazio'  => 'Sem coordenador',
                                            'nota'   => ($coord && $coord->id == $direccao->director) ? 'Director (por omissão)' : null,
                                        ])
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <button type="button" class="btn btn-sm btn-outline-secondary w-100" data-bs-toggle="modal"
                                            data-bs-target="#membros-departamento-{{ $departamento->id }}">
                                        <i class="mdi mdi-account-multiple me-1"></i>Ver colaboradores
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light text-center mb-0">Nenhum departamento nesta direção.</div>
                    </div>
                @endforelse
            </div>
        </section>
    @empty
        <div class="alert alert-light text-center">Ainda não existem direções. Cadastre uma direção primeiro.</div>
    @endforelse

    {{-- Modais com os colaboradores de cada departamento (fora dos cartões) --}}
    @foreach ($departamentos as $departamento)
        @php $membros = $membrosPorDep[$departamento->id]; @endphp
        <div class="modal fade" id="membros-departamento-{{ $departamento->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">
                            {{ $departamento->departamento }}
                            <span class="badge bg-secondary ms-1">{{ $membros->count() }}</span>
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if ($membros->isEmpty())
                            <div class="text-center text-muted py-4">
                                <i class="mdi mdi-account-off-outline fs-1 d-block mb-2"></i>
                                Nenhum colaborador neste departamento.<br>
                                Use "Adicionar colaborador" para agregar pessoas.
                            </div>
                        @else
                            <input type="text" class="form-control mb-2" data-filtro="#lista-membros-{{ $departamento->id }}"
                                   placeholder="Pesquisar colaborador...">
                            <div class="list-group" id="lista-membros-{{ $departamento->id }}">
                                @foreach ($membros as $membro)
                                    @php
                                        $eCoord = $membro->id == $departamento->coordenador;
                                        $eChefe = $membro->id == $departamento->chefe;
                                    @endphp
                                    <div class="list-group-item d-flex align-items-center gap-2 item-busca"
                                         data-busca="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($membro->name . ' ' . $membro->funcao)) }}">
                                        <img src="{{ asset('assets/images/users/' . $membro->avatar) }}"
                                             class="rounded-circle org-avatar" alt="">
                                        <div class="flex-grow-1 org-minw0">
                                            <div class="fw-semibold text-truncate">
                                                {{ $membro->name }}
                                                @if ($eCoord) <span class="badge bg-primary ms-1">Coordenador</span> @endif
                                                @if ($eChefe) <span class="badge bg-info ms-1">Chefe</span> @endif
                                            </div>
                                            <small class="text-muted">{{ $membro->funcao }}</small>
                                        </div>
                                        <form method="POST" action="{{ route('definir_coordenador') }}" class="m-0"
                                              onsubmit="return confirm('Confirma a alteração do coordenador deste departamento?')">
                                            @csrf
                                            <input type="hidden" name="departamento" value="{{ $departamento->id }}">
                                            @if ($eCoord)
                                                <input type="hidden" name="coordenador" value="">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Remover coordenação</button>
                                            @else
                                                <input type="hidden" name="coordenador" value="{{ $membro->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Definir coordenador</button>
                                            @endif
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div> <!-- container -->

@include('supervisor.modals.partials.org_js')

<script>
(function () {
    function iniciar() {
        var busca  = document.getElementById('dep-busca');
        var selDir = document.getElementById('dep-direccao');
        var chk    = document.getElementById('dep-sem-coord');

        function filtrar() {
            var termo = orgNormalizar(busca.value.trim());
            var dir   = selDir.value;
            var so    = chk.checked;
            var activo = termo !== '' || dir !== '' || so;

            document.querySelectorAll('.dep-item').forEach(function (el) {
                var ok = (!dir || el.dataset.direccao === dir)
                      && (el.dataset.busca || '').indexOf(termo) > -1
                      && (!so || el.dataset.semcoord === '1');
                el.dataset.vis = ok ? '1' : '0';
                orgMostrar(el, ok);
            });

            document.querySelectorAll('.dir-section').forEach(function (sec) {
                var visiveis = sec.querySelectorAll('.dep-item[data-vis="1"]').length;
                var escolhida = dir !== '' && sec.dataset.direccao === dir;
                orgMostrar(sec, !activo || visiveis > 0 || escolhida);
            });
        }

        busca.addEventListener('input', filtrar);
        selDir.addEventListener('change', filtrar);
        chk.addEventListener('change', filtrar);

        // /dashboard/departamentos?direccao=ID (vindo da página de direções)
        var q = new URLSearchParams(window.location.search).get('direccao');
        if (q) { selDir.value = q; filtrar(); }

        // editar departamento: preenche o formulário
        var modalEd = document.getElementById('editar_departamento');
        modalEd.addEventListener('show.bs.modal', function (e) {
            var b = e.relatedTarget;
            if (!b) { return; }
            document.getElementById('ed-id').value      = b.dataset.id;
            document.getElementById('ed-nome').value    = b.dataset.nome;
            document.getElementById('ed-sigla').value   = b.dataset.sigla;
            document.getElementById('ed-direccao').value = b.dataset.direccao;

            ['chefe', 'coordenador'].forEach(function (campo) {
                var sel = document.getElementById('ed-' + campo);
                sel.value = b.dataset[campo] || '';
                if (sel.selectedIndex < 0) { sel.value = ''; }
            });
        });

        // agregar colaborador: pré-seleciona o departamento do cartão
        var modalAg = document.getElementById('pop_colaborador');
        modalAg.addEventListener('show.bs.modal', function (e) {
            var b = e.relatedTarget;
            var sel = document.getElementById('agregar-departamento');
            sel.value = (b && b.dataset.departamento) ? b.dataset.departamento : '';
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar);
    } else {
        iniciar();
    }
})();
</script>
@endsection
