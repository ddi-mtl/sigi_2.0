@extends('director.layouts.director')
@section('content')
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
                <h4 class="page-title">Avaliações</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="dropdown mb-3">
        <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            @foreach($actuals as $actual)
                {{$actual->ano}}
            @endforeach
        </a>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
            @foreach($anos as $ano)
                <form method="POST" action="{{ route('avaliacao_directorr') }}">
                    @csrf
                    <input type="hidden" name="ano" value="{{$ano->ano}}">
                    <button type="submit" class="dropdown-item">{{$ano->ano}}</button>
                </form>
            @endforeach
        </div>
    </div>

    <ul class="nav nav-tabs nav-bordered mb-3">
        @foreach($trimestres as $index => $trimestre)
            <li class="nav-item">
                <a href="#trim{{$trimestre->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link {{ $trimestre->status == 'open' ? 'active' : '' }}">
                    <span>{{ $index + 1 }}º Trimestre</span>
                </a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach($trimestres as $index => $trimestre)
            <div class="tab-pane {{ $trimestre->status == 'open' ? 'active show' : '' }}" id="trim{{$trimestre->id}}">
                <div class="row">
                    @php
                        $meusOrdenados = $meus->map(function($meu) use ($colaboradores) {
                            $meu->usuario = $colaboradores->firstWhere('id', $meu->colaborador);
                            return $meu;
                        })->sortBy(function($meu) {
                            return $meu->usuario ? $meu->usuario->name : '';
                        });
                    @endphp

                    @foreach($meusOrdenados as $meu)
                        @php $colaborador = $meu->usuario; @endphp
                        @if($colaborador)
                            <div class="col-md-4 col-xxl-3">
                                <div class="card d-block" style="width: 250px; font-size: 0.9rem;">
                                    <img style="width: 60px; height: 60px;" class="card-img-top" src="{{ asset('assets/images/users/' . $colaborador->avatar) }}" alt="Imagem do colaborador">

                                    <div class="card-img-overlay">
                                        @if ($provas->where('trimestre', $trimestre->id)->where('colaborador', $colaborador->id)->count() == 0)
                                            <div class="badge bg-danger text-light p-1" style="float:right">Não Submetida</div>
                                        @else
                                            @if ($resultados->where('trimestre', $trimestre->id)->where('colaborador', $colaborador->id)->count() == 0)
                                                <form style="float:right" method="POST" action="{{ route('revisao_director') }}">
                                                    @csrf
                                                    <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                                    <button class="btn btn-link p-0" type="submit">
                                                        <div class="badge bg-success text-light p-1">Em Curso</div>
                                                    </button>
                                                </form>
                                            @else
                                                <form style="float:right" method="POST" action="{{ route('director.reavalia') }}">
                                                    @csrf
                                                    <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                                    <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        Reavaliar
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>

                                    <div class="card-body position-relative" style="padding: 10px;">
                                        <h5 class="mt-0">
                                            <a href="#" class="text-title">{{ $colaborador->name }}</a>
                                        </h5>
                                        <p class="mb-2" style="font-size: 0.8rem;">
                                            <span class="pe-2 text-nowrap">
                                                <i class="uil-clipboard-notes"></i>
                                                <b>{{ $objectos->where('colaborador', $colaborador->id)->where('trimestre', $trimestre->id)->count() }}</b> Objectivos
                                            </span><br>
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-format-list-bulleted-type"></i>
                                                <b>{{ $tarefas->where('colaborador', $colaborador->id)->where('trimestre', $trimestre->id)->count() }}</b> Tarefas
                                            </span>
                                        </p>

                                        @if ($resultados->where('colaborador', $colaborador->id)->where('trimestre', $trimestre->id)->count() > 0)
                                            @foreach ($resultados as $resultado)
                                                @if ($resultado->colaborador == $colaborador->id && $resultado->trimestre == $trimestre->id)
                                                    <p class="mb-2 fw-bold" style="font-size: 0.9rem;">Média Final <span class="float-end">{{ $resultado->media }} %</span></p>
                                                    <div class="progress progress-sm">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{ $resultado->media }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $resultado->media }}%;"></div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div> <!-- end card-body -->
                                </div> <!-- end card -->
                            </div> <!-- end col -->
                        @endif
                    @endforeach
                </div> <!-- end row -->
            </div> <!-- end tab-pane -->
        @endforeach
    </div> <!-- end tab-content -->
</div> <!-- container -->
@endsection