@extends('supervisor.layouts.supervisor')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Avaliações</li>
                    </ol>
                </div>
                <h4 class="page-title">Recibos de Salários</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="dropdown">
                        <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            @foreach($actuals as $actual)
                            {{$actual->ano}}
                            @endforeach
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            @foreach($anos as $ano)
                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate=""
                                action="{{ route('recibo.ano') }}">
                                @csrf
                                <input type="hidden" name="ano" value="{{$ano->id}}">
                                @foreach($currents as $current)
                                <input type="hidden" name="mes" value="{{$current->id}}">
                                @endforeach
                                <button type="submit" class="btn link">{{$ano->ano}}</button>
                            </form>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane show active" id="bordered-tabs-preview">
                        <style>
    /* Custom CSS to reduce the size of the buttons */
    .nav-inline {
        display: flex;
        list-style: none;
        padding: 0;
    }

    .nav-inline .nav-item {
        flex: 1;
    }

    .nav-inline .nav-link {
        padding: 0.2rem 0.5rem; /* Adjust the padding as needed */
        font-size: 12px; /* Adjust the font size as needed */
    }
</style>
<style>
    /* Custom CSS to reduce the button size */
    .nav-tabs {
        font-size: 12px; /* Adjust the font size as needed */
    }

    .nav-tabs .nav-item {
        margin-right: 2px; /* Adjust the margin as needed */
    }

    .nav-tabs .nav-link {
        padding: 0.2rem 0.5rem; /* Adjust the padding as needed */
    }
</style>
                        <ul class="nav nav-tabs nav-bordered mb-3">
    @php
    $displayedMonths = []; // To keep track of displayed months
    @endphp
    @foreach($meses as $mese)
        @if (!in_array($mese->mes, $displayedMonths))
            @php
            $isActiveMonth = $currents->contains('id', $mese->id);
            $displayedMonths[] = $mese->mes; // Mark the month as displayed
            @endphp
            <li class="nav-item">
                <a href="#home" data-bs-toggle="tab" aria-expanded="{{ $isActiveMonth ? 'true' : 'false' }}" class="nav-link {{ $isActiveMonth ? 'active' : '' }}">
                   
                    <span class="d-none d-md-block"></span>
                </a>
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('recibo.mes') }}" enctype="multipart/form-data"> 
                    @csrf
                    <input type="hidden" name="mes" value="{{$mese->id}}">
                    @foreach($actuals as $actual)
                          
                            <input type="hidden" name="ano" value="{{$actual->id}}">
                    @endforeach
                    <button type="submit" class="nav-link">
                        <a aria-expanded="{{ $isActiveMonth ? 'true' : 'false' }}" class="nav-link">
                            <i class="mdi mdi-homef-variant d-md-none d-block">{{ $mese->mes }}</i>
                            <span class="d-none d-md-block">{{ $mese->mes }}</span>
                        </a>
                    </button>
                </form>
            </li>
        @endif
    @endforeach
</ul>


                            <div class="tab-content">
                                <div class="tab-pane show active" id="home">
                                    <div class="table-responsive">
                                        <table class="table table-centered w-100 dt-responsive nowrap" id="products-datatable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="all" style="width: 20px;display:none">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="customCheck1">
                                                            <label class="form-check-label" for="customCheck1">&nbsp;</label>
                                                        </div>
                                                    </th>
                                                    <th>Colaborador</th>
                                                    <th>Email</th>
                                                    <th>Extensão</th>
                                                    <th>Departamento</th>
                                                    <th>Estado do Recibo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($colaboradores as $colaborador)
                                                <tr>
                                                    <td style="display: none">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="customCheck2">
                                                            <label class="form-check-label" for="customCheck2">&nbsp;</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <img src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="user-image" alt="contact-img" title="contact-img" class="rounded me-3" width="48" height="48">
                                                        <p class="m-0 d-inline-block align-middle font-16">
                                                            <a data-bs-toggle="modal" data-bs-target="#info_colaborador{{ $colaborador->id }}" href="apps-ecommerce-products-details.html" class="text-body">{{ $colaborador->name }}</a>
                                                        </p>
                                                        @include('supervisor.modals.info_colaborador')
                                                    </td>
                                                    <td>
                                                        {{ $colaborador->email }}
                                                    </td>
                                                    <td>
                                                        000
                                                    </td>
                                                    <td>
                                                        Não definido
                                                    </td>
                                                    <td>
                                                        @if($recibos->where('colaborador',$colaborador->id)->count() > 0)
                                                        @foreach($recibos as $recibo)
                                                         @if($recibo->colaborador == $colaborador->id)
                                                         @include('supervisor.modals.update_recibo')   
                                                         <span style="cursor:pointer" class="badge bg-warning" data-bs-toggle="modal" data-bs-target="#update_recibo{{$recibo->id}}">{{$recibo->status}}</span>
                                                         @endif
                                                        @endforeach
                                                        
                                                        @else
                                                        @include('supervisor.modals.add_recibo')     
                                                        <span style="cursor:pointer;" class="badge bg-primary" data-bs-toggle="modal" data-bs-target="#add_recibo{{$colaborador->id}}"><i class="mdi mdi-plus-circle me-2"></i>Enviar Recibo</span>
                                                        
                    
                                                        @endif
                                                    </td>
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
            </div>
        </div>
    </div>
</div>
@endsection
