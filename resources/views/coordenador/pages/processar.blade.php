@extends('coordenador.layouts.coordenador')
@section('content')
<div class="container-fluid">
@include('modals.add_recibo') 

     <!-- start page title -->
     <div class="row">
        
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                                            <li class="breadcrumb-item active">Recibos</li>
                                        </ol>
                                    </div>
                                    <h4 class="page-title">Recibos de Salario
                            </div>
                        </div>     
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <!-- Page title and breadcrumb -->
                <!-- ... Your existing code ... -->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <!-- ... Your existing code ... -->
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
                                        <span class="d-none d-md-block">{{$mes->mes}}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="tab-content">
                                @foreach($meses as $mes)
                                   

                                    @if($mes->status == 'current')
                                        <div class="tab-pane show active" id="home{{$mes->id}}">
                                       
                                        <a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#add_recibo"> Enviar Recibo</a>                                           
                                    @else
                                        <div class="tab-pane" id="home{{$mes->id}}">
                                    @endif
                                  
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-centered w-100 dt-responsive nowrap" id="products-datatable">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Colaborador</th>
                                                                    <th>Email</th>
                                                                    <th>Estado do Recibo</th>
                                                                    <th style="width: 85px;">Opções</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($colaboradores as $colaborador)
                                                                    <tr>
                                                                        <td>{{$colaborador->name}}</td>
                                                                        <td>{{$colaborador->email}}</td>
                                                                       
                                                                        @if($recibos->where('colaborador', $colaborador->id)->where('mes', $mes->id)->count() > 0)
    @php
    $recibo = $recibos->first(function ($item) use ($colaborador, $mes) {
        return $item->colaborador == $colaborador->id && $item->mes == $mes->id;
    });
    @endphp

    @if ($recibo)
        @include('modals.edit_recibo')
        <td class="table-action">
            @if($recibo->status == 'enviado')
                <span class="badge bg-primary">Enviado</span>
            @else
                <span class="badge bg-success">Assinado</span>
            @endif
        </td>
    @endif
@else
    <td>
        <span class="badge bg-warning">Não Enviado</span>
    </td>
@endif  
                                                                   @php
$matchingRecibo = $recibos->first(function ($item) use ($colaborador, $mes) {
    return $item->colaborador == $colaborador->id && $item->mes == $mes->id;
});
@endphp

@if ($matchingRecibo)
    @include('modals.edit_recibo')
    @include('modals.recibo')
    <td class="table-action">
        <a href="javascript:void(0);" class="action-icon" data-bs-toggle="modal" data-bs-target="#recibo{{ $matchingRecibo->id }}">
            <i class="mdi mdi-eye"></i>
        </a>
        <a href="#" class="action-icon" data-bs-toggle="modal" data-bs-target="#edit_recibo{{ $matchingRecibo->id }}">
            <i class="mdi mdi-square-edit-outline"></i>
        </a>
    </td>
@else
    <td class="table-action">
        <a href="javascript:void(0);" class="action-icon"> <i class="mdi mdi-eye"></i></a>
        <a href="#" class="action-icon"> <i class="mdi mdi-square-edit-outline"></i></a>
    </td>
@endif

                                                                       
                                                                  
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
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
</div>
@endsection
