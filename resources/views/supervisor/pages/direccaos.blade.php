@extends('supervisor.layouts.supervisor')

@section('content')
@php
    $porId = $colaboradores->keyBy('id');
    $totalSemDirector = $direccaos->filter(function ($d) use ($porId) { return !$porId->has($d->director); })->count();
@endphp

@include('supervisor.modals.partials.org_css')

<div class="container-fluid">
    @include('supervisor.modals.add_direccao')
    @include('supervisor.modals.edit_direccao')

    <!-- título -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Direções</li>
                    </ol>
                </div>
                <h4 class="page-title">Direções</h4>
            </div>
        </div>
    </div>

    @include('supervisor.modals.partials.org_alertas')

    <!-- barra de ferramentas -->
    <div class="card">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-lg-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
                        <input type="text" id="dir-busca" class="form-control" placeholder="Pesquisar direção, sigla ou director...">
                    </div>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_direccao">
                        <i class="mdi mdi-plus-circle me-1"></i>Cadastrar direção
                    </button>
                    <a href="{{ route('departamentos') }}" class="btn btn-light">
                        <i class="mdi mdi-domain me-1"></i>Ver departamentos
                    </a>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 mt-3 text-muted small">
                <span><i class="mdi mdi-sitemap me-1"></i><b>{{ $direccaos->count() }}</b> direções</span>
                <span><i class="mdi mdi-domain me-1"></i><b>{{ $departamentos->count() }}</b> departamentos</span>
                @if ($totalSemDirector > 0)
                    <span class="text-danger"><i class="mdi mdi-alert-outline me-1"></i><b>{{ $totalSemDirector }}</b> sem director activo</span>
                @endif
            </div>
        </div>
    </div>

    <!-- cartões das direções -->
    <div class="row" id="lista-direccoes">
        @forelse ($direccaos as $direccao)
            @php
                $deps      = $departamentos->where('direccao', $direccao->id);
                $director  = $porId->get($direccao->director);
                $nColabs   = $meus->where('direccao', $direccao->id)->count();
                $nObj      = $objectivos->where('direccao', $direccao->id)->count();
                $temImagem = $direccao->avatar && $direccao->avatar !== 'default-avatar.png';
                $busca     = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(
                                $direccao->direccao . ' ' . $direccao->sigla . ' ' . optional($director)->name));
            @endphp
            <div class="col-xl-4 col-md-6 mb-3 item-busca" data-busca="{{ $busca }}">
                <div class="card org-card">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            @if ($temImagem)
                                <img src="{{ asset('assets/images/users/' . $direccao->avatar) }}"
                                     class="rounded-circle org-avatar-lg" alt="">
                            @else
                                <span class="avatar-title rounded-circle bg-primary text-white org-avatar-lg d-flex align-items-center justify-content-center fw-bold">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($direccao->sigla, 0, 2)) }}
                                </span>
                            @endif
                            <div class="flex-grow-1 org-minw0">
                                <h5 class="mt-0 mb-1 text-uppercase">{{ $direccao->direccao }}</h5>
                                <span class="badge bg-light text-dark border">{{ $direccao->sigla }}</span>
                            </div>
                            <div class="dropdown">
                                <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical font-18"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editar_direccao"
                                       data-id="{{ $direccao->id }}"
                                       data-nome="{{ $direccao->direccao }}"
                                       data-sigla="{{ $direccao->sigla }}"
                                       data-enq="{{ $direccao->enquadramento }}"
                                       data-director="{{ $direccao->director }}"
                                       data-direccao-id="{{ $direccao->id }}">
                                        <i class="mdi mdi-pencil me-2"></i>Editar direção
                                    </a>
                                    <a href="{{ route('departamentos') }}?direccao={{ $direccao->id }}" class="dropdown-item">
                                        <i class="mdi mdi-domain me-2"></i>Ver departamentos
                                    </a>
                                </div>
                            </div>
                        </div>

                        <p class="text-muted small org-clamp mb-3" title="{{ $direccao->enquadramento }}">
                            {{ $direccao->enquadramento }}
                        </p>

                        <div class="mb-3">
                            <div class="org-label">Director</div>
                            @include('supervisor.modals.partials.pessoa', [
                                'pessoa' => $director,
                                'vazio'  => 'Sem director',
                                'nota'   => optional($director)->funcao,
                            ])
                        </div>

                        <div class="row g-0 border rounded py-2 mb-3">
                            <div class="col-4 org-stat"><b>{{ $deps->count() }}</b><small>Departamentos</small></div>
                            <div class="col-4 org-stat border-start border-end"><b>{{ $nColabs }}</b><small>Colaboradores</small></div>
                            <div class="col-4 org-stat"><b>{{ $nObj }}</b><small>Objectivos</small></div>
                        </div>

                        <div class="mb-3">
                            <div class="org-label">Departamentos</div>
                            @forelse ($deps->take(8) as $d)
                                <span class="badge bg-light text-dark border me-1 mb-1" title="{{ $d->departamento }}">{{ $d->sigla }}</span>
                            @empty
                                <small class="text-muted fst-italic">Nenhum departamento</small>
                            @endforelse
                            @if ($deps->count() > 8)
                                <span class="badge bg-secondary mb-1">+{{ $deps->count() - 8 }}</span>
                            @endif
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <a href="#" class="btn btn-sm btn-outline-primary flex-fill" data-bs-toggle="modal" data-bs-target="#editar_direccao"
                               data-id="{{ $direccao->id }}"
                               data-nome="{{ $direccao->direccao }}"
                               data-sigla="{{ $direccao->sigla }}"
                               data-enq="{{ $direccao->enquadramento }}"
                               data-director="{{ $direccao->director }}"
                               data-direccao-id="{{ $direccao->id }}">
                                <i class="mdi mdi-pencil me-1"></i>Editar
                            </a>
                            <a href="{{ route('departamentos') }}?direccao={{ $direccao->id }}" class="btn btn-sm btn-outline-secondary flex-fill">
                                <i class="mdi mdi-domain me-1"></i>Departamentos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light text-center">Ainda não existem direções. Cadastre a primeira.</div>
            </div>
        @endforelse
    </div>
</div> <!-- container -->

@include('supervisor.modals.partials.org_js')

<script>
(function () {
    function iniciar() {
        // pesquisa de direções
        var busca = document.getElementById('dir-busca');
        busca.addEventListener('input', function () {
            var termo = orgNormalizar(this.value.trim());
            document.querySelectorAll('#lista-direccoes .item-busca').forEach(function (el) {
                orgMostrar(el, (el.dataset.busca || '').indexOf(termo) > -1);
            });
        });

        // cadastrar: quem já é director de outra direção fica desativado
        document.querySelectorAll('#adr-director option[data-direccao]').forEach(function (o) {
            if (o.dataset.direccao) { o.disabled = true; }
        });

        // editar: preenche o formulário e só desativa os directores de OUTRAS direções
        var modalEd = document.getElementById('editar_direccao');
        modalEd.addEventListener('show.bs.modal', function (e) {
            var b = e.relatedTarget;
            if (!b) { return; }
            document.getElementById('edr-id').value    = b.dataset.id;
            document.getElementById('edr-nome').value  = b.dataset.nome;
            document.getElementById('edr-sigla').value = b.dataset.sigla;
            document.getElementById('edr-enq').value   = b.dataset.enq;

            var sel = document.getElementById('edr-director');
            sel.querySelectorAll('option[data-direccao]').forEach(function (o) {
                o.disabled = o.dataset.direccao !== '' && o.dataset.direccao !== b.dataset.direccaoId;
            });
            sel.value = b.dataset.director;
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
