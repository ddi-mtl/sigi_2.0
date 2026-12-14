@php
use Carbon\Carbon;
date_default_timezone_set('Africa/Luanda');

$now = Carbon::now('Africa/Luanda'); // hora actual do servidor

/**
* 🔧 Função auxiliar para verificar se um evento está a decorrer neste momento
*/
function eventoEmAndamento($reuniao, $now) {
try {
// Tenta o formato com "T" (ISO)
$inicio = Carbon::createFromFormat('Y-m-d\TH:i',$reuniao->data_inicio, 'Africa/Luanda');
$fim = Carbon::createFromFormat('Y-m-d\TH:i', $reuniao->data_fim, 'Africa/Luanda');
} catch (\Exception $e) {
// Caso o formato seja "Y-m-d H:i:s" ou outro
$inicio = Carbon::parse($reuniao->data_inicio, 'Africa/Luanda');
$fim = Carbon::parse($reuniao->data_fim, 'Africa/Luanda');
}

// Normaliza para a mesma timezone antes de comparar
$inicio->setTimezone('Africa/Luanda');
$fim->setTimezone('Africa/Luanda');
$now->setTimezone('Africa/Luanda');

// Comparação exata de horário
return $now->betweenIncluded($inicio, $fim);
}


// 🔹 Salas atualmente ocupadas
$salasOcupadas = collect();

foreach ($eventos as $evento) {
$reuniao = $reunioes->where('id', $evento->reuniao)->last();

if ($reuniao && eventoEmAndamento($reuniao, $now)) {
$salasOcupadas->push($evento->sala);
}
}

$salasOcupadas = $salasOcupadas->unique();

$totalSalas = $salas->count();
$ocupadas = $salasOcupadas->count();
$disponiveis = $totalSalas - $ocupadas;

@endphp


@extends('tecnico.layouts.tecnico')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Salas</li>
                    </ol>
                </div>
                <h4 class="page-title">Gestão de Salas</h4>
            </div>
        </div>
    </div>

    <div class="mb-3 text">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSalaModal">
            <i class="mdi mdi-plus"></i> Adicionar Sala
        </button>
    </div>

    <!-- Cards de Resumo -->
    <div class="row">
        <div class="col-md-4">
            <div class="card text-bg-primary shadow">
                <div class="card-body text-center">
                    <h4>Total de Salas</h4>
                    <h2>{{ $totalSalas }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-bg-danger shadow">
                <div class="card-body text-center">
                    <h4>Ocupadas</h4>
                    <h2>{{ $ocupadas }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-bg-success shadow">
                <div class="card-body text-center">
                    <h4>Disponíveis</h4>
                    <h2>{{ $disponiveis }}</h2>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <!-- Lista de Salas -->
    <div class="row">
        @include('modals.add_meeting')
        <h4 class="page-title">
            <a href="" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#eventoModal">
                <i class="mdi mdi-calendar-plus"></i> Agendar Reunião
            </a>
        </h4>
        @foreach($salas as $sala)
        @include('modals.info_sala')
        @include('modals.add_evento')

        @php
        // Obtem todos os eventos da sala
        $eventosSala = $eventos->where('sala', $sala->id);

        // Busca o último evento (mais recente) desta sala
        $ultimoEvento = $eventosSala->sortBy('data_inicio')->last();

        // Assume que a sala está livre
        $emUso = false;
        $reuniao = null;
        $colaborador = null;

        if ($ultimoEvento) {
        // Obtem a reunião associada ao evento
        $reuniao = $reunioes->where('id', $ultimoEvento->reuniao)->first();

        // Verifica se a reunião está em andamento
        if ($reuniao && eventoEmAndamento($reuniao, $now)) {
        $emUso = true;
        }

        // Obtem o anfitrião (organizador)
        if ($reuniao) {
        $colaborador = $colaboradores->where('id', $reuniao->anfitreao)->first();
        }
        }
        @endphp

        <div class="col-12 col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow {{ $emUso ? 'border-danger' : 'border-success' }}"
                data-inicio="{{ $reuniao ? \Carbon\Carbon::parse($reuniao->data_inicio)->toIso8601String() : '' }}"
                data-fim="{{ $reuniao ? \Carbon\Carbon::parse($reuniao->data_fim)->toIso8601String() : '' }}">

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mt-1 mb-0">{{ $sala->descricao }}</h5>
                        <span class="badge {{ $emUso ? 'bg-danger' : 'bg-success' }}">
                            {{ $emUso ? 'Ocupada' : 'Disponível' }}
                        </span>

                        <button class="btn btn-primary btn-sm px-2 py-1 float-end"
                            data-bs-toggle="modal"
                            data-bs-target="#agendaModal{{ $sala->id }}">
                            <i class="mdi mdi-information-outline"></i>
                        </button>
                    </div>

                    <p class="mt-2 mb-1"><i class="mdi mdi-seat"></i> Capacidade: {{ $sala->capacidade }}</p>
                    <p class="mb-1 d-flex justify-content-between align-items-center">
                        <span>
                            <i class="mdi mdi-map-marker"></i> Local: {{ $sala->localizacao }}
                        </span>

                        <a href="{{ route('detalhe', ['id' => $sala->id])}}"
                            class="btn btn-primary rounded-circle d-flex justify-content-center align-items-center"
                            style="width: 40px; height: 25px;">
                            <i class="mdi mdi-eye"></i>
                        </a>
                    </p>

                    <hr>

                    <br><br><br>
                    <p><strong>Eventos Agendados:</strong></p>

                    <ul class="list-unstyled">
                        @if($ultimoEvento && $reuniao)
                        <li>
                            <strong>{{ $ultimoEvento->evento }} ({{ $reuniao->titulo }})</strong><br>
                            <small>
                                {{ Carbon::parse($reuniao->data_inicio)->format('H:i') }} -
                                {{ Carbon::parse($reuniao->data_fim)->format('H:i') }}
                            </small><br>
                            <strong><small>Organizador: {{ $colaborador?->name ?? 'N/A' }}</small></strong>
                        </li>
                        @else
                        <li><em>Sem agendamentos</em></li>
                        @endif
                    </ul>

                    <!-- Debug -->
                    <p class="text-muted small fw-bold">Data atual: {{ $now->format('d-m-Y - H:i') }}</p>


                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown">
                            <i class="mdi mdi-dots-vertical font-18"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="javascript:void(0);" class="dropdown-item">
                                <i class="mdi mdi-pencil me-1"></i> Editar
                            </a>
                            <form action="{{ route('salas.destroy', $sala->id) }}" method="POST"
                                onsubmit="return confirm('Tens certeza que queres deletar esta sala?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="mdi mdi-delete me-1"></i> Remover
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @endforeach

    </div>

    <div class="d-flex justify-content-end pt-2">
        @if(isset($reuniao))
        <a href="{{ route('meeting', ['month' => date('m', strtotime($reuniao->data_inicio))]) }}" class="btn btn-secondary">
            Voltar
        </a>
        @endif
    </div>
</div>

<!-- Modal Adicionar Sala -->
<div class="modal fade" id="addSalaModal" tabindex="-1" aria-labelledby="addSalaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('salas.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addSalaModalLabel">Adicionar Nova Sala</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="codigo" class="form-label">Código</label>
                        <input type="text" name="codigo" id="codigo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <input type="text" name="descricao" id="descricao" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="capacidade" class="form-label">Capacidade</label>
                        <input type="number" name="capacidade" id="capacidade" class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="localizacao" class="form-label">Localização</label>
                        <input type="text" name="localizacao" id="localizacao" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        function atualizarStatusSalas() {
            const agora = new Date();

            let totalSalas = 0;
            let ocupadas = 0;
            let disponiveis = 0;

            document.querySelectorAll('.card.h-100').forEach(card => {
                totalSalas++;

                // procura as datas completas ISO embutidas no card
                const dataInicio = card.getAttribute('data-inicio');
                const dataFim = card.getAttribute('data-fim');

                if (dataInicio && dataFim) {
                    const inicio = new Date(dataInicio);
                    const fim = new Date(dataFim);

                    if (agora >= inicio && agora <= fim) {
                        ocupadas++;
                        card.querySelector('.badge').classList.remove('bg-success');
                        card.querySelector('.badge').classList.add('bg-danger');
                        card.querySelector('.badge').textContent = 'Ocupada';
                    } else {
                        disponiveis++;
                        card.querySelector('.badge').classList.remove('bg-danger');
                        card.querySelector('.badge').classList.add('bg-success');
                        card.querySelector('.badge').textContent = 'Disponível';
                    }
                } else {
                    disponiveis++;
                    card.querySelector('.badge').classList.remove('bg-danger');
                    card.querySelector('.badge').classList.add('bg-success');
                    card.querySelector('.badge').textContent = 'Disponível';
                }
            });

            // atualiza os cards de resumo
            document.querySelector('.card.text-bg-primary h2').textContent = totalSalas;
            document.querySelector('.card.text-bg-danger h2').textContent = ocupadas;
            document.querySelector('.card.text-bg-success h2').textContent = disponiveis;
        }

        // executa ao carregar
        atualizarStatusSalas();

        // atualiza a cada 60 segundos
        setInterval(atualizarStatusSalas, 60000);
    });
</script>


@endsection