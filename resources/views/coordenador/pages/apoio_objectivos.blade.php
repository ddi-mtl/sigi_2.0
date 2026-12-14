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
                                            <li class="breadcrumb-item active">Objectivos</li>
                                        </ol>
                                    </div>
                                    <h4 class="page-title">Objectivos</h4>
                                    <br>
                                    @include('coordenador.modals.estrategia')   
                                    <a class="btn btn-primary btn-sm" href="#" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#estrategia"><i class="mdi mdi-transfer"></i> Nova Estratégia</a>
                                     <br><br>                   
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 

                        

                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-body">
                                       
                                        <p class="text-muted font-14 mb-3">
                                            Selecione o Ano e o Referido trimestre para ver os objectivos!
                                        </p>

                                        <!-- Link with Dropdown -->

                        
                                        <div class="dropdown">
                                            <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             
                                                @foreach($actuals as $actual)
                                             {{$actual->ano}}
                                             @endforeach
                                            </a>
                                           
                                            
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                @foreach($anos as $ano)
                                                
                                                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('apoio_objectivos') }}"> 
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
                                                        @if($trimestre->status != 'close')
                                                        @include('coordenador.modals.add_objectivo_apoio')   
                                                        <a class="btn btn-primary btn-sm" href="#" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#add_objectivo_apoio{{$trimestre->id}}"><i class="mdi mdi-plus-circle me-2"></i> novo Objectivo</a>
                                                        
                                                       
                                                        
                                                       
                                                        @endif
                                                        @include('coordenador.modals.transferir_objectivo_apoio')   
                                                        <a class="btn btn-primary btn-sm" href="#" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#transferir_objectivo_apoio{{$trimestre->id}}"><i class="mdi mdi-transfer"></i> transferir objectivos</a>
                                                        <div class="row">
                                                        
                                                       
                                                       
                                                            <div class="col-xl-12">
                                                                <div class="card">
                                                                    <div class="card-body">
                                                                        <div class="dropdown float-end">
                                                                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                <i class="mdi mdi-dots-vertical"></i>
                                                                            </a>
                                                                        
                                                                        </div>
                                                             
                                                                        
                                                                        <form  method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('pdf') }}" enctype="multipart/form-data"> 

                                                                        @csrf
                                                                      
                                                                        <input type="hidden" name="trimestre" value="{{$trimestre->id}}">

                                                                        <button class="btn btn-link" type="submit">
                                                                        <h4 class="header-title mb-3">Objectivos Operacionais do
                                                                    
                                                                    {{$index + 1}}
                                                                
                                                                    º Trimestre</h4>
                                                                            </button>

                                                                    </form>
                                                                  
                                                                        

                                                                        <div class="table-responsive">
                                                                            <table class="table table-centered table-nowrap table-hover mb-0">
                                                                                <tbody>
                                                                                @foreach($objectivos as $objectivo)
                                                                                    @if($objectivo->trimestre == $trimestre->id)
                                                                                
                                                                                    @include('coordenador.modals.info_objectivo_apoio') 
                                                                                    <tr>
                                                                                        <td>
                                                                                            <div class="d-flex align-items-start">
                                                                                            
                                                                                                <div>
                                                                                                    <h5 class="mt-0 mb-1"><a class="text-secondary" href="#" data-bs-toggle="modal" data-bs-target="#info_objectivo_apoio{{ $objectivo->id }}" >
                                                                                                        @php 
                                                                                                        echo wordwrap($objectivo->objectivo,80,"<br>")
                                                                                                        @endphp
                                                                                                    
                                                                                                    </a></h5>
                                                                                                    @if ($objectivo->estado == 'open')

                                                                                                    <span class="badge badge-primary-lighten">{{ $objectivo->estado }}</span>

                                                                                                    @else

                                                                                                    @if ($objectivo->estado == 'close')

                                                                                                    <span class="badge badge-success-lighten">{{ $objectivo->estado }}</span>

                                                                                                    @else

                                                                                                    <span class="badge badge-warning-lighten">{{ $objectivo->estado }}</span>

                                                                                                        
                                                                                                    @endif
                                                                                                        
                                                                                                    @endif
                                                                                                    
                                                                                        
                                                                                                
                                                                                                </div>
                                                                                            </div>
                                                                                        </td>
                                                                                        <td>
                                                                                            <span class="text-muted font-13">Departamento</span>
                                                                                            <h5 class="font-14 mt-1 fw-normal">
                                                                                                @if ($objectivo->departamento == 0)
                                                                                                Todos Departamentos 
                                                                                                @else
                                                                                                @foreach ($departamentos as $departamento)

                                                                                                @if ($departamento->id == $objectivo->departamento)

                                                                                                {{ $departamento->departamento }}
                                                                                                    
                                                                                                @endif
                                                                                                    
                                                                                                @endforeach 
                                                                                                @endif
                                                                                            
                                                                                            </h5>
                                                                                        </td>

                                                                                        <td>
                                                                                            @if ($objectivo->estado != 'close')
                                                                                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('detail_objectivo_apoio') }}" > 
                                                                                                @csrf
                                                                                                <input type="hidden" name="objectivo" value="{{ $objectivo->id }}">
                                                                                                <button type="submit" class="btn btn-link"><h3 class="font-25 mt-1 fw-normal">
                                                                                                    <i class="uil-eye"></i>
                                                                                                </h3></button>
                                                                                            </form>
                                                                                            @endif   
                                                                                        </td>
                                                                                        
                                                                                    
                                                                                    </tr> 
                                                                                    @endif
                                                                                    @endforeach   
                                                                                
                                                                                
                                                                                </tbody>
                                                                            </table>
                                                                        </div> <!-- end table-responsive-->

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