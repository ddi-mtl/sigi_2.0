@extends('chefe.layouts.chefe')

@section('content')
    @include('modals.add_feria')

    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                            <li class="breadcrumb-item active">Solicitações de Férias</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Solicitações Férias</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#solicitar">Nova Solicitação</a><br><br>

        <button type="button" class="btn btn-info mb-2 me-1" id="ferias-restantes" data-dias="{{ $agendas->dias }}">
            Tens {{ $agendas->dias }} dias e {{ $agendas->horas }} horas de Férias
        </button>
        @if($sobras->dias > 0) 
        <button 
    type="button" 
    class="btn btn-warning mb-2 me-1" 
    id="ferias-restantes" 
    data-dias="{{ $sobras->dias }}">
    
        Tens {{ $sobras->dias }} dias de Férias Restantes do Ano Passado
   
</button>
        
        @endif

        <div class="row">
            <div class="col-xxl-8 col-xl-7">
                <!-- project card -->
                <div class="card d-block">
                    <div class="card-body">

                        <div class="clearfix"></div>

                        <div class="row">
                            @foreach ($ferias as $feria)
                                @include('modals.edit_feria')
                                @php
                                    $dataInicial = Carbon\Carbon::parse($feria->inicio);
                                    $dataFinal = Carbon\Carbon::parse($feria->fim);
                                    $diasUteis = 0;

                                    while ($dataInicial->lte($dataFinal)) {
                                        if ($dataInicial->dayOfWeek != 6 && $dataInicial->dayOfWeek != 0) {
                                            $diasUteis++;
                                        }
                                        $dataInicial->addDay();
                                    }

                                    $statusBadge = [
                                        0 => 'Solicitação Rejeitada',
                                        20 => 'Aguardando Coordenação',
                                        50 => 'Aguardando Parecer do Diretor',
                                        75 => 'Aguardando Parecer da Direção Geral',
                                    ];

                                    $badgeClass = ($feria->progress == 0)
                                        ? 'bg-danger'
                                        : (($feria->progress == 80)
                                            ? 'bg-info'
                                            : (($feria->progress == 100)
                                                ? 'bg-success'
                                                : 'bg-primary'));
                                @endphp

                                <div class="col-md-4 col-xxl-4">
                                    <div class="card d-block">
                                        <div class="card-img-overlay">
                                            <div class="badge {{ $badgeClass }} text-light p-1">
                                                {{ $statusBadge[$feria->progress] ?? 'Aprovado' }}
                                            </div>
                                        </div>

                                        <div class="card-body position-relative">
                                            <div class="dropdown float-end">
                                                <a href="#" class="dropdown-toggle arrow-none card-drop p-0" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </a>
                                                @if($feria->progress == 60)
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#edit_feria{{$feria->id}}" class="dropdown-item">Editar</a>
                                                        <a class="dropdown-item  text-danger" href="{{ route('delete.ferias', ['feria' => $feria->id]) }}">Eliminar</a>
                                                    </div>
                                                @endif
                                            </div>

                                            <h5 class="mt-0"><br><br></h5>

                                            <p class="mb-3">
                                                <span class="pe-2 text-nowrap">
                                                    <i>total de dias:</i>
                                                    <b>{{ $diasUteis }}</b>
                                                </span>
                                            </p>

                                            <p class="mb-3">
                                                <span class="pe-2 text-nowrap">
                                                    <i>Início:</i>
                                                    <b>{{ $feria->inicio }}</b>
                                                </span>
                                                <span class="pe-2 text-nowrap">
                                                    <i>Fim:</i>
                                                    <b>{{ $feria->fim }}</b>
                                                </span>
                                            </p>

                                            @if($feria->progress > 0 && $feria->progress < 100)
                                                <p class="mb-2 fw-bold">Progresso <span class="float-end">{{ $feria->progress }}%</span></p>
                                                <div class="progress progress-sm">
                                                    <div class="progress-bar" role="progressbar" aria-valuenow="{{ $feria->progress }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $feria->progress }}%;"></div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-xl-5">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Colegas em Férias</h5>

                        @foreach($colegas as $colega)
                            @foreach($feriasColegas as $feriasColega)
                                @if($colega->id == $feriasColega->colaborador)
                                    <div class="card mb-1 shadow-none">
                                        <div class="p-2">
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <img src="{{ asset('assets/images/users/' . $colega->avatar) }}" class="avatar-sm rounded" alt="file-image">
                                                </div>
                                                <div class="col ps-0">
                                                    <a href="javascript:void(0);" class="text-muted fw-bold">{{ $colega->name }}</a>
                                                    <p class="mb-0">Volta em: {{ $feriasColega->fim }}</p>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="javascript:void(0);" class="btn btn-link btn-lg text-muted">
                                                         {{(new \Carbon\Carbon($feriasColega->inicio))->diffInWeekdays(new \Carbon\Carbon($feriasColega->fim)) + 1}} dias 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
