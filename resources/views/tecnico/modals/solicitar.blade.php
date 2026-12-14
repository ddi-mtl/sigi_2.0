<!-- Compose Modal -->
<div id="solicitar" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Nova Solicitação de Gozo de Férias</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('tecnico_solicita') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="inicio" class="form-label">Data de Inicio das Férias</label>
                            <input type="date" class="form-control" name="inicio" required>
                        </div>

                        <div class="mb-3">
                            <label for="fim" class="form-label">Data de Fim das Férias</label>
                            <input type="date" class="form-control" name="fim" required>
                        </div>

                        <div class="mb-3">
                            <input class="form-check-input" type="radio" name="flexRadioDefault[]" id="flexRadioDefault1" checked>
                            <label class="form-check-label" for="flexRadioDefault1">
                              Solicitar Subsidio
                            </label>
                        </div>
                        <div class="mb-3">
                            <input class="form-check-input" type="radio" name="flexRadioDefault[]" id="flexRadioDefault1">
                            <label class="form-check-label" for="flexRadioDefault1">
                              Não Solicitar Subsidio
                            </label>
                        </div>
                        <div class="mb-3">
                            <label for="motivo" class="form-label">Motivo de Solicitação de Férias</label>
                            <textarea class="form-control" name="motivo" id="motivo" cols="30" rows="5" style="resize: none;" placeholder="Campo Não Obrigatório"></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="mdi mdi-send me-1"></i> Enviar Solicitação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

