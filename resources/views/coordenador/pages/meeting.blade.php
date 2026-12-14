@php
use Carbon\Carbon;
use Carbon\CarbonPeriod;
@endphp
@extends('coordenador.layouts.coordenador')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Eventos</li>
                    </ol>
                </div>
                <h4 class="page-title">Gestão de Eventos</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="page-title-box">
            <div class="page-title-right">
                <div class="app-search">
                    <form>
                        <div class="input-group">
                            <input type="text" class="form-control" value="{{$actual->mes}}" disabled>
                            <button class="input-group-text btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="uil uil-sort-amount-down"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                @foreach($meses as $mes)
                                <a href="{{ route('meeting', ['month' => $mes->mes]) }}" class="dropdown-item nav-link {{ $mes->status == 'current' ? 'active' : '' }}">
                                    {{$mes->mes}}
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <h4 class="page-title">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#eventoModal">Novo Evento</a>
                <a href="{{ route('salas.dashboard') }}" class="btn btn-primary">Ver de Salas</a>
            </h4>
        </div>
                            
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content">
                        @include('modals.add_meeting')
                     
                        
                        <br><br>
                        
                        <div class="row">
                            @foreach ($reuniaos as $evento)
                               
                                
                                <div class="col-12 col-md-6 col-lg-3 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <small class="float-end text-muted">
                                               <div class="dropdown float-end">
                                                <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-dots-vertical font-18"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-pencil me-1"></i>Editar</a>
                                                    <a href="{{ route('meeting.delete', ['reuniao' => $evento->id]) }}" class="dropdown-item"><i class="mdi mdi-delete me-1"></i>Eliminar</a>
                                                    <a href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-plus-circle-outline me-1"></i>Adicionar Pessoas</a>
                                                </div>
                                            </div>
                                            </small>
                                            
                                            @if($evento->tipo == 'reuniao')
                                                <span class="badge bg-primary">Reunião</span>
                                            @elseif($evento->tipo == 'brainstorming')
                                                <span class="badge bg-success">Brainstorming</span>
                                            @elseif($evento->tipo == 'apresentacao')
                                                <span class="badge bg-info">Apresentação</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($evento->tipo) }}</span>
                                            @endif
                                            
                                            <h5 class="mt-2 mb-2">
                                                <a href="" data-bs-toggle="modal" data-bs-target="#info_evento-{{$evento->id}}">{{ $evento->titulo }}</a>
                                            </h5>
                                            
                                            <p class="mb-1">
                                                <i class="mdi mdi-clock-outline"></i> 
                                                {{ Carbon::parse($evento->inicio)->format('H:i') }} - {{ Carbon::parse($evento->fim)->format('H:i') }}
                                            </p>
                                            
                                            <p class="mb-1">
                                                <i class="mdi mdi-map-marker"></i> {{ $evento->local }}
                                            </p>
                                            <p class="mb-0">
                                             <a href="{{ route('meeting.anexos', ['reuniao' => $evento->id]) }}">
                                                    <span class="pe-2 text-nowrap mb-2 d-inline-block" style="cursor:pointer">
                                                        <i class="mdi mdi-briefcase-outline text-muted"></i> Anexos
                                                    </span>
                                                </a>
                                           
                                    
                                            </p>
                                            <p class="mb-0 mt-2">
                                                <span class="align-middle">Organizador: 
                                                    @foreach ($colaboradores as $colaborador)
                                                        @if ($colaborador->id == $evento->anfitreao)
                                                            {{ $colaborador->name }}
                                                        @endif
                                                    @endforeach
                                                </span>
                                            </p>
                                            
                                            
                                            
                                            
                                            
                                           
                                            
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection