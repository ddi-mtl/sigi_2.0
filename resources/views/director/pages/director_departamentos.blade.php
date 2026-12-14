@extends('director.layouts.director')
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
                        <li class="breadcrumb-item active">Departamentos</li>
                    </ol>
                </div>
                <h4 class="page-title">Departamentos
                    
                </h4>
            </div>
        </div>
    </div>   
    
    <!-- end page title --> 
    <div class="row">
        @foreach ($direccaos as $direccao)
        @foreach ($departamentos as $departamento)

        @if ($departamento->direccao == $direccao->id)
       
        <div class="col-4">
            <div class="board">
               
                <div class="tasks">
                   
                    
                    <div id="task-list-two" class="task-list-items">

                       
                       
                         <!-- Task Item -->
                         <div class="card mb-6">
                            <div class="card-body p-6">
                               
                                <h5 class="mt-6 mb-6">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#task-detail-modal" class="text-body">{{ $departamento->departamento }}</a>
                                </h5>

                                <p class="mb-0">
                             
                                     @include('director.modals.objectivos_departamentos_director') 
                                   
                                <span style="cursor:pointer" class="text-nowrap mb-2 d-inline-block" data-bs-toggle="modal" data-bs-target="#objectivos_departamentos_director{{$departamento->id}}">
                                        <i class="mdi  mdi-clipboard"></i>
                                        <b>
                                            @php
                                            $total=0; 
                                            foreach($objectivos as $objectivo)
                                            {
                                                if($objectivo->departamento == $departamento->id || $objectivo->departamento == 0)
                                                {
                                                    $total=$total +1;

                                                }
                                            }
                                           
                                            echo($total);
                                            @endphp
                                            
                                        </b> Objectivos
                                    </span>
                                   <br>
                                   @include('director.modals.colaboradores_departamentos_director') 
                                    <span style="cursor:pointer" class="text-nowrap mb-2 d-inline-block" data-bs-toggle="modal" data-bs-target="#colaboradores_departamentos{{$departamento->id}}">
                                        <i class="mdi mdi-account-multiple"></i>
                                        <b>{{ $meus->where('departamento','=',$departamento->id)->count() }}</b> colaboradores
                                    </span>
                                </p>
                                

                               

                                <p class="mb-0">
                                   
                                   
                                    @foreach ($colaboradores as $colaborador)
                                    @if ($colaborador->id == $departamento->coordenador)
                                    <img src="{{asset('assets/images/users/' .$departamento->avatar)}}" class="avatar-xs rounded-circle me-1" alt="{{ $colaborador->name }}"> 
                                        
                                   
                                    <span class="align-middle">{{ $colaborador->name }}</span>
                                </p>

                                @endif
                                        
                                @endforeach
                                <!-- project progress-->
                             
                                <p class="mb-2 fw-bold"><br> Progresso nas Avaliações 
                                <span class="float-end">{{number_format(100 * $resultados->where('departamento','=',$departamento->id)->count()/($meus->where('departamento','=',$departamento->id)->count()),2)}}%</span></p>
                                <div class="progress progress-sm">
                                    <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: {{(100 * $resultados->where('departamento','=',$departamento->id)->count()/($meus->where('departamento','=',$departamento->id)->count()))}}%;">
                                    </div><!-- /.progress-bar -->
                                </div><!-- /.progress -->
                                 
                                </p>
                                <!-- tasks panel -->
                                <div class="mt-2">
                                    <h5 class="m-0 pb-2">
                                        <a class="text-dark" data-bs-toggle="collapse" href="#todayTasks{{$departamento->id}}" role="button" aria-expanded="false" aria-controls="todayTasks{{$departamento->id}}">
                                            <i class='uil uil-angle-down font-18'></i>
                                            <i class="mdi mdi-account-multiple"></i>
                                        <b>{{ $meus->where('departamento','=',$departamento->id)->count() }}</b> colaboradores
                                        </a>
                                    </h5>

                                    <div class="collapse hide" id="todayTasks{{$departamento->id}}">
                                          <div class="table-responsive">
                        <table class="table table-centered table-nowrap table-hover mb-0">
                            <tbody>
                                @foreach ($meus as $meu)
                                @if ($departamento->id ==$meu->departamento)
                                    @foreach ($colaboradores as $colaborador)
                                   

                                    @if ($colaborador->id == $meu->colaborador)
                                    @include('director.modals.info_colaborador_director') 

                                    @if ($colaborador->id != Auth::user()->id)

                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-start">
                                               
                                                <div>
                                                    <h5 style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#single_info{{$colaborador->id}}" class="mt-0 mb-1">{{ $colaborador->name }}</h5>
                                                    <span style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#single_info{{$colaborador->id}}" class="font-13">{{ $colaborador->funcao }}</span>
                                                </div>
                                            </div>
                                        </td>
                                       
                                    </tr>
                                        
                                    @endif

                                    
                                        
                                    @endif
                                        
                                    @endforeach
                                    @endif
                                @endforeach
                               

                                

                              

                              
                               
                                
                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->
                                    </div> <!-- end .collapse-->
                                </div> <!-- end .mt-2-->

                            </div> <!-- end card-body -->
                        </div>
                        <!-- Task Item End -->

                        
                            
                       

                       

                       

                    </div> <!-- end company-list-2-->
                </div>


            </div> <!-- end .board-->
        </div> <!-- end col -->
        @endif

                        
                            
        @endforeach
            
        @endforeach
       
       
       
        
        
    </div>
    <!-- end row-->

    
</div> <!-- container -->
@endsection