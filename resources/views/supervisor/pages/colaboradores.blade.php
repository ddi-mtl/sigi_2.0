@extends('supervisor.layouts.supervisor')
@section('content')
<!-- Start Content-->

<div class="container-fluid">
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @include('supervisor.modals.add_colaborador')                   
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Colaboradores</li>
                    </ol>
                </div>
                <h4 class="page-title">Gestão de Colaboradores</h4>
            </div>
        </div>
    </div>     
    <!-- end page title --> 

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <a class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#add_colaborador">
                                <i class="mdi mdi-plus-circle me-2"></i> Adicionar colaborador
                            </a>
                        </div>
                        <div class="col-md-6">
                            <div class="text-sm-end">
                                <button type="button" class="btn btn-outline-secondary mb-2 me-1">
                                    <i class="mdi mdi-export-variant me-1"></i> Exportar
                                </button>
                                <button type="button" class="btn btn-outline-secondary mb-2">
                                    <i class="mdi mdi-import me-1"></i> Importar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
                                <input type="text" id="pesquisa-colaboradores" class="form-control"
                                    placeholder="Pesquisar por nome, email ou departamento...">
                            </div>
                        </div>
                    </div>

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#ativos" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                <i class="mdi mdi-account-check-outline me-1"></i> Ativos
                                <span class="badge bg-success rounded-pill ms-1">{{ $colaboradores->where('estado', 'activo')->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#inativos" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                <i class="mdi mdi-account-off-outline me-1"></i> Inativos
                                <span class="badge bg-danger rounded-pill ms-1">{{ $colaboradores->where('estado','!=', 'activo')->count() }}</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Tabs Content -->
                    <div class="tab-content">
                        <!-- Active Collaborators Tab -->
                        <div class="tab-pane show active" id="ativos">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 20px; display: none">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="customCheck1">
                                                    <label class="form-check-label" for="customCheck1">&nbsp;</label>
                                                </div>
                                            </th>
                                            <th>Colaborador</th>
                                            <th>Email</th>
                                            <th>Extensão</th>
                                            <th>Departamento</th>
                                            <th>Status</th>
                                            <th style="width: 75px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($colaboradores->where('estado', 'activo') as $colaborador)
                                        <tr>
                                            <td style="display: none">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="customCheck{{ $colaborador->id }}">
                                                    <label class="form-check-label" for="customCheck{{ $colaborador->id }}">&nbsp;</label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('assets/images/users/' . $colaborador->avatar) }}" 
                                                         alt="user-image" 
                                                         class="rounded-circle me-3" 
                                                         width="40" 
                                                         height="40">
                                                    <div>
                                                        <a  
                                                           class="text-body fw-semibold">
                                                            {{ $colaborador->name }}
                                                        </a>
                                                        <small class="d-block text-muted">{{ $mapaDireccoes->get(optional($colaborador->meu)->direccao, 'Não definido') }}</small>
                                                    </div>
                                                </div>
                                                @include('supervisor.modals.info_colaborador')
                                                 @include('supervisor.modals.desactivar_colaborador')
                                            </td>
                                            <td>{{ $colaborador->email }}</td>
                                            <td>{{ $colaborador->extensao ?? '000' }}</td>
                                            <td>{{ $mapaDepartamentos->get(optional($colaborador->meu)->departamento, 'Não definido') }}</td>
                                            <td>
                                                <span class="badge bg-success rounded-pill">Ativo</span>
                                            </td>
                                            <td>
                                                <div class="btn-group dropdown">
                                                    <a href="javascript: void(0);" class="table-action-btn dropdown-toggle arrow-none btn btn-light btn-sm" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="mdi mdi-dots-horizontal"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item" href="#" data-bs-toggle="modal" 
                                                           data-bs-target="#info_colaborador{{ $colaborador->id }}"><i class="mdi mdi-pencil me-2"></i>Editar</a>
                                                        <a class="dropdown-item" href="#"><i class="mdi mdi-delete me-2"></i>Remover</a>
                                                      @php
                                                                $eChefia = $direccaos->contains('director', $colaborador->id)
                                                                    || $departamentos->contains('coordenador', $colaborador->id)
                                                                    || $departamentos->contains('chefe', $colaborador->id);
                                                            @endphp

                                                            @if ($eChefia)
                                                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                                data-bs-target="#desactivar_colaborador{{ $colaborador->id }}">
                                                                    <i class="mdi mdi-account-off me-2"></i>Desativar Colaborador
                                                                </a>
                                                            @else
                                                                <a class="dropdown-item" href="{{ route('dashboard.desactivar', $colaborador->id) }}"
                                                                onclick="return confirm('Desativar este colaborador?')">
                                                                    <i class="mdi mdi-account-off me-2"></i>Desativar
                                                                </a>
                                                            @endif
                                                        
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Inactive Collaborators Tab -->
                        <div class="tab-pane" id="inativos">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 20px; display: none">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="customCheckInactive1">
                                                    <label class="form-check-label" for="customCheckInactive1">&nbsp;</label>
                                                </div>
                                            </th>
                                            <th>Colaborador</th>
                                            <th>Email</th>
                                            <th>Extensão</th>
                                            <th>Departamento</th>
                                            <th>Status</th>
                                            <th style="width: 75px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         @foreach ($colaboradores->where('estado','!=', 'activo') as $colaborador)
                                        <tr>
                                            <td style="display: none">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="customCheckInactive{{ $colaborador->id }}">
                                                    <label class="form-check-label" for="customCheckInactive{{ $colaborador->id }}">&nbsp;</label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('assets/images/users/' . $colaborador->avatar) }}" 
                                                         alt="user-image" 
                                                         class="rounded-circle me-3" 
                                                         width="40" 
                                                         height="40">
                                                    <div>
                                                        <a data-bs-toggle="modal" 
                                                           data-bs-target="#info_colaborador{{ $colaborador->id }}" 
                                                           class="text-body fw-semibold">
                                                            {{ $colaborador->name }}
                                                        </a>
                                                        <small class="d-block text-muted">{{ $mapaDireccoes->get(optional($colaborador->meu)->direccao, 'Não definido') }}</small>
                                                    </div>
                                                </div>
                                                @include('supervisor.modals.info_colaborador')
                                            </td>
                                            <td>{{ $colaborador->email }}</td>
                                            <td>{{ $colaborador->extensao ?? '000' }}</td>
                                            <td>{{ $colaborador->departamento ?? 'Não definido' }}</td>
                                            <td>
                                                <span class="badge bg-danger rounded-pill">Inativo</span>
                                            </td>
                                            <td>
                                                <div class="btn-group dropdown">
                                                    <a href="javascript: void(0);" class="table-action-btn dropdown-toggle arrow-none btn btn-light btn-sm" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="mdi mdi-dots-horizontal"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item" href="#"><i class="mdi mdi-pencil me-2"></i>Editar</a>
                                                        <a class="dropdown-item" href="#"><i class="mdi mdi-delete me-2"></i>Remover</a>
                                                        
                                                         @foreach($meus as $meu)
                                                            @if($meu->colaborador == $colaborador->id)
                                                                @if($meu->funcao == 'tecnico')
                                                                    <a class="dropdown-item" href="{{ route('dashboard.activar', $colaborador->id) }}">
                                                                        <i class="mdi mdi-account-off me-2"></i>Activar Técnico
                                                                    </a>
                                                                @else
                                                                    <a class="dropdown-item" href="{{ route('dashboard.activar', $colaborador->id) }}">
                                                                        <i class="mdi mdi-account-off me-2"></i>Activar Colaborador
                                                                    </a>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                       
                                                       
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @if($colaboradores->where('status', 'inactive')->count() === 0)
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <i class="mdi mdi-account-off-outline display-4"></i>
                                                <h5>Nenhum colaborador inativo encontrado</h5>
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row --> 
</div> <!-- container -->

<script src="assets/js/vendor/jquery.dataTables.min.js"></script>
<script src="assets/js/vendor/dataTables.bootstrap5.js"></script>
<script src="assets/js/vendor/dataTables.responsive.min.js"></script>
<script src="assets/js/vendor/responsive.bootstrap5.min.js"></script>
<script src="assets/js/vendor/dataTables.checkboxes.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var campoPagina = document.getElementById('pesquisa-colaboradores');
    var campoTopo   = document.getElementById('top-search');

    // remove acentos e maiúsculas para a pesquisa ser mais tolerante
    function normalizar(t) {
        return (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    // guarda o texto de cada linha (sem o conteúdo dos modais e menus)
    var linhas = document.querySelectorAll('#ativos tbody tr, #inativos tbody tr');
    linhas.forEach(function (linha) {
        if (linha.querySelector('td[colspan]')) return;   // linha "nenhum inativo"
        var clone = linha.cloneNode(true);
        clone.querySelectorAll('.modal, .dropdown-menu').forEach(function (e) { e.remove(); });
        linha.dataset.busca = normalizar(clone.textContent);
    });

    function filtrar(termo) {
        termo = normalizar(termo.trim());
        linhas.forEach(function (linha) {
            if (linha.dataset.busca === undefined) return;
            linha.style.display = linha.dataset.busca.indexOf(termo) > -1 ? '' : 'none';
        });
    }

    campoPagina.addEventListener('input', function () {
        if (campoTopo) campoTopo.value = this.value;
        filtrar(this.value);
    });

    // faz a caixa do topo funcionar também nesta página
    if (campoTopo) {
        campoTopo.addEventListener('input', function () {
            campoPagina.value = this.value;
            filtrar(this.value);
        });
        var formTopo = campoTopo.closest('form');
        if (formTopo) {
            formTopo.addEventListener('submit', function (e) {
                e.preventDefault();
                filtrar(campoTopo.value);
            });
        }
    }
});
</script>

@endsection