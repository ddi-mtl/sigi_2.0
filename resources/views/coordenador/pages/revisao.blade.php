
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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Avaliações</li>
                    </ol>
                </div>
                <h4 class="page-title">Avaliando @foreach($colaboradores as $colaborador)
                    {{ $colaborador->name }}
                    @endforeach
                    <br>
             

                <button style="display:inline-block" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#comportamento ">Concluir Avaliação</button>

                <form style="display:inline-block" method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('rever_prova_coordenador') }}"> 
                        @csrf
                        @foreach($colaboradores as $colaborador)

                        <input type="hidden" name="colaborador" value="{{$colaborador->id}}">
                        @endforeach
                        
                        <button type="submit" class="btn btn-info btn-sm">Pedir Para  Rever</button>
                </form>

             
                

                
                @include('coordenador.modals.comportamento')
                </h4>
            </div>
        </div>
    </div>   
    
    <!-- end page title --> 
    <div class="row">
        @foreach ($objectos as $objecto)
       
        <div class="col-4">
            <div class="board">
               
                <div class="tasks">
                    <h5 class="mt-0 task-header text-uppercase">
                       
                        @foreach($objectivos as $objectivo)
                        @if($objectivo->id == $objecto->objectivo)
                       
                            @php 
                                echo wordwrap($objectivo->objectivo,25,"<br>")
                            @endphp 
                        @endif
                        @endforeach
                        </h5>
                        <div class="progress" style="width: 300px">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="50" style="width: {{ $objecto->nota }}%">{{ $objecto->nota }} %</div>
                </div>
                    
                    <div id="task-list-two" class="task-list-items">

                    @foreach ($tarefas as $tarefa)

                    @if ($objecto->objectivo == $tarefa->objectivo)

                        @include('coordenador.modals.detail_task')
                        @include('coordenador.modals.update_avatar')
                       
                         <!-- Task Item -->
                         <div class="card mb-0">
                            <div class="card-body p-3">
                                <p style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#task-detail-modal{{ $tarefa->id }}" class="float-end text-muted">
                                   {{$tarefa->tarefa}}
                                   
</p>
                              
                                
                                <span class="pe-2 text-nowrap">
                            <i class="mdi mdi-format-list-bulleted-type"></i>
                            <b>{{ $tarefa->peso }} %</b> Peso
                        </span>
                        <span class="pe-2 text-nowrap">
                            <i class="mdi mdi-format-list-bulleted-type"></i>
                            <b style="cursor:pointer">
                                @if($evidencias->where('tarefa','=',$tarefa->id)->count() > 0)
                                <span class="text-primary" data-bs-toggle="modal" data-bs-target="#update_avatar{{$tarefa->id}}">
                                {{$evidencias->where('tarefa','=',$tarefa->id)->count() }} Evidencias
                                </span>
                                @else
                                <span class="text-warning">Sem Evidencias</span>
                                @endif
                                
                            </b> 
                        </span>
                               

                          <!-- project progress-->
                     <p class="mb-2 fw-bold">Execução <span class="float-end">{{ $tarefa->execucao }} %</span></p> 
                     
                     <div class="progress progress-sm">
                         <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: {{ $tarefa->execucao }}%;">
                         </div><!-- /.progress-bar -->
                     </div><!-- /.progress -->     
                               
                              
                            </div> <!-- end card-body -->
                        </div>
                        <!-- Task Item End -->
                            
                        @endif

                        
                            
                        @endforeach

                       

                       

                    </div> <!-- end company-list-2-->
                </div>


            </div> <!-- end .board-->
        </div> <!-- end col -->
            
        @endforeach
       
       
       
        
        
    </div>
    <!-- end row-->

    
</div> <!-- container -->
@endsection
