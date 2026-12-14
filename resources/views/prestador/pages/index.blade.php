@extends('prestador.layouts.prestador')
@section('content')

  <!-- Start Content-->
  <div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">prestador de Serviço</li>
                    </ol>
                </div>
                <h4 class="page-title">Meu Painel de Gestão</h4>
            </div>
        </div>
    </div>     
    <!-- end page title --> 

    

    <div class="row">
        <div class="col-12">
            <div class="card widget-inline">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-sm-4 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-checklist text-muted" style="font-size: 24px;"></i>
                                    <h3><span>
                                     {{ $objectivos->count() }}
                                    </span></h3>
                                    <p class="text-muted font-15 mb-0">Objectivos</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="uil-clipboard-notes text-muted" style="font-size: 24px;"></i>
                                    <h3><span>{{ $tarefas->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Tarefas</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-graph-line text-muted" style="font-size: 24px;"></i>
                                    <h3><span>0%</span> <i class="mdi mdi-arrow-up text-success"></i></h3>
                                    <p class="text-muted font-15 mb-0">Productividade</p>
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
                    <h4 class="header-title mb-4">Estado das minhas Tarefas</h4>

                    <div class="my-4 chartjs-chart" style="height: 202px;">
                        <canvas id="project-status-chart" data-colors="#0acf97,#727cf5,#fa5c7c"></canvas>
                    </div>

                    <div class="row text-center mt-2 py-2">
                        <div class="col-4">
                            <i class="mdi mdi-trending-up text-success mt-3 h3"></i>
                            <h3 class="fw-normal">
                                <span>64%</span>
                            </h3>
                            <p class="text-muted mb-0">Completadas</p>
                        </div>
                        <div class="col-4">
                            <i class="mdi mdi-trending-down text-primary mt-3 h3"></i>
                            <h3 class="fw-normal">
                                <span>26%</span>
                            </h3>
                            <p class="text-muted mb-0"> Em execução</p>
                        </div>
                        <div class="col-4">
                            <i class="mdi mdi-trending-down text-danger mt-3 h3"></i>
                            <h3 class="fw-normal">
                                <span>10%</span>
                            </h3>
                            <p class="text-muted mb-0"> Canceladas</p>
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
                    <h4 class="header-title mb-3">Objectivos do Meu Departamento</h4>

                    <p><b>10</b> Já foram  completados</p>

                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap table-hover mb-0">
                            <tbody>
                                

                                @foreach ($meus as $meu)
                                @foreach ($objectivos as $objectivo)

                                @if ($meu->departamento == $objectivo->departamento || $objectivo->departamento == 0)

                                <tr>
                                    <td>
                                        <h5 class="font-14 my-1"><a href="javascript:void(0);" class="text-body">{{ $objectivo->objectivo }}</a></h5>
                                       
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">Status</span> <br>
                                        @if ($objectivo->estado == 'em progresso')
                                        <span class="badge badge-warning-lighten">{{ $objectivo->estado }}</span>
                                        @else

                                        @if ($objectivo->estado == 'cancelado')
                                        <span class="badge badge-danger-lighten">{{ $objectivo->estado }}</span> 
                                        @else
                                        <span class="badge badge-success-lighten">{{ $objectivo->estado }}</span> 
                                        @endif
                                            
                                        @endif
                                        
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">Data de criação</span>
                                        <h5 class="font-14 mt-1 fw-normal">
                                            
                                          {{ $objectivo->created_at }}
                                        </h5>
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">Trimestre de referência</span>
                                        <h5 class="font-14 mt-1 fw-normal">{{ $objectivo->trimestre }}º trimestre</h5>
                                    </td>
                                   
                                </tr>
                                    
                                @endif

                                @endforeach
                                    
                                @endforeach

                                
                                    
                                
                               
                               
                                
                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>
    <!-- end row-->
  
   
</div> <!-- container -->

@endsection

