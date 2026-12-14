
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
                <h4 class="page-title">Solicitações de Férias</h4>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="dropdown">
                        <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            @foreach($anos as $ano)
                                {{$ano->ano}}
                            @endforeach
                        </a>
                        
                    </div>
                    
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#home1" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                <span class="d-none d-md-block">Rejeitadas({{ $solicitacaos->where('status','=','rh')->where('progress','!=',100)->count()}})</span>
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
                                <span class="d-none d-md-block">Novas Solicitações ({{ $solicitacaos->where('status','=','director')->count()}})</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                    <div class="tab-pane show" id="home1">
                            <div class="row">
                                @foreach($solicitacaos as $solicitacao)
                                    @if($solicitacao->progress == 75 && $solicitacao->status == 'rh')
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradoress as $user)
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

                                                    <p class="mb-2 text-primary">
                                                        
                                                        @php
                                                            $string=$solicitacao->motivo;
                                                            $array = explode('|', $string);
                                                            echo $array[0];
                                                        @endphp
                                                        

                                                    </p>
                                                    
                                                    <p class="mb-2">
                                                        &ldquo;
                                                        @php
                                                            $string=$solicitacao->motivo;
                                                            $array = explode('|', $string);
                                                            echo $array[1];
                                                        @endphp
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
                                                    @foreach($colaboradoress as $user)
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
                                                    <p class="mb-2 text-primary">
                                                        
                                                        @php
                                                            $string=$solicitacao->motivo;
                                                            $array = explode('|', $string);
                                                            echo $array[0];
                                                        @endphp
                                                        

                                                    </p>
                                                    
                                                    <p class="mb-2">
                                                        &ldquo;
                                                        @php
                                                            $string=$solicitacao->motivo;
                                                            $array = explode('|', $string);
                                                            echo $array[1];
                                                        @endphp
                                                        &rdquo;

                                                    </p>
                                                    
                                                    <p class="mb-2 fw-bold">Progresso de Aprovação<span class="float-end">{{$solicitacao->progress}} %</span></p>
                                                    <div class="progress progress-sm">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{$solicitacao->progress}}" aria-valuemin="0" aria-valuemax="100" style="width: {{$solicitacao->progress}}%;"></div>
                                                    </div>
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
                                    @if($solicitacao->status == 'director' && $solicitcao->progress == 75)
                                   
                                        <div class="col-md-4 col-xxl-3">
                                            <div class="card d-block">
                                                <div class="card-body position-relative">
                                                    @foreach($colaboradoress as $user)
                                                        @if($solicitacao->colaborador == $user->id)
                                                            <h4 class="mt-0"><a href="#" class="text-title">{{$user->name}}</a></h4>
                                                        @endif
                                                    @endforeach
                                                    <form method="POST" class="requires-validation" name="event-form" id="form-event" novalidate action="{{ route('rh.parecer') }}" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="solicitacao" value="{{ htmlspecialchars($solicitacao->id, ENT_QUOTES, 'UTF-8') }}">
                                                         
                                                        <div class="text-end">
                                                               <button type="submit" class="btn btn-primary btn-sm">Autorizar</button>
                                                        </div>
                                                     </form>
                                                    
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
                                                    <p class="mb-2 text-primary">
                                                        
                                                        @php
                                                            $string=$solicitacao->motivo;
                                                            $array = explode('|', $string);
                                                            echo $array[0];
                                                        @endphp
                                                        

                                                    </p>
                                                    
                                                    <p class="mb-2 fw-bold">Progresso de Aprovação<span class="float-end">{{$solicitacao->progress}} %</span></p>
                                                    <div class="progress progress-sm">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{$solicitacao->progress}}" aria-valuemin="0" aria-valuemax="100" style="width: {{$solicitacao->progress}}%;"></div>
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
