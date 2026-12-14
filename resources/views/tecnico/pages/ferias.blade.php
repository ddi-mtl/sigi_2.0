@extends('tecnico.layouts.tecnico')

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

        <button type="button" class="btn btn-info mb-2 me-1" id="ferias-restantes" data-dias="{{ $agendas ?->dias ?? 0 }}">
            Tens {{$agendas ?->dias ?? 0 }} dias e {{ $agendas ?->dias ?? 0 }} horas de Férias
        </button>
        @if($sobras-> dias > 0) 
        <button 
    type="button" 
    class="btn btn-warning mb-2 me-1" 
    id="ferias-restantes" 
    data-dias="{{ $sobras->dias }}">
    
        Tens {{ $sobras->dias }} dias de Férias Restantes do Ano Passado
   
</button>
        
        @endif
       
       


        <div class="row">
            <div class="col-xxl-7 col-xl-7">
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
                                                @if($feria->progress == 20)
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
                                                    <b>{{ $diasUteis -1 }}</b>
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

            <div class="col-xxl-5 col-xl-5">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Colegas em Férias</h5>
            
                        @php
                            use Carbon\Carbon;
            
                            // Lista de feriados
                            $feriados = [
                                '2024-12-25', // Natal
                                '2025-01-01', // Ano Novo
                            ];
            
                            // Função para calcular os dias úteis excluindo feriados e finais de semana
                            function calcularDiasRestantes($fim, $feriados) {
                                $hoje = Carbon::today();
                                $dataFim = Carbon::parse($fim);
                                $diasRestantes = 0;
            
                                while ($hoje <= $dataFim) {
                                    // Verifica se não é sábado, domingo ou feriado
                                    if (!$hoje->isWeekend() && !in_array($hoje->format('Y-m-d'), $feriados)) {
                                        $diasRestantes++;
                                    }
                                    $hoje->addDay(); // Incrementa um dia
                                }
            
                                return $diasRestantes - 1; // Subtraímos 1 porque o dia final não conta
                            }
                        @endphp
            
                        <!-- Tabela -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Nome</th>
                                        <th>Faltam</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($colegas as $colega)
                                        @foreach($feriasColegas as $feriasColega)
                                            @if($colega->id == $feriasColega->colaborador)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset('assets/images/users/' . $colega->avatar) }}" class="avatar-sm rounded me-2" alt="Avatar">
                                                            <span>{{ $colega->name }}</span>
                                                           
                                                        </div>
                                                        <span><strong>Data de Retorno: {{ $feriasColega->fim }}</strong></span>
                                                    </td>
                                                    <td>
                                                        {{ (new \Carbon\Carbon($feriasColega->inicio))->diffInWeekdays(new \Carbon\Carbon($feriasColega->fim)) + 1 }} dias
                                                    </td>


                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
            
                    </div>
                </div>
            </div>
            
        </div>
    </div>
@endsection
