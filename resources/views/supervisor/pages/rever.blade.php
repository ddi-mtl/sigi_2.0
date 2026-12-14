@extends('supervisor.layouts.supervisor')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                       
                        <li class="breadcrumb-item active">Resumo Individual</li>
                    </ol>
                </div>
                <h4 class="page-title">Resumo Individual</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    
    <div class="row">
        <div class="col-xxl-3 col-lg-6 order-lg-1 order-xxl-1">
            <!-- start profile info -->
            <div class="card">
                <div class="card-body">
                   

                    <div class="d-flex align-self-start">
                        <img class="d-flex align-self-start rounded me-2" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="Soeng Souy" height="48">
                        <div class="w-100 overflow-hidden">
                            <h5 class="mt-1 mb-0">{{ $colaborador->name }}</h5>
                            <p class="mb-1 mt-1 text-muted">{{ $colaborador->funcao }}</p>
                        </div>
                    </div>

                    <div class="list-group list-group-flush mt-2">
                        <a href="javascript:void(0);" class="list-group-item list-group-item-action text-primary border-0"><i class='uil uil-images me-1'></i> Total de Objectivos (12)</a>
                        <a href="javascript:void(0);" class="list-group-item list-group-item-action border-0"><i class='uil uil-comment-alt-message me-1'></i> Total de Tarfeas (30)</a>
                        <a href="javascript:void(0);" class="list-group-item list-group-item-action border-0"><i class='uil uil-calendar-alt me-1'></i> Evidencias (90)</a>
                        
                    </div>
                    @foreach ($resultados as $resultado)
                    @if ($resultado->colaborador == $colaborador->id)
                        <p class="mb-2 fw-bold" style="font-size: 0.9rem;"><span class="float-end">{{ $resultado->media }} %</span></p> 
                        <div class="progress progress-sm">
                            <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: {{ $resultado->media }}%;"></div>
                        </div>
                    @endif
                @endforeach
                </div>
            </div>
            <!-- end profile info -->


           
        </div> <!-- end col -->

        <div class="col-xxl-6 col-lg-12 order-lg-2 order-xxl-1">
            <!-- new post -->
            <div class="card">
                <div class="card-body p-0">
                    <ul class="nav nav-tabs nav-bordered">
                        <li class="nav-item">
                            <a href="#objectivos-operacionais" data-bs-toggle="tab" class="nav-link active px-3 py-2">
                                <i class="mdi mdi-pencil-box-multiple font-18 d-md-none d-block"></i>
                                <span class="d-none d-md-block">Objectivos Operacionais</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#aspectos-comportamentais" data-bs-toggle="tab" class="nav-link px-3 py-2">
                                <i class="mdi mdi-image font-18 d-md-none d-block"></i>
                                <span class="d-none d-md-block">Aspectos Comportamentais</span>
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <div class="tab-pane p-3" id="aspectos-comportamentais">
                           <!-- start news feeds -->
            
                    <div class="d-flex">
                         <div class="w-100">
                            <div class="dropdown float-end text-muted">
                                <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-horizontal"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item">Edit</a>
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item">Delete</a>
                                </div>
                            </div>
                            <h5 class="m-0">Aspectos Comportamentais</h5>
                             </div>
                    </div>

                    <hr class="m-0">

                    <table class="table table-sm table-centered mb-0">
                        <thead>
                            <tr>
                                <th>Objectivo</th>
                                <th>Nota</th>
                               
                               
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach ($respostas as $resposta)
                        
                            @foreach ($aspectos as $aspecto)
                                @if($resposta->aspecto == $aspecto->id) 
                               <td>{{ $aspecto->aspecto }}</td> 
                                @endif
                            @endforeach
                           
                           <td><span class="badge bg-primary">{{ $resposta->nota }} %</span></td>
                           </tr>
                        
                        @endforeach
                               
                           
                        </tbody>
                    </table>

                    <hr class="m-0">

                    <div class="my-1">
                        @foreach ($resultados as $resultado)
                        @if($resultado->colaborador == $colaborador->id)
                        <a href="javascript: void(0);" class="btn btn-sm btn-link text-muted ps-0">Média Apsectos Comportamentais: <span class="badge bg-primary"> {{ $resultado->comportamento }}</span> </a>
                        @endif
                        @endforeach
                    </div>
               
                        </div> <!-- end preview-->
                        <div class="tab-pane show active p-3" id="objectivos-operacionais">
                            <!-- start news feeds -->
             
                     <div class="d-flex">
                          <div class="w-100">
                             <div class="dropdown float-end text-muted">
                                 <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                     <i class="mdi mdi-dots-horizontal"></i>
                                 </a>
                                 <div class="dropdown-menu dropdown-menu-end">
                                     <!-- item-->
                                     <a href="javascript:void(0);" class="dropdown-item">Edit</a>
                                     <!-- item-->
                                     <a href="javascript:void(0);" class="dropdown-item">Delete</a>
                                 </div>
                             </div>
                             <h5 class="m-0"><i class="mdi mdi-format-quote-open font-20"></i> Objectivos Operacionais <br></h5>
                            
                         </div>
                     </div>
 
                     <hr class="m-0">

                     <table class="table table-sm table-centered mb-0">
                        <thead>
                            <tr>
                                <th>Objectivo</th>
                                <th>Nota</th>
                               
                               
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach ($objectos as $objecto)
                        
                            @foreach ($objectivos as $objectivo)
                                @if($objecto->objectivo == $objectivo->id) 
                               <td>{{ $objectivo->objectivo }}</td> 
                                @endif
                            @endforeach
                           
                           <td><span class="badge bg-primary">{{ $objecto->nota }} %</span></td>
                           </tr>
                        
                        @endforeach
                               
                           
                        </tbody>
                    </table>
                    
                     
 
                    
 
                     <hr class="m-0">
 
                     <div class="my-1">
                        @foreach ($resultados as $resultado)
                        @if($resultado->colaborador == $colaborador->id)
                        <a href="javascript: void(0);" class="btn btn-sm btn-link text-muted ps-0">Média Objectivos Operacionais: <span class="badge bg-primary"> {{ $resultado->objectivos }}</span> </a>
                        @endif
                        @endforeach
                     </div>
                
                         </div> <!-- end preview-->
                    </div> <!-- end tab-content-->
                </div>
            </div>
            <!-- end new post -->

            
        </div>

        <div class="col-xxl-3 col-lg-6 order-lg-1 order-xxl-2">
            

            <!-- video -->
            <div class="card">
                <div class="card-body pb-0">
                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-dots-horizontal"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">Ver Todos</a>
                        </div>
                    </div>

                    <h4 class="header-title mb-3">Em mesmo Departamento</h4>

                    <div class="inbox-widget">
                        @foreach($colegas as $colega)
                        <div class="inbox-item">
                            <div class="inbox-item-img"><img src="{{asset('assets/images/users/' .$colega->avatar)}}" class="rounded-circle" alt=""></div>
                            <p class="inbox-item-author">{{ $colega->name }}</p>
                            <p class="inbox-item-text">
                                @foreach ($resultados as $resultado)
                                @if ($resultado->colaborador == $colega->id)
                                    <p class="mb-2 fw-bold" style="font-size: 0.9rem;"><span class="float-end">{{ $resultado->media }} %</span></p> 
                                    <div class="progress progress-sm">
                                        <div class="progress-bar" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: {{ $resultado->media }}%;"></div>
                                    </div>
                                @endif
                            @endforeach
                            </p>
                            <p class="inbox-item-date">

                                <form style="float:right" method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('super.rever') }}" enctype="multipart/form-data"> 
                                    @csrf
                                    <input type="hidden" name="colaborador" value="{{ $colega->id }}">
                                    <input type="hidden" name="trimestre" value="{{ $trim}}">
                                    <button type="submit" class="btn btn-sm btn-outline-primary px-1 py-0"> <i class='uil uil-user-plus font-16'></i> </button>
                                </form>
                               
                            </p>
                        </div>
                        @endforeach
                        
                       

                       
                        
                    </div> <!-- end inbox-widget -->    

                    <div class="mt-2 mb-3 text-center">
                        <a href="">Ver Todos<i class='uil uil-arrow-right ms-1'></i></a>
                    </div>

                </div> <!-- end card-body -->
            </div>
            <!-- end video -->
        </div> <!-- end col -->
    </div> <!--end row -->

</div> <!-- container -->             
@endsection