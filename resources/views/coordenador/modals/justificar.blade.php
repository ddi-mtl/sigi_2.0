<!-- Compose Modal -->
<div id="justificar" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Justificação de Faltas</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('coordenador.justifica') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Inicio de Ausência</label>
                                    <input type="datetime-local" class="form-control" name="inicio" required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="retorno" class="form-label">Data de Regresso</label>
                                    <input type="datetime-local" class="form-control" name="fim" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
    <label for="motivo" class="form-label">Motivo</label>
    <textarea class="form-control" name="motivo" id="motivo" cols="30" rows="5" style="resize: none;" placeholder="Descreva o motivo da ausência" required pattern="[^0-9]*" title="A descrição não pode conter números." oninput="validateTextarea()"></textarea>
</div>

                        <div class="mb-3">
                            <label for="efeito" class="form-label">Efeito nas Férias</label>
                            <select name="efeito" id="efeito" class="form-control" required>
                                <option value="">Escolha uma opção</option>
                                <option value="ferias">Descontar Ausência Nas Minhas Férias</option>
                                <option value="falta">Sem Efeito Nas Férias (Falta Justificada)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="ficheiro" class="form-label">Anexar Ficheiros</label>
                            <input type="file" class="form-control" name="ficheiros[]" multiple>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><i class="mdi mdi-send me-1"></i> Enviar Justificação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script>
    function validateTextarea() {
        const textarea = document.getElementById('motivo');
        const inputValue = textarea.value.trim();
        const containsNumber = /\d/.test(inputValue);

        if (containsNumber) {
            textarea.setCustomValidity('A descrição não pode conter números.');
        } else {
            textarea.setCustomValidity('');
        }
    }

    // Attach the validation function to the textarea's input event
    document.getElementById('motivo').addEventListener('input', validateTextarea);
</script>



