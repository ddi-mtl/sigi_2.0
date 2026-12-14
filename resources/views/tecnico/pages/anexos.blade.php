@php
use Carbon\Carbon; 
@endphp
@extends('tecnico.layouts.tecnico')

@section('content')
<div class="container-fluid">
@include('modals.add_meeting_anexo')

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
            <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">SIGI</li>
                        @foreach($actuals as $actual)
                        <li class="breadcrumb-item active"> <a href="{{ route('meeting', ['month' => $actual->mes]) }}"> Anexos </a></li>
                        @endforeach
                    </ol>
            </div>
            <h4 class="page-title">Ficheiros Anexos</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">

    <!-- Right Sidebar -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- Left sidebar -->
                <div class="page-aside-left">

                    <div class="btn-group d-block mb-2">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_meeting_anexo"><i class="mdi mdi-plus"></i> Adicionar Anexo </button>
                    </div>
                    <div class="email-menu-list mt-3">
                        <a href="#" class="list-group-item border-0"><i class="mdi mdi-folder-outline font-18 align-middle me-2"></i>Todos Ficheiros</a>
                        <a href="#" class="list-group-item border-0"><i class="mdi mdi-share-variant font-18 align-middle me-2"></i>Partilhados</a>
                        <a href="#" class="list-group-item border-0"><i class="mdi mdi-clock-outline font-18 align-middle me-2"></i>Recentes</a>
                        <a href="#" class="list-group-item border-0"><i class="mdi mdi-star-outline font-18 align-middle me-2"></i>Mais Visitados</a>
                        
                    </div>

                  

                </div>
                <!-- End Left sidebar -->

                <div class="page-aside-right">

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="app-search">
                            <form>
                                <div class="mb-2 position-relative">
                                    <input type="text" class="form-control" placeholder="Procurar anexos...">
                                    <span class="mdi mdi-magnify search-icon"></span>
                                </div>
                            </form>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-sm btn-light"><i class="mdi mdi-format-list-bulleted"></i></button>
                            <button type="submit" class="btn btn-sm"><i class="mdi mdi-view-grid"></i></button>
                            <button type="submit" class="btn btn-sm"><i class="mdi mdi-information-outline"></i></button>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h5 class="mb-2">Anexos da : {{$reuniao->titulo}}</h5>

                        <div class="row mx-n1 g-0">
    @foreach($evidencias as $evidencia)
    @if($evidencia->tipo_anexo != 'imagem')
    @include('modals.anexo_meeting')

    <div class="col-xxl-3 col-lg-6">
        @if($evidencia->anexo == 'lista')
        <a href="{{ route('meeting.lista', $evidencia->reuniao) }}">
            <div class="card m-1 shadow-none border">
            <div class="p-2">
                <div class="row align-items-center">
                    <div class="col-auto" style="cursor:pointer">
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-secondary rounded">
                                @php
                                    $fileExtension = pathinfo($evidencia->anexo, PATHINFO_EXTENSION);
                                    $iconClass = 'mdi mdi-file-outline';
                                    switch ($fileExtension) {
                                        case 'pdf':
                                            $iconClass = 'mdi mdi-file-pdf-outline';
                                            break;
                                        case 'png':
                                        case 'jpg':
                                        case 'jpeg':
                                        case 'gif':
                                            $iconClass = 'mdi mdi-file-image-outline';
                                            break;
                                        case 'doc':
                                        case 'docx':
                                            $iconClass = 'mdi mdi-file-word-outline';
                                            break;
                                        // Adicione outros casos conforme necessário
                                    }
                                @endphp
                                <i class="{{ $iconClass }} font-16" data-bs-toggle="modal" data-bs-target="#anexo_meeting{{$evidencia->id}}"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col ps-0">
                        <a href="javascript:void(0);" class="text-muted fw-bold">{{$evidencia->titulo}}</a>
                        <p class="mb-0 font-13">By:
                            @foreach($colaboradores as $colaborador)
                            @if($evidencia->elaborado == $colaborador->id)
                            {{$colaborador->name}}
                            @endif
                            @endforeach
                        </p>
                    </div>
                    
                </div> <!-- end row -->
                
            </div> <!-- end .p-2-->
        </div> <!-- end col -->
        </a>
        @else
        <div class="card m-1 shadow-none border">
            <div class="p-2">
                <div class="row align-items-center">
                    <div class="col-auto" style="cursor:pointer">
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-secondary rounded">
                                @php
                                    $fileExtension = pathinfo($evidencia->anexo, PATHINFO_EXTENSION);
                                    $iconClass = 'mdi mdi-file-outline';
                                    switch ($fileExtension) {
                                        case 'pdf':
                                            $iconClass = 'mdi mdi-file-pdf-outline';
                                            break;
                                        case 'png':
                                        case 'jpg':
                                        case 'jpeg':
                                        case 'gif':
                                            $iconClass = 'mdi mdi-file-image-outline';
                                            break;
                                        case 'doc':
                                        case 'docx':
                                            $iconClass = 'mdi mdi-file-word-outline';
                                            break;
                                        // Adicione outros casos conforme necessário
                                    }
                                @endphp
                                <i class="{{ $iconClass }} font-16" data-bs-toggle="modal" data-bs-target="#anexo_meeting{{$evidencia->id}}"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col ps-0">
                        <a href="javascript:void(0);" class="text-muted fw-bold">{{$evidencia->titulo}}</a>
                        <p class="mb-0 font-13">By:
                            @foreach($colaboradores as $colaborador)
                            @if($evidencia->elaborado == $colaborador->id)
                            {{$colaborador->name}}
                            @endif
                            @endforeach
                        </p>
                    </div>
                    
                </div> <!-- end row -->
                
            </div> <!-- end .p-2-->
        </div> <!-- end col -->
        @endif
        
        
    </div> <!-- end col-->
     @endif
    @endforeach
    @if($evidencias->where('tipo_anexo','imagem')->count() > 0)
    
    <h5 class="mb-2"><br>Imagens</h5>
    <div class="col-lg-5">
    <div class="d-lg-flex d-none">
    @foreach($evidencias as $evidencia)
    @if($evidencia->tipo_anexo == 'imagem')
    @include('modals.anexo_meeting')

    <a href="#" class="ms-2" data-bs-toggle="modal" data-bs-target="#anexo_meeting{{$evidencia->id}}">
        <img src="{{ asset('assets/images/users/' . $evidencia->anexo) }}" class="img-fluid img-thumbnail p-2" style="max-width: 75px;" alt="Product-img" >
    </a>


    @endif
    @endforeach
    </div>
    
    </div>
    @endif  
    
    
                                               
                                               
                                                  
                                                  
                                              
                                           
</div> <!-- end row-->


                           

                                   
                                       
                                           
                                           
                                      

                                        
                                   
                                
                           
                       

                    </div> <!-- end .mt-3-->


                  

                </div> 
                <!-- end inbox-rightbar-->
            </div>
            <!-- end card-body -->
            <div class="clearfix"></div>
        </div> <!-- end card-box -->

    </div> <!-- end Col -->
</div><!-- End row -->
<div class="d-flex justify-content-end">
    <a href="{{ route('meeting', ['month' => date('m', strtotime($reuniao->data_inicio))]) }}" class="btn btn-secondary">
        Voltar
    </a>
</div>

</div> <!-- container -->
@endsection