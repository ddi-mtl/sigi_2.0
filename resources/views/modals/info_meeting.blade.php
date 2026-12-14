<div class="modal fade task-modal-content" id="info_meeting-{{$reuniao->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel-{{$reuniao->id}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Nova Reunião</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="p-2">
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#details-tab-{{$reuniao->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                Detalhes da Reunião
                            </a>
                        </li>
                    </ul>
                    <div class="modal-body px-4 pb-4 pt-0">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="details-tab-{{$reuniao->id}}">
                                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('meeting.update') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="reuniao" value="{{$reuniao->id}}">
                                    <input type="hidden" name="action" value="reuniao">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="titulo" class="form-label">Titulo</label>
                                                <input type="text" class="form-control" value="{{$reuniao->titulo}}" id="titulo" name="titulo" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="objectivo" class="form-label">Objectivo</label>
                                                <input type="text" class="form-control" value="{{$reuniao->objectivo}}" id="objectivo" name="objectivo" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="inicio" class="form-label">Data Inicio</label>
                                                <input type="datetime-local" class="form-control" id="inicio" value="{{$reuniao->data_inicio}}" name="inicio" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="fim" class="form-label">Data Fim</label>
                                                <input type="datetime-local" class="form-control" id="fim" value="{{$reuniao->data_fim}}" name="fim" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="anfitriao" class="form-label">Anfitrião</label>
                                                <select name="anfitreao" id="anfitriao" class="form-control">
                                                    @foreach($colaboradores as $colaborador)
                                                    @if($reuniao->anfitreao == $colaborador->id)
                                                    <option value="{{$reuniao->anfitreao}}" selected>
                                                        {{$colaborador->name}}
                                                    </option>
                                                    @else
                                                    <option value="{{ $colaborador->id }}">{{ $colaborador->name }}</option>
                                                    @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="local" class="form-label">Local</label>
                                                <input type="text" class="form-control" id="local" name="local" value="{{$reuniao->local}}" required>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="mb-3 form-check">
                                                <input type="checkbox" class="form-check-input" id="lista" name="lista" {{ $reuniao->lista == 'yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="lista">Lista de Presença</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="mb-3 form-check">
                                                <input type="checkbox" class="form-check-input" id="convidado" name="convidado" {{ $reuniao->convidado == 'yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="convidado">Convidados</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="mb-3 form-check">
                                                <input type="checkbox" class="form-check-input" id="relatorio" name="relatorio" {{ $reuniao->relatorio == 'yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="relatorio">Relatório</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="mb-3 form-check">
                                                <input type="checkbox" class="form-check-input" id="acta" name="acta" {{ $reuniao->acta == 'yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="acta">Acta</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="codigo" class="form-label">Código da Reunião:</label>
                                                <input type="text" class="form-control" id="codigo" name="codigo" value="{{$reuniao->code}}" required disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 text-end">
                                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary" id="btn-save-event">Confirmar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
