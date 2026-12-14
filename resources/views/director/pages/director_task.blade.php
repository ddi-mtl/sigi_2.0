@extends('director.layouts.director')
@section('content')
 <!-- Start Content-->
 <div class="container-fluid">

    <div class="row">
        <div class="col-12">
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
                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('enviar_prova_director') }}" > 

                            @csrf
                            <input type="hidden" name="colaborador" value="{{ Auth::user()->id }}">
                            <div class="input-group">

                                <button class="input-group-text btn-primary" type="submit" >
                                     <i class='dripicons-rocket'> Submeter Avaliação</i>
                                </button>
                               
                            </div>
                        </form>
                            
                        @endif
                       
                    </div>
                </div>
                <h4 class="page-title">Minhas Tarefas</h4>
            </div>
            <!-- end page title -->

             <div class="row">
                
                  @foreach($objectos as $objecto)

                   <div class="col-12">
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
                    @include('director.modals.add_tarefa')
                @endif
                
            </h5>
                <h1></h1>
            <div class="collapse show" id="task{{ $objecto->id}}">
                <div class="card mb-0">
                    <div class="card-body">
                     <table class="table table-centered mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Tarefa</th>
                                <th>Evidencias</th>
                                <th>status</th>
                                 <th>...</th>
                            </tr>
                        </thead>
                        <tbody>
                       @foreach ($tarefas as $tarefa)
                       <tr>
                               
                               
                   
                               
               
                           
    

                        @if ($tarefa->objectivo == $objecto->objectivo && $tarefa->colaborador == Auth::user()->id)
                            <!-- task -->
                            @include('director.modals.update_avatar')
                             @include('director.modals.update_task')

                             @if ($provas->count() > 0)

                                    
                                    <td><a class="text-secondary" style="font-size:1.2em" href="" >{{ $tarefa->tarefa }}</a></td>
                                        
                                    @else

                                   <td>
                                   <a class="text-primary" style="font-size:1.2em" href="" data-bs-toggle="modal" data-bs-target="#update_task{{ $tarefa->id }}">{{ $tarefa->tarefa }}</a>
                                    </td>
                                        
                                    @endif

                                    <td> 
                                    @if ( $evidencias->where('tarefa','=',$tarefa->id)->count() > 0)

                                    <span style="cursor:pointer" class="text-primary" data-bs-toggle="modal" data-bs-target="#update_avatar{{ $tarefa->id }}"> {{ $evidencias->where('tarefa','=',$tarefa->id)->count() }}</span>

                                    @else

                                    <span class="text-warning">Sem Evidencias</span>
                                        
                                    @endif
                                   
                                    
                                    </td>

                                    <td><span class="badge badge-success-lighten p-1">{{ $tarefa->execucao }} %</span></td>
                                    <td>
                                     @if ($provas->count() <= 0)
                                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('delete_tarefa_dir') }}" enctype="multipart/form-data"> 

                                                @csrf
                                                <input type="hidden" name="tarefa" value="{{$tarefa->id}}">

                                                    <button type="submit" class="btn btn-link"> <span class="text-danger"><i class="dripicons-trash text-danger"></i></span></button>

                                                    </form>
                                                     
                                            @endif
                                    </td>
                        @endif

                         </tr>

                        @endforeach

                           
                               

                            
                           
                        </tbody>
                    </table>

                       
                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end .collapse-->
        </div> <!-- end .mt-2-->

                 </div>
           

            @endforeach
             </div>

        

           
        
           
        </div> <!-- end col -->

       
    </div>
    <!-- end row-->

</div> <!-- container -->


@endsection