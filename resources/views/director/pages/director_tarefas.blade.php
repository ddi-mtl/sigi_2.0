@extends('director.layouts.director')
@section('content')
 <!-- Start Content-->
 <div class="container-fluid">

    <div class="row">
        <div class="col-xxl-12">
            <!-- start page title -->
            <div class="page-title-box">
                <div class="page-title-right">
                    <div class="app-search">
                        <form>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search...">
                                <span class="mdi mdi-magnify search-icon"></span>
                                <button class="input-group-text btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class='uil uil-sort-amount-down'></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#">Concluidas</a>
                                    <a class="dropdown-item" href="#">Canceladas</a>
                                    <a class="dropdown-item" href="#">Em Progresso</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <h4 class="page-title">Tarefas dos Colaboradores da Direção</h4>
            </div>
            <!-- end page title -->

        

         @foreach ($meus as $meu)

         @if ($meu->colaborador != Auth::user()->id)

         @foreach ($colaboradores as $colaborador)

         @if ($colaborador->id == $meu->colaborador)

         <!-- upcoming tasks -->
         <div class="mt-4">

            <h5 class="m-0 pb-2">
                <a class="text-dark" data-bs-toggle="collapse" href="#tarefa{{ $colaborador->id }}" role="button" aria-expanded="false" aria-controls="upcomingTass">
                    <i class='uil uil-angle-down font-18'></i>{{ $colaborador->name }} <span class="text-muted">({{ $tarefas->where('colaborador','=',$colaborador->id)->count() }})</span>
                </a>
            </h5>

            

            <div class="collapse show" id="tarefa{{ $colaborador->id }}">
                <div class="card mb-0">
                    <div class="card-body">
                    <table class="table table-centered mb-0">
    <thead class="table-dark">
        <tr>
            <th>Tarefa</th>
            <th>Objectivo</th>
            <th>Execução</th>
        </tr>
    </thead>
    <tbody>
    @if ($tarefas->where('colaborador','=',$colaborador->id)->count() > 0)

@foreach ($tarefas as $tarefa)

@if ($tarefa->colaborador == $colaborador->id)

<tr>
    <td>
   
                {{ $tarefa->tarefa }}
          
       
    </td> <!-- end col -->
    
                    <td >
                       
                        @foreach ($objectivos as $objectivo)

                        @if ($objectivo->id == $tarefa->objectivo)

                        {{ $objectivo->objectivo }}
                            
                        @endif
                            
                        @endforeach
                       
                    </td>
                   
                    <td >
                       
                       {{ $tarefa->execucao }}%
                    </td>
               
</tr>
    
@endif
    
@endforeach
    
@else


<p class="text-danger"> Sem Tarefas definidas!</p>
    
@endif
    </tbody>
</table>
                       

                        
                        <!-- task -->
                       
                        <!-- end task -->

                       
                        <!-- end task -->
                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end collapse-->
        </div>
        <!-- end upcoming tasks -->
             
         @endif
             
         @endforeach

          
             
         @endif

        

        
             
         
             
        
            
            @endforeach
           
        </div> <!-- end col -->

       
    </div>
    <!-- end row-->

</div> <!-- container -->


@endsection