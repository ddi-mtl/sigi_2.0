@php
use Carbon\Carbon;

@endphp
@extends('tecnico.layouts.tecnico')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Eventos</li>
                    </ol>
                </div>
                <h4 class="page-title">Gestão de Eventos </h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="page-title-box">
            <div class="page-title-right">
                <div class="app-search">
                    <form>
                        <div class="input-group">
                            @foreach($meses as $mes)
                            @if($mes->mes == $month)
                            <input type="text" class="form-control" value="{{$mes->mes}}" disabled>
                            @endif
                            @endforeach
                            <button class="input-group-text btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="uil uil-sort-amount-down"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                @foreach($meses as $mes)
                                <a href="{{ route('meeting', ['month' => $mes->mes]) }}" class="dropdown-item nav-link {{ $mes->status == 'current' ? 'active' : '' }}">
                                    {{$mes->mes}}
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <h4 class="page-title">
                <a href="" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#eventoModal">Novo Evento</a>
                <a href="{{ route('salas.dashboard') }}" class="btn btn-primary">Ver de Salas</a>
            </h4>
        </div>

        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content">
                        @include('modals.add_meeting')
                        <br><br>
                        <div class="row">
                            @foreach ($reuniaos as $evento)
                            <div class="col-12 col-md-6 col-lg-3 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <small class="float-end text-muted">
                                            <div class="dropdown float-end">
                                                <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-dots-vertical font-18"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a href="{{ route('meeting.edit', ['id' => $evento->id]) }}" class="dropdown-item"><i class="mdi mdi-update me-1"></i> Editar </a>

                                                    <a href="{{ route('meeting.delete', ['reuniao' => $evento->id]) }}" class="dropdown-item"><i class="mdi mdi-delete me-1"></i>Eliminar</a>
                                                    <a href="javascript:void(0)"
                                                        class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#addParticipanteModal{{ $evento->reuniao }}">
                                                        <i class="mdi mdi-account-plus me-1"></i> Adicionar Pessoa
                                                    </a>
                                                </div>
                                            </div>
                                        </small>

                                        @if($evento->tipo == 'reuniao')
                                        <span class="badge bg-primary">Reunião</span>
                                        @elseif($evento->tipo == 'brainstorming')
                                        <span class="badge bg-success">Brainstorming</span>
                                        @elseif($evento->tipo == 'apresentacao')
                                        <span class="badge bg-info">Apresentação</span>
                                        @else
                                        <span class="badge bg-secondary">{{ ucfirst($evento->tipo) }}</span>
                                        @endif

                                        <h5 class="mt-2 mb-2">
                                            <a href="" data-bs-toggle="modal" data-bs-target="#info_evento-{{$evento->id}}">{{ $evento->titulo }}</a>
                                        </h5>

                                        <p class="mb-1">
                                            <i class="mdi mdi-clock-outline"></i>
                                            {{ Carbon::parse($evento->data_inicio)->format('H:i') }} - {{ Carbon::parse($evento->data_fim)->format('H:i') }}
                                        </p>

                                        <p class="mb-1">
                                            <i class="mdi mdi-map-marker"></i> {{ $evento->local }}
                                        </p>
                                        <p class="mb-0">
                                            <a href="{{ route('meeting.anexos', ['reuniao' => $evento->id]) }}">
                                                <span class="pe-2 text-nowrap mb-2 d-inline-block" style="cursor:pointer">
                                                    <i class="mdi mdi-briefcase-outline text-muted"></i> Anexos
                                                </span>
                                            </a>
                                        </p>
                                        <p class="mb-0 mt-2">
                                            <span class="align-middle">Organizador:
                                                @foreach ($colaboradores as $colaborador)
                                                @if ($colaborador->id == $evento->anfitreao)
                                                {{ $colaborador->name }}
                                                @endif
                                                @endforeach
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addParticipanteModal{{ $evento->reuniao }}" tabindex="-1" aria-labelledby="addParticipanteModalLabel{{ $evento->reuniao }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addParticipanteModalLabel{{ $evento->reuniao }}">Adicionar Participantes à Reunião</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('meeting.storeParticipantes', $evento->id) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Selecione os participantes</label>

                        <!-- Botões de ação -->
                        <div class="col-12 col-md-6 d-flex justify-content mt-2">
                            <button type="button" id="selectAllBtn" class="btn btn-primary btn-sm">
                                Selecionar Todos
                            </button>
                            <button type="button" id="deselectAllBtn" class="btn btn-outline-secondary btn-sm ms-2">
                                Desmarcar Todos
                            </button>
                        </div>

                        <br>

                        <!-- Campo de pesquisa -->
                        <input type="text" id="liveSearch" class="form-control" placeholder="🔍 Pesquisar por nome, email, área ou função..." autocomplete="off">

                        <!-- Tabela de participantes -->
                        <div class="table-responsive" style="max-height:300px; overflow-y:auto;">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">Selecionar</th>
                                        <th>Nome</th>
                                        <th>Email</th>
                                        <th>Presença</th>
                                    </tr>
                                </thead>
                                <tbody id="participantesTable">
                                    @foreach($colaboradores as $colaborador)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" name="participantes_ids[]" value="{{ $colaborador->id }}">
                                        </td>
                                        <td>{{ $colaborador->name }}</td>
                                        <td>{{ $colaborador->email }}</td>
                                        <td>
                                            <select name="tipo_presenca[{{ $colaborador->id }}]" class="form-select" disabled>
                                                <option value="presencial">Presencial</option>
                                                <option value="remoto">Remoto</option>
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Adicionar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Selecionar todos
    document.getElementById('selectAllBtn').addEventListener('click', function() {
        document.querySelectorAll('input[name="participantes_ids[]"]').forEach(el => el.checked = true);
    });

    // Desmarcar todos
    document.getElementById('deselectAllBtn').addEventListener('click', function() {
        document.querySelectorAll('input[name="participantes_ids[]"]').forEach(el => el.checked = false);
    });

    // Filtro de pesquisa
    document.getElementById('searchParticipantes').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        document.querySelectorAll('#participantesTable tr').forEach(function(row) {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });

    // pesquisa de participantes
    const searchInput = document.getElementById('searchParticipantes');
    searchInput.addEventListener('keyup', function() {
        const filtro = this.value.toLowerCase();
        document.querySelectorAll('#participantesTable tr').forEach(row => {
            const nome = row.cells[1].textContent.toLowerCase();
            const email = row.cells[2].textContent.toLowerCase();
            row.style.display = (nome.includes(filtro) || email.includes(filtro)) ? '' : 'none';
        });
    });
</script>

@endsection




