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
                                                
                                                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('avaliacao_ap') }}"> 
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
                                                            <span class="d-none d-md-block">{{ $index + 1 }}º Trimestre</span>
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
                                                        
                                                       
                                                       
                                                            <div class="col-xl-12">
                                                                <div class="card">
                                                                    <div class="card-body">
                                                                        <div class="dropdown float-end">
                                                                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                <i class="mdi mdi-dots-vertical"></i>
                                                                            </a>
                                                                        
                                                                        </div>
                                                                        <h4 class="header-title mb-3"><a href="#">Resultados do
                                                                    
                                                                        {{ $index + 1 }}º Trimestre</a> </h4>
                                                                      

                                                                        <div class="row">
                                                                         

                                                                       @if(Auth::user()->funcao == 'CEO' || Auth::user()->funcao == 'CTO')
                                                                       @foreach($directores as $director)
                                                                       <div class="col-md-4 col-xxl-3">
                                                                       @foreach($colaboradores as $colaborador )
                                                                        
                                                                       @if($colaborador->id == $director->id )
                                                                       <div class="card d-block">
                                                                <!-- project-thumbnail -->
                                                                <img style="width: 100px; height: 100px;" class="card-img-top" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="project image cap">

                                                                <div class="card-img-overlay">
                                                                    @if ($provas->where('trimestre','=',$trimestre->id)->where('colaborador','=',$colaborador->id)->count() == 0)

                                                                    <div class="badge bg-danger text-light p-1" style="float:right">Avaliação Não Submetida</div>

                                                                    @else

                                                                    @if ($resultados->where('trimestre','=',$trimestre->id)->where('colaborador','=',$director->id)->count() == 0)

                                                                    <form style="float:right" method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('revisao_ap') }}" enctype="multipart/form-data"> 

                                                                        @csrf
                                                                        <input type="hidden" name="colaborador" value="{{ $director->id }}">
                                                                        
                                                                        <button class="btn btn-link" type="submit">
                                                                            <div class="badge bg-success text-light p-1" style="float:right">Avaliação em Curso</div>
                                                                            </button>

                                                                    </form>

                                                                    @else

                                                                  

                                                                    @if ($feedbacks->where('colaborador','=',$director->id)->where('trimestre','=',$trimestre->id)->count()== 0)

                                                                    <div style="float:right">
                                                                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('apoio.reavalia') }}"> 
                                                                            @csrf
                                                                            <input type="hidden" name="colaborador" value="{{ $director->id }}">
                                                                            <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">

                                                                            <button type="submit" class="btn btn-primary btn-sm">Re-avaliar</button>

                                                                        </form>
                                                                        
                                                                       
                                                                      

                                                                    </div>

                                                                    @else

                                                                     @foreach ($feedbacks as $feedback)

                                                                    @if ($feedback->colaborador == $director->id && $feedback->trimestre == $trimestre->id && $feedback->status == 100)

                                                                    <div style="float:right">
                                                                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('director.relatorio') }}"> 
                                                                            @csrf
                                                                            <input type="hidden" name="colaborador" value="{{ $feedback->colaborador }}">
                                                                            <input type="hidden" name="trimestre" value="{{ $feedback->trimestre }}">

                                                                            <button type="submit" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#report{{ $feedback->colaborador }}"><i class="mdi mdi-download-outline"></i></button>

                                                                        </form>
                                                                        
                                                                       
                                                                      

                                                                    </div>
                                                                       
                                                                      
                                                                    @elseif($feedback->colaborador == $director->id && $feedback->trimestre == $trimestre->id && $feedback->status == 50)
                                                                    <div style="float:right">
                                                                        <button type="submit" class="btn btn-warning btn-sm">
                                                                        <i class="mdi mdi-clipboard-text-search-outline
                                                                        "></i>
                                                                        </button>

                                                                    </div>
                                                                    @endif
                                                                        
                                                                    @endforeach
                                                                        
                                                                    @endif

                                                                  
                                                                  


                                                                        
                                                                    @endif
                                                                

                                                                    
                                                                        
                                                                    @endif
                                                                
                                                                </div>
                                                            

                                                                <div class="card-body position-relative">
                                                                    <!-- project title-->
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
                                                                
                                                                    
                                                                            
                                                                
                                                                    @if ($resultados->where('colaborador','=',$director->id)->where('trimestre','=',$trimestre->id)->count() == 0)

                                                                    

                                                                    @else

                                                                    @foreach ($resultados as $resultado)

                                                                    @if ($resultado->colaborador == $director->id && $resultado->trimestre == $trimestre->id)


                                                                    <!-- project progress-->
                                                                    <p class="mb-2 fw-bold">Media Final<span class="float-end">{{ $resultado->media }} %</span></p> 
                                                                    
                                                                    <div class="progress progress-sm">
                                                                        <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: {{ $resultado->media }}%;">
                                                                        </div><!-- /.progress-bar -->
                                                                    </div><!-- /.progress -->
                                                                        
                                                                    @endif
                                                                        
                                                                    @endforeach

                                                                    

                                                                    @endif

   
                                                                </div> <!-- end card-body-->
                                                            </div> <!-- end card-->
                                                                       @endif
                                                                       @endforeach
                                                                       </div>
                                                                       @endforeach
                                                                       <hr>
                                                                       @endif

                                                                       

                                                                        @foreach($meus as $meu)
                                                                       <div class="col-md-4 col-xxl-3">
                                                                       @foreach($colaboradores as $colaborador )
                                                                       @if($colaborador->id == $meu->colaborador )
                                                                       @include('director.modals.info_dir_obj')
                                                                       <div class="card d-block">
                                                                <!-- project-thumbnail -->
                                                                <img style="width: 100px; height: 100px;" class="card-img-top" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="project image cap">

                                                                <div class="card-img-overlay">
                                                                    @if ($provas->where('trimestre','=',$trimestre->id)->where('colaborador','=',$colaborador->id)->count() == 0)

                                                                    <div class="badge bg-danger text-light p-1" style="float:right">Avaliação Não Submetida</div>

                                                                    @else

                                                                    @if ($resultados->where('trimestre','=',$trimestre->id)->where('colaborador','=',$meu->colaborador)->count() == 0)

                                                                    <form style="float:right" method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('revisao_apoio') }}" enctype="multipart/form-data"> 

                                                                        @csrf
                                                                        <input type="hidden" name="colaborador" value="{{ $meu->colaborador }}">
                                                                        
                                                                        <button class="btn btn-link" type="submit">
                                                                            <div class="badge bg-success text-light p-1" style="float:right">Avaliação em Curso</div>
                                                                            </button>

                                                                    </form>

                                                                    @else

                                                                  

                                                                    @if ($feedbacks->where('colaborador','=',$meu->colaborador)->where('trimestre','=',$trimestre->id)->count()== 0)

                                                                    <div style="float:right">
                                                                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('apoio.reavalia') }}"> 
                                                                            @csrf
                                                                            <input type="hidden" name="colaborador" value="{{ $meu->colaborador }}">
                                                                            <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">

                                                                            <button type="submit" class="btn btn-primary btn-sm">Re-avaliar</button>

                                                                        </form>
                                                                        
                                                                       
                                                                      

                                                                    </div>

                                                                    @else

                                                                     @foreach ($feedbacks as $feedback)

                                                                    @if ($feedback->colaborador == $meu->colaborador && $feedback->trimestre == $trimestre->id && $feedback->status == 100)

                                                                    <div style="float:right">
                                                                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('director.relatorio') }}"> 
                                                                            @csrf
                                                                            <input type="hidden" name="colaborador" value="{{ $feedback->colaborador }}">
                                                                            <input type="hidden" name="trimestre" value="{{ $feedback->trimestre }}">

                                                                            <button type="submit" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#report{{ $feedback->colaborador }}"><i class="mdi mdi-download-outline"></i></button>

                                                                        </form>
                                                                        
                                                                       
                                                                      

                                                                    </div>
                                                                       
                                                                      
                                                                    @elseif($feedback->colaborador == $meu->colaborador && $feedback->trimestre == $trimestre->id && $feedback->status == 50)
                                                                    <div style="float:right">
                                                                        <button type="submit" class="btn btn-warning btn-sm">
                                                                        <i class="mdi mdi-clipboard-text-search-outline
                                                                        "></i>
                                                                        </button>

                                                                    </div>
                                                                    @endif
                                                                        
                                                                    @endforeach
                                                                        
                                                                    @endif

                                                                  
                                                                  


                                                                        
                                                                    @endif
                                                                

                                                                    
                                                                        
                                                                    @endif
                                                                
                                                                </div>
                                                            

                                                                <div class="card-body position-relative" data-bs-toggle="modal" data-bs-target="#info_dir_obj{{$colaborador->id}}">
                                                                    <!-- project title-->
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
                                                                        
                                                                    @endif
                                                                        
                                                                    @endforeach

                                                                    

                                                                    @endif

   
                                                                </div> <!-- end card-body-->
                                                            </div> <!-- end card-->
                                                                       @endif
                                                                       @endforeach
                                                                       </div>
                                                                       @endforeach
                                                                            

                                                                           
                                                                        </div>

                                                                      

                                                                    </div> <!-- end card body-->
                                                                </div> <!-- end card -->
                                                            </div><!-- end col-->
                                                         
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