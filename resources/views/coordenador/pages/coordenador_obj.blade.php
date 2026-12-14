@extends('coordenador.layouts.coordenador')
@section('content')

<!-- Start Content-->
<div class="container-fluid">

    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Desempenho</a></li>
                        <li class="breadcrumb-item active">Objectivos</li>
                    </ol>
                </div>
                <h4 class="page-title">Gestão de Objectivos</h4>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Year Selection Card -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="text-muted mb-0">
                            Selecione o ano e trimestre para visualizar os objectivos
                        </p>
                        
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="yearDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                @foreach($actuals as $actual)
                                {{$actual->ano}}
                                @endforeach
                                <i class="mdi mdi-chevron-down ms-1"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="yearDropdown">
                                @foreach($anos as $ano)
                                <form method="POST" action="{{ route('director_objectivos') }}"> 
                                    @csrf
                                    <input type="hidden" name="ano" value="{{$ano->ano}}">
                                    <button type="submit" class="dropdown-item">{{$ano->ano}}</button>
                                </form>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Quarter Tabs -->
                    <ul class="nav nav-tabs nav-bordered nav-justified mb-3">
                        @foreach($trimestres as $trimestre)
                        <li class="nav-item">
                            <a href="#quarter{{$trimestre->id}}" data-bs-toggle="tab" aria-expanded="{{$trimestre->status == 'open' ? 'true' : 'false'}}" 
                               class="nav-link {{$trimestre->status == 'open' ? 'active' : ''}}">
                                <span>{{$trimestre->trimestre}}º Trimestre</span>
                                @if($trimestre->status == 'open')
                                <span class="badge bg-success rounded-pill ms-1">Activo</span>
                                @endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Quarter Content -->
    <div class="row">
        <div class="col-12">
            <div class="tab-content">
                @foreach($trimestres as $trimestre)
                <div class="tab-pane {{$trimestre->status == 'open' ? 'show active' : ''}}" id="quarter{{$trimestre->id}}">
                    
                    <!-- Quarter Actions -->
                    <div class="d-flex mb-3 gap-2">
                        @if($trimestre->status != 'close')
                        @include('coordenador.modals.add_obj')
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_objectivo{{$trimestre->id}}">
                            <i class="mdi mdi-plus-circle-outline me-1"></i> Novo Objectivo
                        </button>
                        @endif
                        
                        @include('coordenador.modals.transferir_obj')
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#transferir_objectivo{{$trimestre->id}}">
                            <i class="mdi mdi-swap-horizontal me-1"></i> Transferir Objectivos
                        </button>
                        
                        <form method="POST" action="{{ route('pdf') }}" class="ms-auto">
                            @csrf
                            <input type="hidden" name="trimestre" value="{{$trimestre->id}}">
                            <button type="submit" class="btn btn-soft-secondary">
                                <i class="mdi mdi-file-pdf-outline me-1"></i> Exportar PDF
                            </button>
                        </form>
                    </div>

                    <!-- Objectives Card -->
                    <div class="card">
                        <div class="card-body">
                            <h4 class="header-title mb-3">
                                Objectivos Operacionais - {{$trimestre->trimestre}}º Trimestre
                            </h4>

                            @if($objectivos->where('trimestre', $trimestre->id)->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-centered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Objectivo</th>
                                            <th>Departamento</th>
                                            <th>Estado</th>
                                            <th class="text-end">Acções</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($objectivos as $objectivo)
                                        @if($objectivo->trimestre == $trimestre->id)
                                        @include('coordenador.modals.info_obj')
                                        <tr>
                                            <td>
                                                <a href="#" class="text-body fw-semibold" data-bs-toggle="modal" data-bs-target="#info_objectivo{{$objectivo->id}}">
                                                    {{ Str::limit($objectivo->objectivo, 80) }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($objectivo->departamento == 0)
                                                <span class="badge bg-soft-primary text-primary">Todos Departamentos</span>
                                                @else
                                               
                                                @if($departamentos->id == $objectivo->departamento)
                                                <span class="badge bg-soft-info text-info">{{$departamentos->departamento}}</span>
                                                @endif
                                               
                                                @endif
                                            </td>
                                            <td>
                                                @if($objectivo->estado == 'open')
                                                <span class="badge bg-soft-warning text-warning">Em progresso</span>
                                                @elseif($objectivo->estado == 'close')
                                                <span class="badge bg-soft-success text-success">Concluído</span>
                                                @else
                                                <span class="badge bg-soft-secondary text-secondary">Pendente</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($objectivo->estado != 'close')
                                                <form method="POST" action="{{ route('detail_objectivo') }}">
                                                    @csrf
                                                    <input type="hidden" name="objectivo" value="{{$objectivo->id}}">
                                                    <button type="submit" class="btn btn-sm btn-soft-primary">
                                                        <i class="mdi mdi-eye-outline"></i> Detalhes
                                                    </button>
                                                </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="alert alert-light border-1 border-light" role="alert">
                                <i class="mdi mdi-information-outline me-2"></i> Nenhum objectivo definido para este trimestre
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- container -->
@endsection