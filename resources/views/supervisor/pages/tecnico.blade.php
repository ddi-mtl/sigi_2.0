@extends('supervisor.layouts.supervisor')

@section('content')
<!-- Start Content-->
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
                <h4 class="page-title">Resumo de Avaliações</h4>
            </div>
        </div>
    </div>

    <!-- end page title -->

    <!-- Filtros Melhorados -->
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="cardsedfdfdfd">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <!-- Dropdown de Ano -->
                        <div class="dropdown">
                            <a class="btn btn-primary dropdown-toggle d-flex align-items-center" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-calendar me-2"></i>
                                <span>
                                    {{ $anoSelecionado ?? ($actuals->first()->ano ?? date('Y')) }}
                                </span>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                @forelse($anos as $ano)
                                <form method="POST" action="{{ route('geral.tecnicoss', ['trimestre' => $trim]) }}" class="dropdown-item p-0">
                                    @csrf
                                    <input type="hidden" name="ano" value="{{ $ano->ano }}">
                                    <button type="submit" class="dropdown-item {{ ($anoSelecionado ?? null) == $ano->ano ? 'active' : '' }}">
                                        {{ $ano->ano }}
                                    </button>
                                </form>
                                @empty
                                <span class="dropdown-item text-muted">Nenhum ano disponível</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Botões de Trimestre -->
                        @php $totalTrimestres = $trimestres->count(); @endphp
                        <div class="btn-group" role="group">
                            @foreach($trimestres as $index => $trimestre)
                                <a href="{{ route('geral.tecnicos', ['trimestre' => $trimestre->id]) }}" 
                                   class="btn {{ $trim == $trimestre->id ? 'btn-primary' : 'btn-outline-secondary' }}">
                                    {{ $index + 1 }}º Trimestre
                                </a>
                            @endforeach
                        </div>
                        <br>

                        <a href="{{ route('obj.automatico', ['trimestre' => $trim]) }}" 
                           class="btn btn-primary ms-auto">
                            <i class="mdi mdi-task me-1"></i>
                            Preencher OBj. Autmático
                        </a>

                        <a href="{{ route('balanco.mensal', ['trimestre' => $trim]) }}" 
                           class="btn btn-info ms-auto">
                            <i class="mdi mdi-file-pdf-box me-1"></i>
                            Relatório Trimestral
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards dos Colaboradores -->
    <div class="row">
        @foreach($colaboradores as $colaborador)
            @php
                $temProva = $provas->where('colaborador', $colaborador->id)->count() > 0;
                $temResultado = $resultados->where('colaborador', $colaborador->id)->count() > 0;
                $resultado = $resultados->firstWhere('colaborador', $colaborador->id);
                $objectivosColaborador = $objectos->where('colaborador', $colaborador->id);
                $tarefasColaborador = $tarefas->where('colaborador', $colaborador->id);
            @endphp
            
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-card">
                    <!-- Header com status -->
                    <div class="card-header bg-transparent border-0 pt-3">
                        @if(!$temProva)
                            <span class="badge bg-danger float-end px-3 py-2">
                                <i class="mdi mdi-close-circle me-1"></i>Não Submetida
                            </span>
                        @elseif(!$temResultado)
                            <span class="badge bg-warning text-dark float-end px-3 py-2">
                                <i class="mdi mdi-clock-outline me-1"></i>Em Curso
                            </span>
                        @else
                            <span class="badge bg-success float-end px-3 py-2">
                                <i class="mdi mdi-check-circle me-1"></i>Concluída
                            </span>
                        @endif
                    </div>

                    <!-- Corpo do card -->
                    <div class="card-body pt-0 text-center">
                        <!-- Avatar -->
                        <div class="avatar-xl mx-auto mb-3">
                            <img src="{{ asset('assets/images/users/' . ($colaborador->avatar ?? 'avatar-default.jpg')) }}" 
                                 alt="{{ $colaborador->name }}" 
                                 class="rounded-circle img-thumbnail border-3" 
                                 style="width: 90px; height: 90px; object-fit: cover;">
                        </div>

                        <!-- Nome -->
                        <h5 class="mb-1">
                            <a href="{{ route('resumo.mensal', ['trimestre' => $trim, 'colaborador' => $colaborador->id]) }}" 
                               class="text-dark text-decoration-none hover-primary">
                                {{ $colaborador->name }}
                            </a>
                        </h5>

                        <!-- Estatísticas com botões modais -->
                        <div class="d-flex justify-content-center gap-4 my-3">
                            <!-- Objectivos - ABRE MODAL -->
                            <div class="text-center" style="cursor: pointer;" 
                                 data-bs-toggle="modal" 
                                 data-bs-target="#modalObjectivos-{{ $colaborador->id }}">
                                <div class="fw-bold fs-5 text-primary">{{ $objectivosColaborador->count() }}</div>
                                <small class="text-muted">Objectivos</small>
                            </div>

                            <!-- Tarefas - ABRE MODAL -->
                            <div class="text-center" style="cursor: pointer;" 
                                 data-bs-toggle="modal" 
                                 data-bs-target="#modalTarefas-{{ $colaborador->id }}">
                                <div class="fw-bold fs-5 text-success">{{ $tarefasColaborador->count() }}</div>
                                <small class="text-muted">Tarefas</small>
                            </div>
                        </div>

                        <!-- Resultado e barra de progresso -->
                        @if($resultado)
                            <div class="mt-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Média Final</span>
                                    <span class="fw-bold text-{{ $resultado->media >= 70 ? 'success' : ($resultado->media >= 50 ? 'warning' : 'danger') }}">
                                        {{ number_format($resultado->media, 1) }}%
                                    </span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $resultado->media >= 70 ? 'success' : ($resultado->media >= 50 ? 'warning' : 'danger') }}" 
                                         role="progressbar" 
                                         style="width: {{ $resultado->media }}%"
                                         aria-valuenow="{{ $resultado->media }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Ações -->
                        <div class="mt-4 d-flex justify-content-center gap-2">
                            @if($temResultado)
                                <form method="POST" action="{{ route('super.rever') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                    <input type="hidden" name="trimestre" value="{{ $trim }}">
                                    <button type="submit" class="btn btn-primary btn-sm" title="Rever Avaliação">
                                        <i class="mdi mdi-clipboard-text-search-outline me-1"></i>Rever
                                    </button>
                                </form>
                            @elseif($temProva)
                                <form method="POST" action="{{ route('revisao_director') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                    <button type="submit" class="btn btn-warning btn-sm" title="Em Curso">
                                        <i class="mdi mdi-clock-outline me-1"></i>Em Curso
                                    </button>
                                </form>
                            @endif

                            @if(!$temResultado)
                                <form method="POST" action="{{ route('resolve.tecnico') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                    <input type="hidden" name="trimestre" value="{{ $trim }}">
                                    <button type="submit" class="btn btn-outline-warning btn-sm" title="Reportar Problema">
                                        <i class="mdi mdi-flag">Admin</i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== MODAL DE OBJECTIVOS ==================== -->
            <div class="modal fade" id="modalObjectivos-{{ $colaborador->id }}" tabindex="-1" aria-labelledby="modalObjectivosLabel-{{ $colaborador->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="modalObjectivosLabel-{{ $colaborador->id }}">
                                <i class="mdi mdi-target me-2"></i>
                                Objectivos de {{ $colaborador->name }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        </div>
                        <div class="modal-body">
                            @php
                                $objectivosAgrupados = $objectivosColaborador->groupBy('objectivo');
                            @endphp

                            @forelse($objectivosAgrupados as $objectivoId => $itens)
                                @php
                                    $objectivo = $objectivos->firstWhere('id', $objectivoId);

                                @endphp
                                <div class="card mb-3 border-left-primary">
                                    <div class="card-header bg-light">
                                        <strong class="text-primary">
                                            <i class="mdi mdi-format-list-bulleted me-1"></i>
                                            {{ $objectivo->objectivo ?? 'Objectivo #' . $objectivoId }}
                                        </strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th width="60%">Descrição</th>
                                                        <th width="15%">Meta</th>
                                                        <th width="10%">Realizado</th>
                                                        <th width="10%">%</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($itens as $index => $item)
                                                        @php
                                                            $percentual = $item->meta > 0 ? round(($item->realizado / $item->meta) * 100) : 0;
                                                            $cor = $percentual >= 100 ? 'success' : ($percentual >= 70 ? 'warning' : 'danger');
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $item->descricao ?? 'Sem descrição' }}</td>
                                                            <td class="text-end">{{ number_format($item->meta, 0, ',', '.') }}</td>
                                                            <td class="text-end">{{ number_format($item->realizado, 0, ',', '.') }}</td>
                                                            <td>
                                                                <span class="badge bg-{{ $cor }}">
                                                                    {{ $percentual }}%
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr class="table-active">
                                                        <td colspan="2" class="text-end fw-bold">Total/Média:</td>
                                                        <td class="text-end fw-bold">
                                                            {{ number_format($itens->sum('meta'), 0, ',', '.') }}
                                                        </td>
                                                        <td class="text-end fw-bold">
                                                            {{ number_format($itens->sum('realizado'), 0, ',', '.') }}
                                                        </td>
                                                        <td>
                                                            @php
                                                                $totalMeta = $itens->sum('meta');
                                                                $totalRealizado = $itens->sum('realizado');
                                                                $mediaPercentual = $totalMeta > 0 ? round(($totalRealizado / $totalMeta) * 100) : 0;
                                                                $corMedia = $mediaPercentual >= 100 ? 'success' : ($mediaPercentual >= 70 ? 'warning' : 'danger');
                                                            @endphp
                                                            <span class="badge bg-{{ $corMedia }}">
                                                                {{ $mediaPercentual }}%
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-info text-center">
                                    <i class="mdi mdi-information-outline fs-1 d-block mb-2"></i>
                                    <p class="mb-0">Nenhum objectivo registado para este colaborador no trimestre selecionado.</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="mdi mdi-close me-1"></i>Fechar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== MODAL DE TAREFAS ==================== -->
            <div class="modal fade" id="modalTarefas-{{ $colaborador->id }}" tabindex="-1" aria-labelledby="modalTarefasLabel-{{ $colaborador->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" id="modalTarefasLabel-{{ $colaborador->id }}">
                                <i class="mdi mdi-clipboard-list me-2"></i>
                                Tarefas de {{ $colaborador->name }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        </div>
                        <div class="modal-body">
                            @forelse($tarefasColaborador as $index => $tarefa)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <div class="me-3">
                                                @if($tarefa->status == 'concluida')
                                                    <i class="mdi mdi-check-circle text-success fs-3"></i>
                                                @elseif($tarefa->status == 'em_andamento')
                                                    <i class="mdi mdi-progress-clock text-warning fs-3"></i>
                                                @else
                                                    <i class="mdi mdi-clock-outline text-secondary fs-3"></i>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ $tarefa->tarefa ?? $tarefa->descricao ?? 'Tarefa #' . ($index + 1) }}</h6>
                                                <p class="mb-1 text-muted small">{{ $tarefa->descricao ?? '' }}</p>
                                                <div class="d-flex flex-wrap gap-3 mt-2">
                                                    <span class="badge bg-{{ $tarefa->status == 'concluida' ? 'success' : ($tarefa->status == 'em_andamento' ? 'warning' : 'secondary') }}">
                                                        <i class="mdi mdi-flag me-1"></i>{{ ucfirst($tarefa->status ?? 'Pendente') }}
                                                    </span>
                                                    @if($tarefa->data_limite)
                                                        <span class="badge bg-info">
                                                            <i class="mdi mdi-calendar me-1"></i>Prazo: {{ \Carbon\Carbon::parse($tarefa->data_limite)->format('d/m/Y') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-info text-center">
                                    <i class="mdi mdi-information-outline fs-1 d-block mb-2"></i>
                                    <p class="mb-0">Nenhuma tarefa registada para este colaborador no trimestre selecionado.</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="mdi mdi-close me-1"></i>Fechar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div> <!-- container -->

<style>
/* Estilos adicionais para melhorar a interface */
.hover-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    border-color: #3b82f6;
}

.hover-primary:hover {
    color: #3b82f6 !important;
}

.progress {
    background-color: #e9ecef;
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
    transition: width 0.6s ease;
}

.card {
    border-radius: 12px;
    overflow: hidden;
}

.btn-group .btn {
    padding: 0.5rem 1.2rem;
}

/* Estilo para borda esquerda no modal */
.border-left-primary {
    border-left: 4px solid #3b82f6 !important;
}

/* Cursor pointer para estatísticas clicáveis */
.d-flex.justify-content-center.gap-4 .text-center {
    cursor: pointer;
    transition: all 0.2s ease;
    padding: 8px 12px;
    border-radius: 8px;
}

.d-flex.justify-content-center.gap-4 .text-center:hover {
    background-color: #f0f0f0;
    transform: scale(1.05);
}

/* Responsividade */
@media (max-width: 768px) {
    .d-flex.flex-wrap.align-items-center.gap-2 {
        flex-direction: column;
        align-items: stretch !important;
    }
    
    .btn-group {
        flex-wrap: wrap;
    }
    
    .ms-auto {
        margin-left: 0 !important;
        margin-top: 0.5rem;
    }
}
</style>

<!-- Scripts para Bootstrap 5 (certifique-se que o Bootstrap JS está carregado) -->
<script>
    // Garantir que os modais do Bootstrap funcionem corretamente
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar todos os modais
        var modals = document.querySelectorAll('.modal');
        modals.forEach(function(modal) {
            new bootstrap.Modal(modal);
        });
    });
</script>

@endsection