@php
use Carbon\Carbon; 
@endphp
@extends('supervisor.layouts.supervisor')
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
                                                        @include('tecnico.modals.guia')

                                                        <div class="tab-pane show active" id="home{{$mes->id}}">

                                                      

                                                        @else
                                                        <div class="tab-pane" id="home{{$mes->id}}">
                                                        @endif
                                                      
                                                       
                                                        <div class="tab-content">
                                            <div class="tab-pane show active" id="bordered-tabs-preview">
                                                       
                                                        <ul class="nav nav-tabs nav-bordered mb-3">
                                                        <li class="nav-item">
                        
                        <a href="{{route('super.guias_enviadas')}}" aria-expanded="true" class="nav-link">
                            <i class="mdi mdi-home-variant d-md-none d-block"></i>
                            <span class="d-none d-md-block">Enviadas({{ $guias->where('progress','>',75)->where('mes',$mes->id)->count()}})</span>
                        </a>
                    </li>
                        <li class="nav-item">
                        
                        <a href="{{route('super.guias_aprovadas')}}" aria-expanded="true" class="nav-link">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Elaboradas({{ $guias->where('status','=','rh')->where('mes',$mes->id)->where('progress','<=',75)->count()}})</span>
                            </a>
                        </li>
                        <li class="nav-item">
                        <a href="{{route('super.guias')}}" aria-expanded="true" class="nav-link">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Novas Solicitações ({{ $guias->where('status','=','tecnico')->where('mes',$mes->id)->count()}})</span>
                            </a>
                        </li>
                    </ul>

                    
                    
                            <div class="row">
                                @foreach($guias as $guia)
                                    @if($guia->status == 'rh' && $guia->mes == $mes->id && $guia->progress <=75)
                                    @include('supervisor.modals.guia_send')
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradores as $user)
                                                        @if($guia->colaborador == $user->id)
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
                                                            <b>{{$agregado->agregado}} ($agregado->grau)</b>
                                                            @endif
                                                            @endforeach
                                                            @endif 
                                                        </span>
                                                        
                                                     
                                                    </p>
                                                    @endif
                                                    @endforeach
                                                    
                                                    
                                                    <div class="text-end">        
        <a href="{{ route('guia.preview', ['filename' => $guia->anexo]) }}" target="_blank" class="btn-link btn-info btn-sm text-light p-1 btn-sm"><i class="dripicons-download"></i> Previsualizar</a>
   
                                                    @if($guia->progress == 75)
                                                    <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#guia_send{{$guia->id}}">Enviar</a>
                                                    @endif 
                                                   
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