@extends('prestador.layouts.prestador')
@section('content')
 <!-- Start Content-->
 <div class="container-fluid">

    <div class="row">
        <div class="col-xxl-8">
            <!-- start page title -->
            <div class="page-title-box">
                <div class="page-title-right">
                    <div class="app-search">
                        @if ($provas->count() > 0)

                        <button class="input-group-text btn-success">
                            <i class='dripicons-thumbs-up'> Avaliação Submetida</i>
                       </button>
                       <small class="text-secondary">Aguarde o resultado final...</small>
                        @else


                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('enviar_prova_prestador') }}" > 

                            @csrf
                            <input type="hidden" name="colaborador" value="{{ Auth::user()->id }}">
                            <div class="input-group">
                                
                                <button class="input-group-text btn-primary" type="submit" >
                                     <i class='dripicons-rocket'> Submeter</i>
                                </button>
                               
                            </div>
                        </form>
                            
                        @endif
                       
                    </div>
                </div>
                <h4 class="page-title">Minhas Tarefas</h4>
            </div>
            <!-- end page title -->

        

            @foreach($objectos as $objecto)
           <!-- tasks panel -->
           <div class="mt-2">
            <h5 class="m-0 pb-2">
                <a class="text-dark" data-bs-toggle="collapse" href="#task{{ $objecto->id}}" role="button" aria-expanded="false" aria-controls="todayTasks">
                    <i class='uil uil-angle-down font-18'></i>

                    @foreach ($objectivos as $objectivo)

                    @if ($objectivo->id == $objecto->objectivo)
                    {{ $objectivo->objectivo }} 
                    @endif
                        
                    @endforeach

                    

                    <span class="text-muted">({{ $tarefas->where('objectivo','=',$objecto->objectivo)->where('colaborador','=',Auth::user()->id)->count() }})</span>
                </a>
                @if($provas->count() > 0)
                <div class="progress" style="width: 300px">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="50" style="width: {{ $objecto->nota }}%">{{ $objecto->nota }} %</div>
                </div>
                @else
                <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#add_tarefa{{ $objecto->objectivo }}">Nova tarefa</a>
                    @include('prestador.modals.add_tarefa')
                @endif
                
                    
                    @if ( ($tarefas->where('colaborador','=',Auth::user()->id)->where('objectivo','=',$objecto->objectivo)->sum('peso') != 100))
                    @if (($tarefas->where('colaborador','=',Auth::user()->id)->where('objectivo','=',$objecto->objectivo)->sum('peso') == $tarefas->where('colaborador','=',Auth::user()->id)->where('objectivo','=',$objecto->objectivo)->count() ))

                    @else

       
                    <a class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#ajustar_tarefa{{ $objecto->objectivo }}"><i class="dripicons-bell noti-icon"></i>
                        <span class="noti-icon-badge"></span></a>
                        @include('prestador.modals.ajustar_tarefa')
                  
                        
                    @endif
                    
                    @endif 
            </h5>
                <h1></h1>
            <div class="collapse show" id="task{{ $objecto->id}}">
                <div class="card mb-0">
                    <div class="card-body">
                        @foreach ($tarefas as $tarefa)

                        @if ($tarefa->objectivo == $objecto->objectivo && $tarefa->colaborador == Auth::user()->id)
                            <!-- task -->
                            @include('prestador.modals.update_tarefa') 
                        <div class="row justify-content-sm-between">
                            <div class="col-sm-6 mb-2 mb-sm-0">
                               
                                    @if ($provas->count() > 0)

                                    <a class="text-secondary" style="font-size:1.2em" href="" >{{ $tarefa->tarefa }}</a>
                                        
                                    @else

                                    <a class="text-secondary" style="font-size:1.2em" href="" data-bs-toggle="modal" data-bs-target="#update_tarefa{{ $tarefa->id }}">{{ $tarefa->tarefa }}</a>
                                        
                                    @endif
                                   
                                        
                                        
                                 
                              
                            </div> <!-- end col -->
                            <div class="col-sm-6">
                                <div class="d-flex justify-content-between">
                                   
                                    <div>
                                        <ul class="list-inline font-13 text-end">
                                            
                                            
                                            <li class="list-inline-item ms-1">evidencia:
                                                {{ $evidencias->where('tarefa','=',$tarefa->id)->count() }}
                                            </li>
                                            <li class="list-inline-item ms-2">status:
                                                <span class="badge badge-success-lighten p-1">{{ $tarefa->execucao }} %</span>
                                            </li>
                                            <li class="list-inline-item ms-2 text-danger">
                                            @if ($provas->count() <= 0)
                                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('delete_tarefa_prestador') }}" enctype="multipart/form-data"> 

@csrf
<input type="hidden" name="tarefa" value="{{$tarefa->id}}">

    <button type="submit" class="btn btn-link"> <span class="text-danger"><i class="dripicons-trash text-danger"></i></span></button>

    </form>
                                            @endif
                                           
                                            </li>
                                        </ul>
                                    </div>
                                </div> <!-- end .d-flex-->
                            </div> <!-- end col -->
                        </div>
                        <!-- end task -->
                        @endif
                            
                        @endforeach
                        

                        

                       
                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end .collapse-->
        </div> <!-- end .mt-2-->

            @endforeach
        
           
        </div> <!-- end col -->

        <!-- task details -->
        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">
                    
                    
                    <div class="form-check float-start">
                        <input type="checkbox" class="form-check-input" id="completedCheck">
                        <label class="form-check-label" for="completedCheck">
                            Tarefas marcadas como concluida
                        </label>
                    </div> <!-- end form-check-->

                    <hr class="mt-4 mb-2">

                    <div class="row">
                        <div class="col">

                            <h4>Lista de Tarefas concluidas</h4>

                            <div class="row">
                                <div class="col-6">
                                    <!-- assignee -->
                                    <p class="mt-2 mb-1 text-muted">AValiado por</p>
                                    <div class="d-flex">
                                        
                                        <div>
                                            <h5 class="mt-1 font-14">
                                                <i>DDI</i>
                                            </h5>
                                        </div>
                                    </div>
                                    <!-- end assignee -->
                                </div> <!-- end col -->

                                <div class="col-6">
                                    <!-- start due date -->
                                    <p class="mt-2 mb-1 text-muted">Data</p>
                                    <div class="d-flex">
                                        <i class='uil uil-schedule font-18 text-success me-1'></i>
                                        <div>
                                            <h5 class="mt-1 font-14">
                                                Hoje
                                            </h5>
                                        </div>
                                    </div>
                                    <!-- end due date -->
                                </div> <!-- end col -->
                            </div> <!-- end row -->

                          

                            <!-- end comments -->
                        </div> <!-- end col -->
                    </div> <!-- end row-->
                </div> <!-- end card-body -->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row-->

</div> <!-- container -->


@endsection