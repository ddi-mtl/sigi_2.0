@php
use Carbon\Carbon; 
@endphp
@extends('tecnico.layouts.tecnico')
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
                                    <h4 class="page-title">Baixas Médicas</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-body">
                                       
                                        <!-- Link with Dropdown -->

                        
                                        
                                         <!-- end nav-->
                                        <div class="tab-content">
                                            <div class="tab-pane show active" id="bordered-tabs-preview">
                                                <ul class="nav nav-tabs nav-bordered mb-3">
                                                    @foreach($meses as $mes)

                                                   

                                                    <li class="nav-item">
                                                        @if($mes->status == 'current')
                                                        <a href="#home{{$mes->id}}" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                                        @else
                                                        <a href="#home{{$mes->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                                        @endif
                                                        
                                                            <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                                            <span class="d-none d-md-block">{{$mes->mes}}</span>
                                                        </a>
                                                    </li>
                                                    @endforeach
                                                   
                                                </ul>
        
                                                <div class="tab-content">
                                                    @foreach($meses as $mes)
                                                  

                                                   
                                                    
                                                   
                                                    
                                                        @if($mes->status == 'current')
                                                        @include('modals.guia')

                                                        <div class="tab-pane show active" id="home{{$mes->id}}">

                                                        <div class="row mb-2">
                        <div class="col-sm-4">
                            <a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#guia">Solicitar Baixa Médica</a>
                           
                        </div>
                    </div>
                                                           

                                                        @else
                                                        <div class="tab-pane" id="home{{$mes->id}}">
                                                        @endif
                                                        
                                                        <div class="row">
                   
                   
                     
                                                         @foreach ($guias as $guia)

                                                        @if($guia->mes == $mes->id)
                                                        

                                                         @include('tecnico.modals.guia_edit')
                                                                                              
                <div class="col-md-3 col-xxl-3">
                <div id="task-list-one" class="task-list-items">

<!-- Task Item -->
<div class="card mb-0">
    <div class="card-body p-3">

        <small class="float-end text-muted">{{$guia->updated_at}}</small>
        
        @if($guia->progress == 20)

        <span class="badge bg-secondary">Baixa Médica Em Aprovação</span>

        @elseif($guia->progress == 50)

        <span class="badge bg-primary">Baixa Médica Elaborada</span>

        @else

        <span class="badge bg-success">Baixa Médica Enviada</span>

        @endif


        <h5 class="mt-2 mb-2">
            <a href="#" data-bs-toggle="modal" data-bs-target="#task-detail-modal" class="text-body">
               Consulta de: {{ Illuminate\Support\Str::words($guia->consulta, 3, ' ...') }}
            </a>
        </h5>

        <p>
       

{{ $guia->marcacao }}
<br>



        </p>
       

        <div class="dropdown float-end">
    <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="mdi mdi-dots-vertical font-18"></i>
    </a>
    @if($guia->status == 'tecnico')
    <div class="dropdown-menu dropdown-menu-end">
        <!-- Edit item -->
        <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#guia_edit{{$guia->id}}">

                <i class="mdi mdi-pencil me-1"></i>Editar
              
        </a>
        <!-- Delete item -->
        <a href="javascript:void(0);" class="dropdown-item">
        <form method="POST" action="{{ route('baixa.delete') }}">
                @csrf
                <input type="hidden" name="guia" value="{{$guia->id}}">
                <input type="hidden" name="opt" value="delete">
                <button class="btn btn-link btn-sm" type="submit">
                    <i class="mdi mdi-delete text-danger me-1"></i>
                    <span class="text-danger">Apagar</span>
                </button>
            </form>
        </a>
      
    </div>
    @endif
    
</div>


       
    </div> <!-- end card-body -->
</div>
<!-- Task Item End -->
</div>
                </div>
           
  
                                                        
                                                        
                                                      

                                                      
                @endif    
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