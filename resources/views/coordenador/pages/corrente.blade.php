@extends('coordenador.layouts.coordenador')
@section('content')

<!-- Start Content-->
<div class="container-fluid">

    <!-- Page Header -->
    <div class="row">
        <div class="col-xxl-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <div class="app-search">
                        <form>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Pesquisar colaborador...">
                                <span class="mdi mdi-magnify search-icon"></span>
                                <button class="input-group-text btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    2025
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    @foreach($anos as $ano)
                                    <a class="dropdown-item" href="#">{{$ano->ano}}</a>
                                    @endforeach
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <h4 class="page-title mb-0">Gestão de Tarefas por Departamento</h4>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Team Tasks Section -->
    <div class="row mt-3">
        @foreach ($meus as $meu)
            @if ($meu->colaborador != Auth::user()->id)
                @foreach ($colaboradores as $colaborador)
                    @if ($colaborador->id == $meu->colaborador)
                    <div class="col-xxl-6">
                        <!-- Team Member Card -->
                        <div class="card task-card mt-4 border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="m-0">
                                    <a class="text-dark d-flex align-items-center" data-bs-toggle="collapse" href="#tarefa{{ $colaborador->id }}" role="button" aria-expanded="true">
                                        <i class='uil uil-angle-down font-18 me-2'></i>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs me-2">
                                                <span class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                    {{ substr($colaborador->name, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                {{ $colaborador->name }} 
                                                <span class="badge bg-light text-dark ms-2">{{ $tarefas->where('colaborador','=',$colaborador->id)->count() }} tarefas</span>
                                            </div>
                                        </div>
                                    </a>
                                </h5>
                            </div>

                            <div class="collapse show" id="tarefa{{ $colaborador->id }}">
                                <div class="card-body pt-0">
                                    @if ($objectos->where('colaborador','=',$colaborador->id)->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover table-centered mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Objectivo</th>
                                                    <th class="text-center">Tarefas</th>
                                                    <th class="text-center">Progresso</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($objectos as $objecto)
                                                    @if ($objecto->colaborador == $colaborador->id)
                                                    <tr>
                                                        <td>
                                                            @foreach($objectivos as $objectivo)
                                                                @if($objectivo->id == $objecto->objectivo && $objecto->colaborador == $colaborador->id)
                                                                    @include('coordinator.modals.info_detail')
                                                                    <a class="text-primary fw-semibold" href="#" data-bs-toggle="modal" data-bs-target="#info_detail{{ $objecto->id}}">
                                                                        {{ Str::limit($objectivo->objectivo, 40) }}
                                                                    </a>
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-soft-primary text-primary p-1">
                                                                {{$tarefas->where('colaborador','=',$colaborador->id)->where('objectivo','=',$objecto->objectivo)->count()}}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="progress progress-sm flex-grow-1" style="height: 6px;">
                                                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{$objecto->nota}}%" aria-valuenow="{{$objecto->nota}}" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                                <small class="text-muted ms-2">{{$objecto->nota}}%</small>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @else
                                        <div class="alert alert-light border-1 border-light mb-0" role="alert">
                                            <i class="uil uil-exclamation-circle me-1"></i> Nenhum objectivo definido para este colaborador
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- End Team Member Card -->
                    </div>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>
    <!-- End Team Tasks Section -->

</div>
<!-- container -->
@endsection