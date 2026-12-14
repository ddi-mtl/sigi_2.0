@extends('director.layouts.director')
@section('content')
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
                <h4 class="page-title">Processos</h4>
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
                                Meus Processos ({{$processos->where('progress','=',100)->count()}})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#navbar-example-code" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                Novos Processos ({{$processos->where('progress','<',100)->count()}})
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
                                     <img class="card-img-top" src="{{ asset ('assets/images/projects/processo_p.png') }}" alt="processos">
                                    <div class="card-img-overlay text-end">
                                       
                                        <div class="badge bg-primary text-light p-1">Publicado</div>

                                       
                                    </div>

                                    <div class="card-body position-relative">
                                        <!-- project title-->
                                        <h4 class="mt-0 text-center">
                                            <a href="{{ route('anexo.preview.director', ['filename' => $processo->anexo]) }}" target="_blank" class="text-title">{{$processo->titulo}}</a>
   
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
							@endif
                                @endforeach
                            </div>
                        <!-- end row-->
                        
                        </div>
                        <div class="tab-pane show active" id="navbar-example-code">
                            <!-- Your preview content here -->
                            <div class="row">
                                @foreach($processos as $processo)
                                @include('modals.processo_peloro')
                                @if($processo->progress < 100)
                                <div class="col-md-4 col-xxl-3">
                                <!-- project card -->
                                <div class="card d-block">
                                    <!-- project-thumbnail -->
                                     <img class="card-img-top" src="{{ asset ('assets/images/projects/processo_p.png') }}" alt="processos">
                                    <div class="card-img-overlay text-end">
                                        @if($processo->progress == 0)
                                        
                                        <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#processo_ap{{$processo->id}}">Aprovar</a>

                                        @elseif($processo->progress == 25)
                                        <div class="badge bg-info text-light p-1">A Aguardando Verificação</div>

                                        @elseif($processo->progress == 50)
                                       
                                        <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#processo_peloro{{$processo->id}}">Aprovar Processo</a>


                                        @else
                                        <div class="badge bg-info text-light p-1">Aguardando Publicação</div>

                                        @endif
                                    </div>

                                    <div class="card-body position-relative">
                                        <!-- project title-->
                                        <h4 class="mt-0 text-center">
                                            <a href="{{ route('anexo.preview.director', ['filename' => $processo->anexo]) }}" target="_blank" class="text-title">{{$processo->titulo}}</a>
   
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
							@endif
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
