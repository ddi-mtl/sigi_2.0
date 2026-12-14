@php
use Carbon\Carbon;
@endphp

@extends('coordenador.layouts.coordenador')
@section('content')
<!-- Start Content-->
<div class="container-fluid">
@include('modals.add_kpi')         
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">KPI</li>
                    </ol>
                </div>
                <h4 class="page-title">Resultados KPI</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-xl-12">
          

                    <div class="tab-content">
                        <div class="tab-pane show active" id="bordered-tabs-preview">
                        <div class="card">
                <div class="card-body">
                <div class="dropdown">
                        <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            @foreach($actuals as $actual)
                            {{$actual->ano}}
                            @endforeach
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            @foreach($anos as $ano)
                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('tecnico_avaliacaos') }}">
                                @csrf
                                <input type="hidden" name="ano" value="{{$ano->ano}}">
                                <button type="submit" class="btn link">{{$ano->ano}}</button>
                            </form>
                            @endforeach
                        </div>
                    </div>
                            <ul class="nav nav-tabs nav-bordered mb-3">
                                @foreach($meses as $mes)
                                <li class="nav-item">
                                    <a href="#home{{$mes->id}}" data-bs-toggle="tab" aria-expanded="{{ $mes->status == 'current' ? 'true' : 'false' }}" class="nav-link {{ $mes->status == 'current' ? 'active' : '' }}">
                                        <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                        <span class="d-none d-md-block">{{$mes->mes}}</span>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                            </div> <!-- end card-body-->
            </div> <!-- end card-->
                            <div class="tab-content">
                            @include('modals.add_indicador')
                                @foreach($meses as $mes)
                                <div class="tab-pane {{ $mes->status == 'current' ? 'show active' : '' }}" id="home{{$mes->id}}">
                                  
                                <div class="row">

<!-- Right Sidebar -->
<div class="col-12">
    <div class="card">
        <div class="card-body">
       
            <!-- Left sidebar -->
            <div class="page-aside-left">

                <div class="btn-group d-block mb-2">
                    <button type="button" class="btn btn-primary" aria-haspopup="true" aria-expanded="false" data-bs-toggle="modal" data-bs-target="#add_indicador"><i class="mdi mdi-plus"></i> Novo Indicador </button>
                </div>
                <div class="email-menu-list mt-6">
                    <a href="#" class="list-group-item border-0"><i class="mdi mdi-folder-outline font-18 align-middle me-2"></i>Indicadores ({{$indicadores->count()}})</a>
                    <hr>
                    @foreach($direccaos as $direccao)
                    <a href="#" class="list-group-item border-0"><i class="mdi mdi-google-drive font-18 align-middle me-2"></i>
                    
                    @if($direccao->sigla=='DCO')
                    DMN
                    @else
                    {{$direccao->sigla}}
                    @endif
                </a>

                    @endforeach
                    @foreach($deps as $dep)
                    <a href="#" class="list-group-item border-0"><i class="mdi mdi-google-drive font-18 align-middle me-2"></i>
                    
                    @if($dep->sigla=='UAQ')
                    DSQ
                    @else
                    {{$dep->sigla}}
                    @endif
                </a>

                    @endforeach
                   
                   
                </div>

                <div class="mt-5">
                    <h4><span class="badge rounded-pill p-1 px-2 badge-secondary-lighten">FREE</span></h4>
                    <h6 class="text-uppercase mt-3">Storage</h6>
                    <div class="progress my-2 progress-sm">
                        <div class="progress-bar progress-lg bg-success" role="progressbar" style="width: 46%" aria-valuenow="46" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="text-muted font-12 mb-0">7.02 GB (46%) of 15 GB used</p>
                </div>

            </div>
            <!-- End Left sidebar -->

            <div class="page-aside-right">

                <div class="d-flex justify-content-between align-items-center">
                    <div class="app-search">
                        <form>
                            <div class="mb-2 position-relative">
                                <input type="text" class="form-control" placeholder="Search files...">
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
                   
                    <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#task-detail-modal">new kpi</a>

                    <div class="row mx-n1 g-0">
                        
                    @foreach($kpis as $kpi)
    @php
        // Use Carbon to extract the month from the KPI date
        $kpiMonth = \Carbon\Carbon::parse($kpi->data)->format('m');
    @endphp

    @if($mes->id == $kpiMonth)
        <div class="col-xxl-3 col-lg-6">
            <div class="card m-1 shadow-none border">
                <div class="p-2">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-light text-secondary rounded">
                                    <i class="mdi mdi-file-pdf-outline font-16"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col ps-0">
    <a href="{{ route('info_kpi', ['id' => $kpi->id]) }}" class="text-muted fw-bold">{{$kpi->descricao}}</a>
    
    <p>Status: {{ number_format($kpi->percentual_conclusao, 2) }} %</p>
    
    @php
        $progressColor = 'bg-primary';
        if ($kpi->percentual_conclusao == 100) {
            $progressColor = 'bg-success';
        } elseif ($kpi->percentual_conclusao < 25) {
            $progressColor = 'bg-danger';
        } elseif ($kpi->percentual_conclusao < 50) {
            $progressColor = 'bg-warning';
        }
    @endphp

    <div class="progress my-2 progress-sm">
        <div class="progress-bar progress-lg {{ $progressColor }}" role="progressbar" style="width: {{ number_format($kpi->percentual_conclusao, 2) }}%" aria-valuenow="{{ number_format($kpi->percentual_conclusao, 2) }}" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
</div>

                    </div> <!-- end row -->
                </div> <!-- end .p-2-->
            </div> <!-- end col -->
        </div> <!-- end col-->
    @endif
@endforeach

                    </div> <!-- end row-->
                </div> <!-- end .mt-3-->


                <div class="mt-3">
                    <h5 class="mb-3">Indicadores</h5>

                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Indicador</th>
                                    <th class="border-0">Direcção</th>
                                    <th class="border-0">Departamento</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($indicadores as $indicador)
                                <tr>
                                    <td>
                                        <span class="ms-2 fw-semibold"><a href="javascript: void(0);" class="text-reset">{{$indicador->indicador}}</a></span>
                                    </td>
                                    <td>@foreach($direccaos as $direccao)
                                                                    @if($direccao->id == $indicador->direccao)
                                                                    {{$direccao->sigla}}
                                                                    @endif
                                                                    @endforeach
                                                                </td>

                                    <td>@foreach($departamentos as $departamento)
                                                                    @if($departamento->id == $indicador->departamento)
                                                                    {{$departamento->sigla}}
                                                                    @endif
                                                                    @endforeach
                                                                </td>
                                   
                                    <td>
                                        <form method="GET" action="{{ route('edit_indicador', ['id' => $indicador->id]) }}">
                                        <button type="submit" class="btn btn-link p-0" style="border: none; background: none;">
    @if($indicador->status == 'open')
        <div>
            <input type="checkbox" id="switch1" checked data-switch="primary">
            <label for="switch1" data-on-label="On" data-off-label="Off" class="mb-0 d-block"></label>
        </div>
    @else
        <div>
            <input type="checkbox" id="switch3" data-switch="primary">
            <label for="switch3" data-on-label="On" data-off-label="Off" class="mb-0 d-block"></label>
        </div>
    @endif
</button>

                                        </form>
    
       
  
</td>

                                </tr>
                                @endforeach
                               
                                
                                

                            </tbody>
                        </table>

                    </div>

                </div> <!-- end .mt-3-->
                

            </div> 
            <!-- end inbox-rightbar-->
        </div>
        <!-- end card-body -->
        <div class="clearfix"></div>
    </div> <!-- end card-box -->

</div> <!-- end Col -->
</div><!-- End row -->
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                
        </div> <!-- end col-->
    </div> <!-- end row-->
</div> <!-- container -->
@endsection
