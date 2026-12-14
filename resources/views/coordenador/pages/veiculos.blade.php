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
                <form class="d-flex">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-light" id="dash-daterange">
                        <span class="input-group-text bg-primary border-primary text-white">
                            <i class="mdi mdi-calendar-range font-13"></i>
                        </span>
                    </div>
                    <a href="javascript: void(0);" class="btn btn-primary ms-2">
                        <i class="mdi mdi-autorenew"></i>
                    </a>
                </form>
            </div>
            <h4 class="page-title">Veiculos</h4>
        </div>
    </div>
</div>
<!-- end page title -->
@include('modals.veiculo')
<a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#veiculo">Adicionar Veiculo</a>
<br><br>

<div class="row">
    <div class="col-xl-3 col-lg-3">
        <div class="card tilebox-one">
            <div class="card-body">
            <i class="mdi mdi-truck-fast font-18"></i>
                <h6 class="text-uppercase mt-0">Todos Veiculos</h6>
                <h2 class="my-2" id="active-users-count">{{$viaturas->count()}}</h2>
                
            </div> <!-- end card-body-->
        </div>
        
        <!--end card-->

       
        <!--end card-->

    </div> <!-- end col -->
    <div class="col-xl-3 col-lg-3">
        <div class="card tilebox-one">
            <div class="card-body">
            <i class="mdi mdi-truck-fast font-18"></i>
                <h6 class="text-uppercase mt-0">Veiculos Activo</h6>
                <h2 class="my-2" id="active-users-count">{{$viaturas->where('status','open')->count()}}</h2>
                
            </div> <!-- end card-body-->
        </div>
        
        <!--end card-->

       
        <!--end card-->

    </div> <!-- end col -->
    <div class="col-xl-3 col-lg-3">
        <div class="card tilebox-one">
            <div class="card-body">
            <i class="mdi mdi-truck-fast font-18"></i>
                <h6 class="text-uppercase mt-0">Veiculos Em Manuntenção</h6>
                <h2 class="my-2" id="active-users-count">{{$viaturas->where('status','!=','open')->count()}}</h2>
                
            </div> <!-- end card-body-->
        </div>
        
        <!--end card-->

       
        <!--end card-->

    </div> <!-- end col -->

</div>
<div class="row">
  

    @foreach($viaturas as $viatura)
    @include('modals.veiculo_edit')
    <div class="col-xl-3 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="dropdown float-end">
                    <a href="#" class="dropdown-toggle arrow-none card-drop p-0" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="mdi mdi-dots-vertical"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#veiculo_edit{{$viatura->id}}">Editar</a>
                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('delete.veiculo') }}" enctype="multipart/form-data">
                            @csrf  
                            <input type="hidden" name="viatura" value="{{$viatura->id}}">
                            <input type="hidden" name="solicitacao" value="{{$pedidos->whereIn('veiculo',$viatura->id)->where('status','open')->count()}}">
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </div>
                </div>
                <h4 class="header-title">{{$viatura->marca}} {{$viatura->modelo}}</h4>
               

                <div id="views-min" class="apex-charts mt-2" data-colors="#0acf97"> <span>{{$viatura->matricula}}</span></div>

                <div class="table-responsive mt-3">
                    <table class="table table-sm mb-0 font-13">
                        <thead>
                            <tr>
                                <th>Capacidade</th>
                                <th>Solicitações</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{$viatura->capacidade}}</td>
                                <td>{{$pedidos->where('viatura',$viatura->id)->count()}}</td>
                               
                                @if($viatura->status == 'open')
                                <td class="badge bg-success">OK</td>
                                @else
                                <td class="badge bg-warning">Resivão</td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col-->
    @endforeach

  


</div>
<!-- end row -->


</div>
<!-- container -->
@endsection


