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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Avaliações</li>
                    </ol>
                </div>
                <h4 class="page-title">Justificativos de Faltas</h4>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-12">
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
                                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('coordenador.solicitacaos') }}">
                                    @csrf
                                    <input type="hidden" name="ano" value="{{$ano->id}}">
                                    <button type="submit" class="btn link">{{$ano->ano}}</button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                    
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#home1" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Faltas Visadas({{ $faltas->where('progress','>',25)->count()}})</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#home2" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Faltas Não Visadas ({{ $faltas->where('progress','=',25)->count()}})</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                    <div class="tab-pane show" id="home1">
                            <div class="row">
                                @foreach($faltas as $falta)
                              
                                    @if($falta->progress > 25)
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradoress as $user)
                                                        @if($falta->colaborador == $user->id)
                                                            <h4 class="mt-0"><a href="#" class="text-title">{{$user->name}}</a></h4>
                                                        @endif
                                                    @endforeach
                                                   
                                                   
        <p>
        @php
    $inicio = Carbon::parse($falta->inicio);
    $fim = Carbon::parse($falta->fim);
    $diffInHours = $fim->diffInHours($inicio);
    $diffInDays = $fim->diffInDays($inicio);
@endphp

{{ $inicio->format('d/m/Y') }} | {{ $fim->format('d/m/Y') }}
<br>

@php
    if ($diffInHours >= 8) {
        $formattedDiff = $diffInDays . ' Dias & ' . ($diffInHours % 24) . ' Horas';
    } else {
        $formattedDiff = 'Meio Periodo';
    }
@endphp

P. Ausência: {{ $formattedDiff }}

        </p>
       

        <p class="mb-0" style="cursor:pointer">
            <span class="text-nowrap mb-2 d-inline-block">
                <i class="mdi mdi-comment-multiple-outline text-muted"></i>
                <b>{{$anexos->where('falta',$falta->id)->count()}}</b> Anexos
            </span>
        </p>

                                                    <p class="mb-2 text-primary">
                                                        
                                                     
                                                    <h5 class="mt-2 mb-2">
            <a href="#" data-bs-toggle="modal" data-bs-target="#task-detail-modal" class="text-body">
                {{ Illuminate\Support\Str::words($falta->motivo, 3, ' ...') }}
            </a>
        </h5>
                                                            
                                                        

                                                    </p>
                                                    
                                                   
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                      
                        <div class="tab-pane show active" id="home2">
                            <div class="row">
                                @foreach($faltas as $falta)
                                @include('coordenador.modals.justificativos_preview') 
                                    @if($falta->progress == 25)
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradoress as $user)
                                                        @if($falta->colaborador == $user->id)
                                                            <h4 class="mt-0"><a href="#" class="text-title">{{$user->name}}</a></h4>
                                                        @endif
                                                    @endforeach
                                                    
                           
                                                    
                                                    <h5 class="mt-2 mb-2">
            <a href="#" data-bs-toggle="modal" data-bs-target="#task-detail-modal" class="text-body">
                {{ Illuminate\Support\Str::words($falta->motivo, 3, ' ...') }}
            </a>
        </h5>

        <p>
        @php
    $inicio = Carbon::parse($falta->inicio);
    $fim = Carbon::parse($falta->fim);
    $diffInHours = $fim->diffInHours($inicio);
    $diffInDays = $fim->diffInDays($inicio);
@endphp

{{ $inicio->format('d/m/Y') }} | {{ $fim->format('d/m/Y') }}
<br>

@php
    if ($diffInHours >= 8) {
        $formattedDiff = $diffInDays . ' Dias & ' . ($diffInHours % 24) . ' Horas';
    } else {
        $formattedDiff = 'Meio Periodo';
    }
@endphp

P. Ausência: {{ $formattedDiff }}

        </p>
       

        <p class="mb-0" data-bs-toggle="modal" data-bs-target="#justificativos_preview{{$falta->id}}" style="cursor:pointer">
            <span class="text-nowrap mb-2 d-inline-block">
                <i class="mdi mdi-comment-multiple-outline text-muted"></i>
                <b>{{$anexos->where('falta',$falta->id)->count()}}</b> Anexos
            </span>
        </p>
        <form method="POST" class="requires-validation" name="event-form" id="form-event" novalidate action="{{ route('coordenador.visar.justificativo') }}" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="falta" value="{{ htmlspecialchars($falta->id, ENT_QUOTES, 'UTF-8') }}">

                       
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm">Visar <i class="mdi mdi-send me-1"></i></button>
                        </div>
                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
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
