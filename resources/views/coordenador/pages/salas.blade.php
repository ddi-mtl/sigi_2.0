@php
    use Carbon\Carbon;
@endphp

@extends('coordenador.layouts.coordenador')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Salas</li>
                    </ol>
                </div>
                <h4 class="page-title">Gestão de Salas</h4>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach($salas as $sala)
        @include('modals.info_sala')
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="card p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mt-1 mb-0">{{ $sala->descricao }}</h5>
                                
                                <!-- Botão com ícone info -->
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#agendaModal{{ $sala->id }}">
                                    <i class="mdi mdi-information-outline"></i>
                                </button>
                            </div>

                            <p class="mb-1">
                                <i class="mdi mdi-seat"></i> Capacidade: {{ $sala->capacidade }}
                            </p>
                            <p class="mb-1">
                                <i class="mdi mdi-map-marker"></i> Local: {{ $sala->localizacao }}
                            </p>
                            <hr>
                        </div>

                        <p><strong>Próximos Eventos:</strong></p>
                        <ul class="list-unstyled">
                            @php
                                $eventosSala = $eventos->where('sala', $sala->id);
                            @endphp
 
                            @if($eventosSala->count() > 0)
                                @foreach($eventosSala as $evento)
                                @php
                                $eventosSala = $eventos->where('sala', $sala->id);
                                $reuniao = $reunioes->where('id', $evento->reuniao)->first();
                                $colaborador = $colaboradores->where('id', $reuniao->anfitreao)->first();
                            @endphp
                                    <li>
                                        <strong>{{ $evento->evento }} ({{ $reuniao->titulo }})</strong><br>
                                        <small>
                                            {{ \Carbon\Carbon::parse($evento->data_inicio)->format('d/m/Y H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($evento->data_fim)->format('H:i') }}
                                        </small>
                                        <br>
                                        <strong> <small>Organizador:
                                            {{ $colaborador->name }}
                                    </small></strong>
                                       
                                    </li>
                                @endforeach
                            @else
                                <li><em>Sem agendamentos</em></li>
                            @endif
                        </ul>


                        <div class="dropdown float-end">
                            <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown">
                                <i class="mdi mdi-dots-vertical font-18"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <i class="mdi mdi-pencil me-1"></i> Editar
                                </a>
                                <a href="javascript:void(0);" class="dropdown-item text-danger">
                                    <i class="mdi mdi-delete me-1"></i> Remover
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
