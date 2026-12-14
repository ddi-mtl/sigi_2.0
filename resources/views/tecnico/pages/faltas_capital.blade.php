@extends('tecnico.layouts.tecnico')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h4 class="page-title">Justificativos de Faltas</h4>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <!-- Dropdown para selecionar ano -->
                    <div class="dropdown mb-3">
                        <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown">
                            {{ $actuals->ano ?? 'Ano não especificado' }}
                        </a>
                        <div class="dropdown-menu">
                            @foreach($anos as $ano)
                                <a class="dropdown-item" href="{{ route('faltas.capital', ['ano' => $ano->id]) }}">
                                    {{ $ano->ano }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Abas -->
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#faltas_visadas" data-bs-toggle="tab" class="nav-link">
                                Faltas Visadas ({{ $faltas->where('progress', '>', 75)->count() }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#faltas_nao_visadas" data-bs-toggle="tab" class="nav-link active">
                                Faltas Não Visadas ({{ $faltas->where('progress', '<', 100)->count() }})
                            </a>
                        </li>
                    </ul>

                    <!-- Conteúdo das abas -->
                    <div class="tab-content">
                        <!-- Faltas Visadas -->
                        <div class="tab-pane" id="faltas_visadas">
                            <div class="row">
                                @forelse($faltas->where('progress', '>', 75) as $falta)
                                    <div class="col-md-4 col-xxl-3">
                                        <div class="card d-block">
                                            <div class="card-body">
                                                @php
                                                    $user = $colaboradores->firstWhere('id', $falta->colaborador);
                                                @endphp
                                                <h4>{{ $user->name ?? 'Colaborador não encontrado' }}</h4>
                                                <p>{{ \Carbon\Carbon::parse($falta->inicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($falta->fim)->format('d/m/Y') }}</p>
                                                <p><i class="mdi mdi-comment-multiple-outline text-muted"></i> <b>{{ $anexos->where('falta', $falta->id)->count() }}</b> Anexos</p>
                                                <a href="#" class="btn btn-primary btn-sm mt-2">Detalhes</a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">Nenhuma falta visada encontrada.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Faltas Não Visadas -->
                        <div class="tab-pane active" id="faltas_nao_visadas">
                            <div class="row">
                                @forelse($faltas->where('progress', '<', 100) as $falta)
                                    <div class="col-md-4 col-xxl-3">
                                        <div class="card d-block">
                                            <div class="card-body">
                                                @php
                                                    $user = $colaboradores->firstWhere('id', $falta->colaborador);
                                                @endphp
                                                <h4>{{ $user->name ?? 'Colaborador não encontrado' }}</h4>
                                                <p>{{ \Carbon\Carbon::parse($falta->inicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($falta->fim)->format('d/m/Y') }}</p>
                                                <p><i class="mdi mdi-comment-multiple-outline text-muted"></i> <b>{{ $anexos->where('falta', $falta->id)->count() }}</b> Anexos</p>
                                                <p class="mb-2 fw-bold">Progresso de Aprovação<span class="float-end">{{$solicitacaos->progress}} %</span></p>
                                                <div class="text-end">
                                                @if($solicitacaos?->progress != 100)
    <button type="submit" class="btn btn-primary btn-sm">
        A aguardar parecer do 
        @if($solicitacaos?->progress == 20)
            Coordenador
        @elseif($solicitacaos?->progress == 40)
            Chefe de Departamento
        @elseif($solicitacaos?->progress == 50)
            Diretor
        @else
            Indefinido
        @endif
    </button>
@endif

                                                        </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">Nenhuma falta não visada encontrada.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
