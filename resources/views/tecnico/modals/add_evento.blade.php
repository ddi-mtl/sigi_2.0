<div class="modal fade" id="eventoModal" tabindex="-1" aria-labelledby="eventoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventoModalLabel">Agendar Novo Evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('meeting.add') }}" id="eventoForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Tipo de Evento</label>
                        <select class="form-select" name="tipo" id="tipoEvento" required>
                            <option value="">Selecione o tipo</option>
                            <option value="reuniao">Reunião</option>
                            <option value="brainstorming">Brainstorming</option>
                            <option value="apresentacao">Apresentação</option>
                            <option value="entrevista">Entrevista</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Título do Evento</label>
                                <input type="text" class="form-control" name="titulo" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Objetivo</label>
                                <input type="text" class="form-control" name="objetivo" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Data e Hora de Início</label>
                                <input type="datetime-local" class="form-control" name="inicio" id="inicioEvento" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Data e Hora de Término</label>
                                <input type="datetime-local" class="form-control" name="fim" id="fimEvento" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Organizador</label>
                                <select class="form-select" name="organizador_id" required>
                                    @foreach($colaboradores as $colaborador)
                                        <option value="{{ $colaborador->id }}">{{ $colaborador->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Sala/Local</label>
                                <select class="form-select" name="local" id="selectSala" required>
                                    <option value="">Selecione uma sala</option>
                                    @foreach($salas as $sala)
                                        <option value="{{ $sala->nome }}" data-capacidade="{{ $sala->capacidade }}">
                                            {{ $sala->nome }} (Capacidade: {{ $sala->capacidade }})
                                        </option>
                                    @endforeach
                                </select>
                                <div id="salaInfo" class="form-text"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="lista_presenca" value="1">
                                <label class="form-check-label">Lista de Presença</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="convidados" value="1">
                                <label class="form-check-label">Convidados Externos</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="relatorio" value="1">
                                <label class="form-check-label">Relatório</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="acta" value="1">
                                <label class="form-check-label">Acta</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="participantesSection" style="display: none;">
                        <label class="form-label">Participantes</label>
                        <div class="row">
                            @foreach($colaboradores as $colaborador)
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="participantes[]" value="{{ $colaborador->id }}" id="part{{ $colaborador->id }}">
                                    <label class="form-check-label" for="part{{ $colaborador->id }}">{{ $colaborador->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Agendar Evento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>