<!-- Compose Modal -->
<div id="add_meeting_anexo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Adicionando anexo a reunião: {{$reuniao->titulo}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add.meetin.anexo') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="reuniao" value="{{$reuniao->id}}">
                    <div class="row">
                    <div class="col-6">
                            <div class="mb-3">
                                <label for="departamento" class="form-label">Titulo ou descrição</label>
                                <input type="text" class="form-control" placeholder="titulo ou descrição" name="titulo" required>
                                <span class="error-message text-danger" id="departamento-error"></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="departamento" class="form-label">Tipo</label>
                                <select class="form-select" name="tipo" id="departamento" required>
                                    <option value="" selected disabled>Selecione o tipo </option>
                                    @if($reuniao->acta == 'yes')
                                    <option value="acta">Acta</option>
                                    @endif
                                    @if($reuniao->acta == 'yes')
                                    <option value="relatorio">Relatório</option>
                                    @endif
                                    <option value="imagem">Imagem</option>
                                    <option value="outro">Outro</option>
                                    
                                </select>
                                <span class="error-message text-danger" id="departamento-error"></span>
                            </div>
                        </div>
                       
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="descricao" class="form-label">Carregar Anexo</label>
                                <input type="file" class="form-control" name="anexo">
                                <span class="error-message text-danger" id="descricao-error"></span>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary btn-sm">Adicionar</button>
                    </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

