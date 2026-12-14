@php
use Carbon\Carbon; 
@endphp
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
                                                    
                                                        <div class="tab-pane show active" id="home{{$mes->id}}">

                                                      

                                                        @else
                                                        <div class="tab-pane" id="home{{$mes->id}}">
                                                        @endif
                                                      
                                                       
                                                        <div class="tab-content">
                                            <div class="tab-pane show active" id="bordered-tabs-preview">
                                                       
                                                        <ul class="nav nav-tabs nav-bordered mb-3">
                                                       
                        <li class="nav-item">
                        
                            <a href="{{route('apoio.guias.aprovadas')}}" aria-expanded="true" class="nav-link">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                  <span class="d-none d-md-block">Guias Aprovadas({{ $guias->where('progress','=',100)->where('mes',$mes->id)->count()}})</span>
                             </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('apoio.guias')}}" aria-expanded="true" class="nav-link active">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Novas Solicitações ({{ $guias->where('progress','=',50)->where('mes',$mes->id)->count()}})</span>
                            </a>
                        </li>
                    </ul>

                    
                    
                            <div class="row">
                                @foreach($guias as $guia)
                                    @if($guia->progress == 50 && $guia->mes == $mes->id)
                                    @include('modals.elaborar')
                                    @include('modals.guia_edit_apoio')
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradores as $user)
                                                        @if($guia->colaborador == $user->id)
                                                        <div class="dropdown float-end">
    <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="mdi mdi-dots-vertical font-18"></i>
    </a>
  
    <div class="dropdown-menu dropdown-menu-end">
        <!-- Edit item -->
        <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#guia_edit_apoio{{$guia->id}}">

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
  
    </div>
                                                        @include('coordenador.modals.guia_aprovar') 
                                                            <h5 class="mt-0"><a href="#" class="text-title">{{$user->name}}</a></h5>
                                                       
                                                    
                                                    <p class="mb-3">
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Consulta:</i>
                                                            <b>{{$guia->consulta}}</b>
                                                        </span>
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Marcação:</i>
                                                            <b>{{$guia->marcacao}}</b>
                                                        </span>
                                                        <br>
                                                        <span class="pe-2 text">
                                                            <i>Beneficiario:</i>
                                                            @if($user->id == $guia->beneficiario)
                                                            <b>{{$user->name}}</b>
                                                            @else
                                                            @foreach($agregados as $agregado)
                                                            @if($agregado->id == $guia->beneficiario)
                                                            <b>{{$agregado->agregado}}-{{ $agregado->grau }}</b>
                                                            @endif
                                                            @endforeach
                                                            @endif 
                                                        </span>
                                                        
                                                     
                                                    </p>
                                                    @endif
                                                    @endforeach
                                                    
                                                    
                                                    <div class="text-end">
                                                    
                                                    <a href="#"  class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#guia_aprovar{{$guia->id}}"><i class="mdi mdi-eye"></i> Verificar</a>
                                                     </div>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                       
                  
                    </div>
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

</div>   
               

@endsection							