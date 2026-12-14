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
                                    <h4 class="page-title">Avaliações</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 


                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-body">
                                       
                                        <!-- Link with Dropdown -->

                        
                                        <div class="dropdown">
                                            <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             
                                            @foreach($actuals as $actual)
                                             {{$actual->ano}}
                                             @endforeach
                                            </a>
                                           
                                            
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                @foreach($anos as $ano)
                                                
                                                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('coordenador_resultados') }}"> 
                                                    @csrf
                                                    <input type="hidden" name="ano" value="{{$ano->ano}}">
                                                    <button type="submit" class="btn link">{{$ano->ano}}</button>
                                                </form>
                                                @endforeach
                                               
                                            </div>
                                        </div>
                                         <!-- end nav-->
                                        <div class="tab-content">
                                            <div class="tab-pane show active" id="bordered-tabs-preview">
                                                <ul class="nav nav-tabs nav-bordered mb-3">
                                                    @foreach($trimestres as $index => $trimestre)

                                                   

                                                    <li class="nav-item">
                                                        @if($trimestre->status == 'open')
                                                        <a href="#home{{$trimestre->id}}" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                                        @else
                                                        <a href="#home{{$trimestre->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                                        @endif
                                                        
                                                            <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                                            <span class="d-none d-md-block">{{$index + 1}}º Trimestre</span>
                                                        </a>
                                                    </li>
                                                    @endforeach
                                                   
                                                </ul>
        
                                                <div class="tab-content">
                                                    @foreach($trimestres as $index => $trimestre)
                                                    
                                                   
                                                    
                                                        @if($trimestre->status == 'open')

                                                        <div class="tab-pane show active" id="home{{$trimestre->id}}">
                                                           

                                                        @else
                                                        <div class="tab-pane" id="home{{$trimestre->id}}">
                                                        @endif
                                                        
                                                        <div class="row">
                                                         <!-- Right Sidebar -->
                                                         @foreach ($meus as $meu)

                                                         @foreach($colaboradores as $colaborador)

                                                         @if($colaborador->id == $meu->colaborador)

                                                         <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <!-- Left sidebar -->
                                        <div class="page-aside-left">

                                           
                                            <div class="email-menu-list">
                                                
                                                <a href="#" class="list-group-item border-0">( {{$index + 1}}º trimestre - {{$trimestre->ano}})</a>
                                                <img style="width: 100px;" class="card-img-top" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="project image cap">
                                                <h4 class="mt-0">
                                                                        <a href="#" class="text-title">
                                                                            
                                                                        
                                                                                    {{ $colaborador->name }}
                                                                                
                                                                        </a>
                                                                    </h4>

                                                                    <!-- project detail-->
                                                                
                                                                    <p class="mb-3">
                                                                    <span class="pe-2 text-nowrap">
                                                                        <i class=" uil-clipboard-notes"></i>
                                                                            <b>{{ $objectos->where('colaborador','=',$colaborador->id)->where('trimestre','=',$trimestre->id)->count() }}</b> Objectivos
                                                                     </span>
																	 <br>
                                                                        <span class="pe-2 text-nowrap">
                                                                            <i class="mdi mdi-format-list-bulleted-type"></i>
                                                                            <b>{{ $tarefas->where('colaborador','=',$colaborador->id)->where('trimestre','=',$trimestre->id)->count() }}</b> Tarefas
                                                                        </span>
                                                                        
                                                                    </p>
                                                                
                                                                    
                                                                            
                                                                
                                                                    @if ($resultados->where('colaborador','=',$meu->colaborador)->where('trimestre','=',$trimestre->id)->count() == 0)

                                                                    

                                                                    @else

                                                                    @foreach ($resultados as $resultado)

                                                                    @if ($resultado->colaborador == $meu->colaborador && $resultado->trimestre == $trimestre->id)


                                                                    <!-- project progress-->
                                                                    <p class="mb-2 fw-bold">Media Final<span class="float-end">{{ $resultado->media }} %</span></p> 
                                                                    
                                                                    <div class="progress progress-sm">
                                                                        <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: {{ $resultado->media }}%;">
                                                                        </div><!-- /.progress-bar -->
                                                                    </div><!-- /.progress -->

                                                                     @if($feedbacks->where('trimestre','=',$resultado->trimestre)->count() > 0)
                                                                     @foreach($feedbacks as $feedback)
                                                                        @if ($feedback->trimestre == $resultado->trimestre)

                                                                        <div class="text-start mt-3">
                                                                        <h4 class="font-13 text-uppercase">FEEDBACK:
                                                                        @if ($feedback->feedback == 'Positivo')
                                                                        <span class="text-success">

                                                                        @elseif($feedback->feedback == 'Negativo')
                                                                        <span class="text-danger">

                                                                        @else
                                                                        <span class="text-warning">
                                                                            
                                                                        @endif
                                                                    
                                                                        {{$feedback->feedback}}
                                                                        </span>
                                                                        </h4>
                                                                    
                                                                        <p class="text-muted mb-2 font-13"><strong>{{$feedback->motivo}}</strong></p>
                                            
                       
                                                                     </div>
                                                                            
                                                                        @endif
                                                                     @endforeach
                                                                    @else
                                                                    <br>
                                                                    
                                                                    @include('coordenador.modals.feedback')
                                                                  
                                                                    
                                                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#feedback">Dar FeedBack</button>
                                                                   
                                                              

                                                                   

                                                                    @endif
                                                                        
                                                                    @endif
                                                                        
                                                                    @endforeach

                                                                    

                                                                    @endif

                                            </div>
    
                                           
                                        </div>
                                        <!-- End Left sidebar -->

                                        <div class="page-aside-right">

                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="app-search">
                                                    <form>
                                                        <div class="mb-2 position-relative">
                                                            <input type="text" class="form-control" placeholder="procurar Objectivo ou tarefa">
                                                            <span class="mdi mdi-magnify search-icon"></span>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div>
                                                    <button type="submit" class="btn btn-sm btn-light"><i class="mdi mdi-format-list-bulleted"></i></button>
                                                    <button type="submit" class="btn btn-sm"><i class="mdi mdi-view-grid"></i></button>
                                                    <form style="float:right" method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('pdf_tecnico') }}" enctype="multipart/form-data"> 

                                                                        @csrf
                                                                        <input type="hidden" name="colaborador" value="{{ $meu->colaborador }}">
                                                                        <input type="hidden" name="trimestre" value="{{$trimestre->id}}">

                                                                        <button type="submit" class="btn btn-sm"><i class="mdi mdi-download-outline"></i></button>
                                                                       

                                                                    </form>
                                                   
                                                </div>
                                            </div>
    
                                            <div class="mt-3">
                                                <h5 class="mb-2">Objectivos</h5>
    
                                                <div class="row mx-n1 g-0">
                                                 <div class="table-responsive">
                                                    <table class="table table-centered table-nowrap mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th class="border-0">Objectivo</th>
                                                                <th class="border-0">Tarefas</th>
                                                                <th class="border-0" style="width: 80px;">Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            
                                                             @foreach($objectos as $objecto)
                                                @if($objecto->colaborador == $colaborador->id && $objecto->trimestre == $trimestre->id)
                                                    @foreach($objectivos as $objectivo)
                                                    @if($objectivo->id == $objecto->objectivo)
                                                    @include('modals.tarefas_all')

                                                   
                                                                 @include('modals.tarefas_atraso')

                                                       
                                                    
                                                    <tr>
                                                        
                                                                <td data-bs-toggle="modal" data-bs-target="#tarefas_all{{$objectivo->id}}">
                                                                    <span class="ms-2 fw-semibold"><a href="javascript: void(0);" class="text-reset">
                                                                   
                                                                     @php 
                                                                        echo wordwrap($objectivo->objectivo,80,"<br>")
                                                                    @endphp
                                                                     
                                                                   
                                                                    </a></span>
                                                                </td>
                                                                <td data-bs-toggle="modal" data-bs-target="#tarefas_atraso{{$objectivo->id}}" style="cursor:pointer">
                                                                   
                                                                    <span >{{$tarefas->where('objectivo','=',$objectivo->id)->count()}}</span>
                                                                </td>
                                                                <td>
                                                                   
                                                                    <span >{{$objecto->nota}}</span>
                                                                </td>
                                                               
                                                               

                                                               
                                                            </tr>
                                               

                                                    @endif
                                                    @endforeach
                                                @endif
                                                @endforeach
                                                           
                                                        </tbody>
                                                    </table>
                                                </div>
                                                    
    
                                                  
                                                   
                                                </div> <!-- end row-->
                                            </div> <!-- end .mt-3-->
    
    
                                           
                                        </div> 
                                        <!-- end inbox-rightbar-->
                                    </div>
                                    <!-- end card-body -->
                                    <div class="clearfix"></div>
                                </div> <!-- end card-box -->

                            </div> <!-- end Col -->
                                                        
                                                        
                                                         @endif

                                                         @endforeach
                                                             
                                                         @endforeach
                            
                                                         
                                                    <!-- end row-->
                                                        
                                                        </div>
                                                       
                                                    </div>
                                                   
                                                    @endforeach
                                                   
                                                   
                                                </div>                                          
                                            </div> <!-- end preview-->
                                        
                                           
                                        </div> <!-- end tab-content-->
                                    </div> <!-- end card-body -->
                                </div> <!-- end card-->
                            </div> <!-- end col -->
                        
                          
                        </div>
                        <!-- end row -->

                    </div> <!-- container -->

               
               

@endsection							