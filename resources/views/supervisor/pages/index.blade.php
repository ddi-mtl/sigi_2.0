@extends('supervisor.layouts.supervisor')
@section('content')
<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
                <h4 class="page-title">Painel do administrador do sistema</h4>
            </div>
        </div>
    </div>     
    <!-- end page title --> 
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-sm-4">
                            <a class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#add_trimestre"><i class="mdi mdi-plus-circle me-2"></i>Criar trimestre</a>
                            @include('supervisor.modals.add_trimestre')
                            
                           
                        </div>
                        <div class="col-sm-8">
                            <div class="text-sm-end">
                                <a class="btn btn-success mb-2 me-1" href="{{route('super.remanescente')}}">férias <i class="mdi mdi-cog-outline"></i></a>
                                <a class="btn btn-primary mb-2 me-1" href="{{route('super.reset')}}">Super Reset</a>
                                <a class="btn btn-light mb-2 me-1" href="{{route('super.objectivos')}}">Objectivos</a>
            
                            </div>
                        </div><!-- end col-->
                    </div>

                    

                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card widget-inline">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0">
                                <div class="card-body text-center">
                                    <i class="dripicons-briefcase text-muted" style="font-size: 24px;"></i>
                                    <h3><span>{{ $direccaos->count() }}/{{ $departamentos->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Direções/Departamentos</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-checklist text-muted" style="font-size: 24px;"></i>
                                    <h3><span>{{ $estrategias->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Objectivos estratégicos</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-user-group text-muted" style="font-size: 24px;"></i>
                                    <h3><span>{{ $colaboradores->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">colaboradores</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-graph-line text-muted" style="font-size: 24px;"></i>
                                    <h3><span>93%</span> <i class="mdi mdi-arrow-up text-success"></i></h3>
                                    <p class="text-muted font-15 mb-0">Produtividade</p>
                                </div>
                            </div>
                        </div>
                        

                    </div> <!-- end row -->
                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col-->
    </div>
    <!-- end row-->


    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-dots-vertical"></i>
                        </a>
                       
                    </div>
                    <h4 class="header-title mb-4">Status das estratégicas</h4>

                    <div class="my-4 chartjs-chart" style="height: 202px;">
                        <canvas id="project-status-chart" data-colors="#0acf97,#727cf5,#fa5c7c"></canvas>
                    </div>

                    <div class="row text-center mt-2 py-2">
                        <div class="col-4">
                            <i class="mdi mdi-trending-up text-success mt-3 h3"></i>
                            <h3 class="fw-normal">
                                <span>{{ $estrategias->where('status','=','concluidas')->count() }}%</span>
                            </h3>
                            <p class="text-muted mb-0">Completas</p>
                        </div>
                        <div class="col-4">
                            <i class="mdi mdi-trending-down text-primary mt-3 h3"></i>
                            <h3 class="fw-normal">
                                <span>{{ $estrategias->where('status','=','em progresso')->count() }}%</span>
                            </h3>
                            <p class="text-muted mb-0"> Em Execução</p>
                        </div>
                        <div class="col-4">
                            <i class="mdi mdi-trending-down text-danger mt-3 h3"></i>
                            <h3 class="fw-normal">
                                <span>{{ $estrategias->where('status','=','falhadas')->count() }}%</span>
                            </h3>
                            <p class="text-muted mb-0"> Falhadas</p>
                        </div>
                    </div>
                    <!-- end row-->

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->

        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-dots-vertical"></i>
                        </a>
                    </div>
                    <h4 class="header-title mb-3">Objectivos estratégicos</h4>
                    @foreach ($trimestres as $trimestre)

                    @if ($trimestre->status == 'aberto')
                        
                    

                    <p style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#trimestre{{ $trimestre->id}}"> Objectivos estratégicos do <b>{{ $trimestre->trimestre }}º</b> Trimestre</p>
                    @include('supervisor.modals.trimestre')
                   
                                                    

                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap table-hover mb-0">
                            <tbody>
                                @foreach ($estrategias as $estrategia)

                                @if ($estrategia->trimestre == $trimestre->id)

                                <tr>
                                    <td>
                                        <h5 class="font-14 my-1"><a data-bs-toggle="modal" data-bs-target="#estrategia_update{{ $estrategia->id}}" href="javascript:void(0);" class="text-body">{{ $estrategia->estrategia }}</a>
                                            @include('supervisor.modals.estrategia_update')
                                        </h5>
                                        <span class="text-muted font-13">criando em :{{ $estrategia->created_at }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">Status</span> <br>
                                        @if ($estrategia->status == 'concluida')
                                        <span class="badge badge-success-lighten">{{ $estrategia->status }}</span>
                                            @else
                                            @if ($estrategia->status == 'em progresso')
                                            <span class="badge badge-warning-lighten">Em Progresso</span>
                                                @else
                                                <span class="badge badge-danger-lighten">In-progress</span>
                                            @endif
                                        @endif
                                        
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">Adicionado por</span>
                                        <h5 class="font-14 mt-1 fw-normal">
                                            @foreach ($colaboradores as $colaborador)

                                            @if ($colaborador->id == $estrategia->supervisor)

                                            {{ $colaborador->name }}
                                                
                                            @endif
                                                
                                            @endforeach
                                        </h5>
                                    </td>
                                   
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->
                    @endif
                        
                    @endforeach
                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>
    <!-- end row-->
   

</div>

@endsection