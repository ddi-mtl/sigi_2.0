@extends('tecnico.layouts.tecnico')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Férias</li>
                    </ol>
                </div>
                <h4 class="page-title">Solicitaçõesss de Férias</h4>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                        <div class="dropdown">
            <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                {{ $ano }} <!-- Mostra o ano selecionado -->
            </a>

            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                @foreach($anos as $item)
                    <a class="dropdown-item" href="{{ route('capital.ferias', ['ano' => $item->ano]) }}">
                        {{ $item->ano }}
                    </a>
                @endforeach
            </div>
        </div>

                    
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#home1" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Rejeitadas({{ $solicitacaos->where('progress','==',0)->count()}})</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#home2" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Aprovadas ({{ $solicitacaos->where('progress','==',100)->count()}})</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#home3" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Novas Solicitações ({{ $solicitacaos->where('progress','>',0)->where('progress','<',100)->count()}})</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                    <div class="tab-pane show" id="home1">
                            <div class="row">
                                @foreach($solicitacaos as $solicitacao)
                                    @if($solicitacao->progress == 0)
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradores as $user)
                                                        @if($solicitacao->colaborador == $user->id)
                                                            <h4 class="mt-0"><a href="#" class="text-title">{{$user->name}}</a></h4>
                                                        @endif
                                                    @endforeach
                                                   
                                                    <p class="mb-3">
                                                        <span class="pe-2 text-nowrap">
                                                            <i>total de dias:</i>
                                                            @php
                                                            
                                                            $dataInicial = Carbon\Carbon::parse($solicitacao->inicio);
                                                            $dataFinal = Carbon\Carbon::parse($solicitacao->fim);
                                                            
                                                            $diasUteis = 0;
                                                            while ($dataInicial->lte($dataFinal)) {
                                                                if ($dataInicial->dayOfWeek != 6 && $dataInicial->dayOfWeek != 0) {
                                                                    $diasUteis++;
                                                                }
                                                                $dataInicial->addDay();
                                                            }
                                                        @endphp
                                                        {{ $diasUteis }}
                                                        </span>
                                                    </p>
                                                    
                                                    <p class="mb-3">
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Início:</i>
                                                            <b>{{$solicitacao->inicio}}</b>
                                                        </span>
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Fim:</i>
                                                            <b>{{$solicitacao->fim}}</b>
                                                        </span>
                                                    </p>

                                                  
                                                    
                                                    <p class="mb-2">
                                                        &ldquo;
                                                        {{$solicitacao->motivo}}
                                                        &rdquo;

                                                    </p>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane show" id="home2">
                            <div class="row">
                                @foreach($solicitacaos as $solicitacao)
                                    @if($solicitacao->progress == 100)
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradores as $user)
                                                        @if($solicitacao->colaborador == $user->id)
                                                            <h4 class="mt-0"><a href="#" class="text-title">{{$user->name}}</a></h4>
                                                        @endif
                                                    @endforeach
                                                    @if($ano >= 2025)

                                                        <div class="text-end">
                                                            <button type="submit" class="btn btn-warning btn-sm">
                                                                
                                                                    @php 
                                                                    
                                                                        $actual = $actuals->where('colaborador', $solicitacao->colaborador)->pluck('dias')->first();
                                                                    @endphp

                                                                    @if($actual == 22)
                                                                        Férias referentes ao ano de {{ $ano - 1 }}
                                                                    @endif
                                                                
                                                            </button>
                                                        </div>
                                                        @endif
                                                    
                                                  
                                                    
                                                   
                                                    
                                                    <p class="mb-3">
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Início:</i>
                                                            <b>{{$solicitacao->inicio}}</b>
                                                        </span>
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Fim:</i>
                                                            <b>{{$solicitacao->fim}}</b>
                                                        </span>
                                                        <p class="mb-3">
                                                        <span class="pe-2 text-nowrap">
                                                            <i>total de dias:</i>
                                                            @php
                                                            
                                                            $dataInicial = Carbon\Carbon::parse($solicitacao->inicio);
                                                            $dataFinal = Carbon\Carbon::parse($solicitacao->fim);
                                                            
                                                            $diasUteis = 0;
                                                            while ($dataInicial->lte($dataFinal)) {
                                                                if ($dataInicial->dayOfWeek != 6 && $dataInicial->dayOfWeek != 0) {
                                                                    $diasUteis++;
                                                                }
                                                                $dataInicial->addDay();
                                                            }
                                                        @endphp
                                                        {{ $diasUteis }}
                                                        </span>
                                                    </p>
                                                    </p>

                                                   
                                                    
                                                    <p class="mb-2">
                                                        &ldquo;
                                                        {{$solicitacao->motivo}}
                                                        &rdquo;

                                                    </p>
                                                    
                                                    <p class="mb-2 fw-bold">Progresso de Aprovação<span class="float-end">{{$solicitacao->progress}} %</span></p>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane show active" id="home3">
                            <div class="row">
                                @foreach($solicitacaos as $solicitacao)
                                    @if($solicitacao->progress > 0 && $solicitacao->progress < 100)
                                   
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradores as $user)
                                                        @if($solicitacao->colaborador == $user->id)
                                                            <h4 class="mt-0"><a href="#" class="text-title">{{$user->name}}</a></h4>
                                                        @endif
                                                    @endforeach
                                                    @if($ano >= 2025)

                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-warning btn-sm">
                                                            
                                                                @php 
                                                                   
                                                                    $actual = $actuals->where('colaborador', $solicitacao->colaborador)->pluck('dias')->first();
                                                                @endphp

                                                                @if($actual == 22)
                                                                    Férias referentes ao ano de {{ $ano - 1 }}
                                                                @endif
                                                            
                                                        </button>
                                                    </div>
                                                    @endif
                                                    <br>

                                                    
                                                 
                                                    
                                                    <p class="mb-3">
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Início:</i>
                                                            <b>{{$solicitacao->inicio}}</b>
                                                        </span>
                                                        <span class="pe-2 text-nowrap">
                                                            <i>Fim:</i>
                                                            <b>{{$solicitacao->fim}}</b>
                                                        </span><br>
                                                        <span class="pe-2 text-nowrap">
                                                            <i>total de dias:</i>
                                                            @php
                                                            
                                                            $dataInicial = Carbon\Carbon::parse($solicitacao->inicio);
                                                            $dataFinal = Carbon\Carbon::parse($solicitacao->fim);
                                                            
                                                            $diasUteis = 0;
                                                            while ($dataInicial->lte($dataFinal)) {
                                                                if ($dataInicial->dayOfWeek != 6 && $dataInicial->dayOfWeek != 0) {
                                                                    $diasUteis++;
                                                                }
                                                                $dataInicial->addDay();
                                                            }
                                                        @endphp
                                                        {{ $diasUteis }}
                                                        </span>
                                                    </p>
                                                    <p class="mb-2 text-primary">
                                                        
                                                    {{$solicitacao->motivo}}
                                                        

                                                    </p>
                                                    
                                                    <p class="mb-2 fw-bold">Progresso de Aprovação<span class="float-end">{{$solicitacao->progress}} %</span></p>
                                                    
                                                    <div class="text-end">
                                                               <button type="submit" class="btn btn-primary btn-sm">A aguardar autorização do
                                                                @if($solicitacao->progress == 20)
                                                                Coordenador
                                                                @elseif($solicitacao->progress==40)
                                                                Chefe de Departamento
                                                                @else 
                                                                Director
                                                                @endif
                                                            </button>
                                                        </div>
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
