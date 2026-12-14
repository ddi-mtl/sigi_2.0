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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Transportes</li>
                    </ol>
                </div>
                <h4 class="page-title">Solicitação de Transporte</h4>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted font-14">
                        Nota.: Os Pedidos mais recentes encontram-se sempre acima
                    </p>

                    <ul class="nav nav-tabs nav-bordered mb-3">
                        @foreach($meses as $mes)
                            <li class="nav-item">
                                @if($mes->status == 'current')
                                    <a href="#table-head-{{$mes->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                @else
                                    <a href="#table-head-{{$mes->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                @endif
                                {{$mes->mes}}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        @include('modals.transporte')
                        <a href="" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#transporte">Nova Solicitação</a>
                        <br><br>
                        @foreach($meses as $mes)
                            @if($mes->status == 'current')
                                <div class="tab-pane show active" id="table-head-{{$mes->id}}">
                            @else
                                <div class="tab-pane" id="table-head-{{$mes->id}}">
                            @endif

                            <div class="table-responsive-sm">
                                <table class="table table-centered mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Nº</th>
                                            <th>Data de Partida</th>
                                            <th>Data de Regresso</th>
                                            <th>Etinerários</th>
                                            <th>Passageiros</th>
                                            <th>Motorista</th>
                                            <th>Veiculo</th>
                                            <th>Status</th>
                                            <th></th>
                                          
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @php
                                    $counter = 1;
                                    $pedidos = $pedidos->reverse(); // Reverse the order of $pedidos
                                    @endphp
                                        @foreach($pedidos as $pedido)
                                            @if($pedido->mes == $mes->id)
                                            @include('modals.transporte_info')
                                            @if($pedido->progress <= 25)
                                            @include('modals.transporte_edit_etinerario')
                                            @include('modals.transporte_edit_passageiro')
                                            @include('modals.transporte_edit')
                                            @endif
                                            
                                                <tr data-bs-toggle="modal" data-bs-target="#transporte_info{{$pedido->id}}" style="cursor:pointer">
                                                    <td>{{ $counter }}</td>
                                                    <td>{{ date('Y-m-d (H:i)', strtotime($pedido->partida)) }}</td>
                                                    <td>{{ date('Y-m-d (H:i)', strtotime($pedido->chegada)) }}</td>
                                                    <td data-bs-toggle="modal" data-bs-target="#transporte_edit_etinerario{{$pedido->id}}" style="cursor:pointer">{{ $etinerarios->where('pedido', $pedido->id)->count() }}</td>
                                                    <td data-bs-toggle="modal" data-bs-target="#transporte_edit_passageiro{{$pedido->id}}" style="cursor:pointer">{{ $passageiros->where('pedido', $pedido->id)->count() }}</td>
                                                    @if($pedido->motorista == 0)
                                                    <td>"Por Definir"</td>
                                                    @else

                                                    @foreach($colaboradores as $colaborador)
                                                        @if($colaborador->id == $pedido->motorista)
                                                            @php
                                                                $nameParts = explode(' ', $colaborador->name);
                                                                $firstName = $nameParts[0] ?? '';
                                                                $lastName = end($nameParts) ?? '';
                                                            @endphp
                                                            <td>{{ $firstName }} {{ $lastName }}</td>
                                                        @endif
                                                    @endforeach

                                                    @endif
                                                    
                                                    <td>
                                                        @if($pedido->viatura == 0)
                                                        Ainda Não Definido
                                                        @else
                                                        @foreach($viaturas as $viatura)
                                                        @if($viatura->id == $pedido->viatura)
                                                        {{$viatura->marca}} {{$viatura->modelo}}
                                                        @endif
                                                        @endforeach
                                                        @endif
                                                    </td>
                                                    @if($pedido->progress == 0)
                                                        <td><i class="mdi mdi-circle text-danger"></i> Negado</td>
                                                    @elseif($pedido->progress < 100)
                                                        <td><i class="mdi mdi-circle text-warning"></i> Pendente</td>
                                                    @else
                                                        <td><i class="mdi mdi-circle text-success"></i> Aprovado</td>
                                                    @endif
                                                    @php $counter++ @endphp
                                                   
                                                   
                                                    <td data-bs-toggle="modal" data-bs-target="#transporte_edit{{$pedido->id}}" style="cursor:pointer">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                    </td>
                                                </tr>
                                              
                                                
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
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


