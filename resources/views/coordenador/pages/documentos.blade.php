@extends('coordenador.layouts.coordenador')
@section('content')
@include('modals.processo')
<!-- Start Content-->
<div class="container-fluid">
    <!-- Start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Processos</li>
                    </ol>
                </div>
                <h4 class="page-title">Documentos</h4>
            </div>
        </div>
    </div>
    <!-- End page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <div class="col-sm-4">
                                <a href="apps-projects-add.html" class="btn btn-primary btn-rounded mb-3" data-bs-toggle="modal" data-bs-target="#processo"><i class="mdi mdi-plus"></i> Novo processo</a>
                            </div>
                    
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#navbar-example-preview" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                Notas Internas ()
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#navbar-example-code" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                Despachos ()
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#navbar-example-processo" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                               Processos ({{$processos->count()}})
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane" id="navbar-example-preview">
                            <!-- Your preview content here -->
                            <div class="row">
                                @foreach($processos as $processo)
                                @if($processo->progress == 100)
                               
                               
                            <div class="col-md-4 col-xxl-3">
                                <!-- project card -->
                                <div class="card d-block">
                                    <!-- project-thumbnail -->
                                    <img class="card-img-top" src="assets/images/projects/project-1.jpg" alt="project image cap">
                                    <div class="card-img-overlay">
                                        <div class="badge bg-info text-light p-1">Em Aprovação</div>
										<div class="badge bg-primary text-light p-1">Publicar</div>
										<div class="badge bg-success text-light p-1">Publicado</div>
                                    </div>

                                    <div class="card-body position-relative">
                                        <!-- project title-->
                                        <h4 class="mt-0">
                                            <a href="apps-projects-details.html" class="text-title">Mapa de Processos</a>

                                        </h4>

                                        <!-- project detail-->
                                        <p class="mb-3">
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-format-list-bulleted-type"></i>
                                                <b>3</b> Elaborado Por
                                            </span>
                                           
                                        </p>
                                        <div class="mb-3" id="tooltip-container4">

                                            <a href="javascript:void(0);" data-bs-container="#tooltip-container4" data-bs-toggle="tooltip" data-bs-placement="top" title="Mat Helme" class="d-inline-block">
                                                <img src="assets/images/users/avatar-3.jpg" class="rounded-circle avatar-xs" alt="friend">
                                            </a>
    
                                            <a href="javascript:void(0);" data-bs-container="#tooltip-container4" data-bs-toggle="tooltip" data-bs-placement="top" title="Michael Zenaty" class="d-inline-block">
                                                <img src="assets/images/users/avatar-5.jpg" class="rounded-circle avatar-xs" alt="friend">
                                            </a>
    
                                            <a href="javascript:void(0);" data-bs-container="#tooltip-container4" data-bs-toggle="tooltip" data-bs-placement="top" title="James Anderson" class="d-inline-block">
                                                <img src="assets/images/users/avatar-9.jpg" class="rounded-circle avatar-xs" alt="friend">
                                            </a>

                                        </div>

                                        <!-- project progress-->
                                        <p class="mb-2 fw-bold">Progress <span class="float-end">45%</span></p>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: 45%;">
                                            </div><!-- /.progress-bar -->
                                        </div><!-- /.progress -->
                                    </div> <!-- end card-body-->
                                </div> <!-- end card-->
                            </div> <!-- end col -->
                            @endif
                            @endforeach	 
                        </div>
                        
                        <!-- end row-->
                        
                        </div>
                        <div class="tab-pane show active" id="navbar-example-processo">
                            <!-- Your preview content here -->
                            <div class="row">
                            <div class="col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-6">
                                                <h5 class="text-muted fw-normal mt-0 text-truncate" title="New Leads">Todos</h5>
                                                <h3 class="my-2 py-1">{{$processos->count()}}</h3>
                                                <p class="mb-0 text-muted">
                                                <span class="text-primary me-2"></i>
                                                   --- </span>
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-end">
                                                    <div id="new-leads-chart" data-colors="#0acf97"></div>
                                                </div>
                                            </div>
                                        </div> <!-- end row-->
                                    </div> <!-- end card-body -->
                                </div> <!-- end card -->
                            </div> <!-- end col -->
                            <div class="col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-6">
                                                <h5 class="text-muted fw-normal mt-0 text-truncate" title="Campaign Sent">Publicados</h5>
                                                <h3 class="my-2 py-1">{{$processos->where('progress',100)->count()}}</h3>
                                                <p class="mb-0 text-muted">
                                                    <span class="text-success me-2"></i>
                                                    @php
                                                        $total = $processos->count();

                                                        if ($total == 0) {
                                                            $total = 1; // Set a default value to avoid division by zero
                                                        }
                                                    @endphp

                                                        {{ ($total != 0) ? (100 * $processos->where('progress', 100)->count()) / $total : 0 }}%

                                                </span>
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-end">
                                                    <div id="campaign-sent-chart" data-colors="#727cf5"></div>
                                                </div>
                                            </div>
                                        </div> <!-- end row-->
                                    </div> <!-- end card-body -->
                                </div> <!-- end card -->
                            </div> <!-- end col -->
        
                            <div class="col-lg-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-6">
                                                <h5 class="text-muted fw-normal mt-0 text-truncate" title="New Leads">Não Publicados</h5>
                                                <h3 class="my-2 py-1">{{$processos->where('progress','<',100)->count()}}</h3>
                                                <p class="mb-0 text-muted">
                                                <span class="text-danger me-2"></i>
                                                    @php
                                                        $total = $processos->count();

                                                        if ($total == 0) {
                                                            $total = 1; // Set a default value to avoid division by zero
                                                        }
                                                    @endphp

                                                        {{ ($total != 0) ? (100 * $processos->where('progress','<', 100)->count()) / $total : 0 }}%

                                                </span>
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-end">
                                                    <div id="new-leads-chart" data-colors="#0acf97"></div>
                                                </div>
                                            </div>
                                        </div> <!-- end row-->
                                    </div> <!-- end card-body -->
                                </div> <!-- end card -->
                            </div> <!-- end col -->

                           

                           
                        </div>
                        <!-- end row -->
                            <div class="row">
                                @foreach($processos as $processo)
                        
                                @include('modals.processo_publicar')  
                             
                                <div class="col-md-4 col-xxl-3">
                                <!-- project card -->
                                <div class="card d-block">
                                    <!-- project-thumbnail -->
                                     <img class="card-img-top" src="{{ asset ('assets/images/projects/processo_p.png') }}" alt="processos">
                                    <div class="card-img-overlay text-end">
                                    @if($processo->progress < 100)
                                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#processo_publicar{{$processo->id}}">Publicar</a>
                                    @else
                                    
                                    <a href="#" class="btn btn-success btn-sm" >publicado</a>

                                    @endif
									
                                    </div>

                                    <div class="card-body position-relative">
                                        <!-- project title-->
                                        <h4 class="mt-0 text-center">
                                            <a href="{{ route('anexo.preview.coordenador', ['filename' => $processo->anexo]) }}" target="_blank" class="text-title">{{$processo->titulo}}</a>
   
                                        </h4>

                                        <!-- project detail-->
                                        <p class="mb-3">
                                           
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-account-details"></i>
                                                <b>Elaborado Por:</b>
                                                @if($processo->elaboracao == 'null')
                                                <span class="text-warning">Sem Visto</span>
                                                @else
                                                @foreach($colaboradores as $colaborador)
                                                @if($colaborador->id == $processo->elaboracao)
                                                <span class="text-primary">{{$colaborador->name}}</span>
                                                @endif
                                                @endforeach
                                                @endif
                                            </span>
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-eye-circle"></i>
                                                <b>Verificado por:</b>
                                                @if($processo->verificacao == 'null')
                                                <span class="text-warning">Sem Verificação</span>
                                                @else
                                                @foreach($colaboradores as $colaborador)
                                                @if($colaborador->id == $processo->verificacao)
                                                <span class="text-primary">{{$colaborador->name}}</span>
                                                @endif
                                                @endforeach
                                                @endif
                                                
                                               
                                            </span>
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-check-circle"></i>
                                                <b>Aprovado por:</b>
                                                @if($processo->aprovacao == 'CEO' || $processo->aprovacao == 'CTO')
                                                 <span class="text-warning">Sem Aprovação</span>
                                                @else
                                                @foreach($colaboradores as $colaborador)
                                                @if($colaborador->id == $processo->aprovacao)
                                                <span class="text-primary">{{$colaborador->name}}</span>
                                                @endif
                                                @endforeach
                                                @endif
                                            </span>
                                           
                                        </p>
                                       
                                        <!-- project progress-->
                                        <p class="mb-2 fw-bold">Progresso de Aprovação <span class="float-end">{{$processo->progress}}%</span></p>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: {{$processo->progress}}%;">
                                            </div><!-- /.progress-bar -->
                                        </div><!-- /.progress -->
                                    </div> <!-- end card-body-->
                                </div> <!-- end card-->
                            </div> <!-- end col -->
						
                                @endforeach
                            </div>
                        <!-- end row-->
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection	
