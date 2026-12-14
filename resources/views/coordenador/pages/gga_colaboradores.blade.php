@extends('coordenador.layouts.coordenador')
@section('content')

    

   <!-- Start Content-->
   <div class="container-fluid">
                   
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Colaboradores</li>
                    </ol>
                </div>
                <h4 class="page-title">Lista de Colaboradores do Gabinete de Apoio</h4>
            </div>
        </div>
    </div>     
    <!-- end page title --> 

    <div class="row">
        <div class="col-12">
            <div class="card widget-inline">
                <div class="card-body p-0">
                    <div class="row g-0">

                    <div class="col-sm-6 col-xl-4">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                   
                                    <h3><span>
                                       
                                        {{$trimestres->trimestre}}º
                                      
                                    </span> <i class="mdi mdi-arrow-up text-success"></i></h3>
                                    <p class="text-muted font-15 mb-0">Trimestre</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-sm-6 col-xl-4">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-checklist text-muted" style="font-size: 24px;"></i>
                                    <h3>
                                        @php 
                                        $task=0;

                                        foreach($meus as $meu)
                                        {
                                            foreach($tarefas as $tarefa)
                                            {
                                               
                                       
                                     
                                        if($tarefa->colaborador == $meu->colaborador)
                                        {
                                            $task=$task+1;

                                        }

                                            }
                                       
                                       

                                        }
                                        
                                       

                                        
                                        @endphp 
                                        <span>{{$task}}</span>
                                       
                                    </h3>
                                    <p class="text-muted font-15 mb-0">Total de Tarefas</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-user-group text-muted" style="font-size: 24px;"></i>
                                    <h3><span>{{ $meus->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Colaboradores</p>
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
     

        
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    
                    <h5 class="header-title mb-3">Todos Tecnicos </h5>

                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap table-hover mb-0">
                            <tbody>
                            <div class="row">
                               
                                @foreach ($meus as $meu)
                              
                                @foreach ($colaboradores as $colaborador)
                                   

                                    @if ($colaborador->id == $meu->colaborador)
                                    @include('coordenador.modals.info_colaborador_gga')
                                    @include('modals.info_colaborador_task')

                                    @if ($colaborador->id != Auth::user()->id)
                                    <div class="col-3">

                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-start" data-bs-toggle="modal" data-bs-target="#single_info{{$colaborador->id}}">
                                                <img style="cursor:pointer" class="me-2 rounded-circle" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" width="40" alt="Generic placeholder image">
                                               
                                                <div>
                                                    <h5 style="cursor:pointer" class="mt-0 mb-1">{{ $colaborador->name }}</h5>
                                                    <span style="cursor:pointer"  class="font-13">{{ $colaborador->funcao }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        

                                        <td>
                                            
                                                <span class="text-muted font-13">Cargo</span> <br>
                                            <p class="mb-0">{{ $meu->funcao }}</p>
                                                    
                                               
                                        </td>
                                        <td data-bs-toggle="modal" data-bs-target="#single_info_task{{$colaborador->id}}" style="cursor:pointer">
                                            
                                            <span class="text-muted font-13">Tarefa (s)</span> <br>
                                        <p class="mb-0">{{$tarefas->where('colaborador','=',$meu->colaborador)->count()}}</p>
                                                
                                           
                                    </td>
                                    </tr>
                                    </div>
                                        
                                    @endif

                                    
                                        
                                    @endif
                                        
                                    @endforeach
                                 
                                @endforeach
                               
                            </div>
                                
                               

                                

                              

                              
                               
                                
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

