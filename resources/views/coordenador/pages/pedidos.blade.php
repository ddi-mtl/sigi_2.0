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
                <h4 class="page-title">Pedidos de Solicitação de Transporte</h4>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    

                <ul class="nav nav-tabs nav-bordered mb-3">
    @foreach($meses as $mes)
    <form method="GET" action="{{ route('pedidos', ['month' => $mes->mes]) }}">
         
          
            
            <li>
                
                    @if($actual->id == $mes->id)
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();" class="nav-link active">{{ $mes->mes }}</a>
                    @else
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();" class="nav-link">{{ $mes->mes }}</a>
                    @endif
               
            </li>
        </form>
    @endforeach
</ul>

<div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        
                                        <ul class="nav nav-tabs nav-bordered mb-3">
                                            <li class="nav-item">
                                                <a href="#navbar-rejeitadas" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                                    Rejeitadas ({{$pedidos->where('progress',0)->count()}})
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#navbar-aprovadas" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                                    Aprovadas ({{$pedidos->where('progress',100)->count()}})
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#navbar-pendentes" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                                    Pendentes ({{$pedidos->where('progress',50)->count()}})
                                                </a>
                                            </li>
                                        </ul> <!-- end nav-->
                                        <div class="tab-content">
    <div class="tab-pane" id="navbar-rejeitadas">
        <div class="table-responsive-sm">
            <table class="table table-centered mb-0">
            <thead class="table-dark">
                    <tr>
                    <th>Nº</th>
                        <th>Solicitante</th>
                        <th>Depart</th>
                        <th>Horário Partida</th>
                        <th>Horário Regresso</th>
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
                    @endphp
                    @foreach($pedidos as $pedido)
                        @if($pedido->progress == 0)
                            @include('modals.transporte_info')
                            <tr data-bs-toggle="modal" data-bs-target="#transporte_info{{$pedido->id}}" style="cursor:pointer">
                                <td>{{ $counter }}</td>
                                @foreach($colaboradores as $colaborador)
                                        @if($colaborador->id == $pedido->solicitante)
                                            @php
                                                $nameParts = explode(' ', $colaborador->name);
                                                $firstName = $nameParts[0] ?? '';
                                                $lastName = end($nameParts) ?? '';
                                            @endphp
                                            <td>{{ $firstName }} {{ $lastName }}</td>
                                        @endif
                                    @endforeach
                                
                                    @foreach($departamentos as $departamento)
                                    @if($departamento->id == $pedido->departamento)
                                    <td> {{$departamento->sigla}}</td>
                                    @endif
                                    @endforeach
                                <td>{{ date('Y-m-d (H:i)', strtotime($pedido->partida)) }}</td>
                                <td>{{ date('Y-m-d (H:i)', strtotime($pedido->chegada)) }}</td>
                                <td>{{ $etinerarios->where('pedido', $pedido->id)->count() }}</td>
                                <td>{{ $passageiros->where('pedido', $pedido->id)->count() }}</td>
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
                                
                                <td>Não Atribuido</td>
                                <td><i class="mdi mdi-circle text-danger"></i> Negado</td>
                                <td>
                                    <i class="mdi mdi-dots-vertical"></i>
                                </td>
                            </tr>
                            @php $counter++ @endphp
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane" id="navbar-aprovadas">
        <div class="table-responsive-sm">
            <table class="table table-centered mb-0">
            <thead class="table-dark">
                    <tr>
                    <th>Nº</th>
                        <th>Solicitante</th>
                        <th>Depart</th>
                        <th>Horário Partida</th>
                        <th>Horário Regresso</th>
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
                    @endphp
                    @foreach($pedidos as $pedido)
                        @if($pedido->progress == 100)
                            @include('modals.transporte_info')
                            <tr data-bs-toggle="modal" data-bs-target="#transporte_info{{$pedido->id}}" style="cursor:pointer">
                                <td>{{ $counter }}</td>
                                @foreach($colaboradores as $colaborador)
                                        @if($colaborador->id == $pedido->solicitante)
                                            @php
                                                $nameParts = explode(' ', $colaborador->name);
                                                $firstName = $nameParts[0] ?? '';
                                                $lastName = end($nameParts) ?? '';
                                            @endphp
                                            <td>{{ $firstName }} {{ $lastName }}</td>
                                        @endif
                                    @endforeach
                                
                                    @foreach($departamentos as $departamento)
                                    @if($departamento->id == $pedido->departamento)
                                    <td> {{$departamento->sigla}}</td>
                                    @endif
                                    @endforeach
                                <td>{{ date('Y-m-d (H:i)', strtotime($pedido->partida)) }}</td>
                                <td>{{ date('Y-m-d (H:i)', strtotime($pedido->chegada)) }}</td>
                                <td>{{ $etinerarios->where('pedido', $pedido->id)->count() }}</td>
                                <td>{{ $passageiros->where('pedido', $pedido->id)->count() }}</td>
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
                                @foreach($viaturas as $viatura)
                                @if($viatura->id == $pedido->viatura)
                               
                                <td>{{$viatura->marca}}  {{$viatura->modelo}}</td>
                                @endif
                                @endforeach
                                
                                <td><i class="mdi mdi-circle text-success"></i> Aprovado</td>
                                <td>
                                    <i class="mdi mdi-dots-vertical"></i>
                                </td>
                            </tr>
                            @php $counter++ @endphp
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane show active" id="navbar-pendentes">
        <div class="table-responsive-sm">
            <table class="table table-centered mb-0">
                <thead class="table-dark">
                    <tr>
                    <th>Nº</th>
                        <th>Solicitante</th>
                        <th>Depart</th>
                        <th>Horário Partida</th>
                        <th>Horário Regresso</th>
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
                    @endphp
                    @foreach($pedidos as $pedido)
                        @if($pedido->progress > 0 && $pedido->progress < 50)
                            @include('modals.transporte_action')
                            <tr data-bs-toggle="modal" data-bs-target="#transporte_action{{$pedido->id}}" style="cursor:pointer">
                                <td>{{ $counter }}</td>
                                @foreach($colaboradores as $colaborador)
                                        @if($colaborador->id == $pedido->solicitante)
                                            @php
                                                $nameParts = explode(' ', $colaborador->name);
                                                $firstName = $nameParts[0] ?? '';
                                                $lastName = end($nameParts) ?? '';
                                            @endphp
                                            <td>{{ $firstName }} {{ $lastName }}</td>
                                        @endif
                                    @endforeach
                                
                                    @foreach($departamentos as $departamento)
                                    @if($departamento->id == $pedido->departamento)
                                    <td> {{$departamento->sigla}}</td>
                                    @endif
                                    @endforeach
                                
                                <td>{{ date('m-d (H:i)', strtotime($pedido->partida)) }}</td>
                                <td>{{ date('m-d (H:i)', strtotime($pedido->chegada)) }}</td>
                                <td>{{ $etinerarios->where('pedido', $pedido->id)->count() }}</td>
                                <td>{{ $passageiros->where('pedido', $pedido->id)->count() }}</td>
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
                                <td>Não Atribuido</td>
                                <td><i class="mdi mdi-circle text-warning"></i> Pendente</td>
                                <td>
                                    <i class="mdi mdi-dots-vertical"></i>
                                </td>
                            </tr>
                            @php $counter++ @endphp
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

                                    </div> <!-- end card-body -->
                                </div> <!-- end card-->
                            </div> <!-- end col -->

                        </div>
                        <!-- end row -->


                   
            </div>
        </div>
    </div>
</div>
</div>
@endsection


