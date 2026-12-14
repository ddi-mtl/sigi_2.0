<!-- Compose Modal -->
<div id="guia" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Solicitar Baixa Médica</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('baixa') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
                        <input type="hidden" name="mes" value="{{$mes->id}}">
                        <input type="hidden" name="ano" value="{{$anos->ano}}">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Tipo de Consulta</label>
                                    <input type="text" class="form-control" name="consulta" required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="retorno" class="form-label">Data de Marcação</label>
                                    <input type="date" class="form-control" name="marcacao" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">

                            <div class="mb-3">
                            <label for="efeito" class="form-label">Beneficiario</label>
                            <select name="beneficiario" id="efeito" class="form-control" required>
                                @if($agregados->count() > 0)
                                @foreach($agregados as $agregado)
                                <option value="{{$agregado->id}}">{{$agregado->agregado}}</option>
                                @endforeach
                                @endif
                                <option selected value="{{$colaborador->id}}">{{$colaborador->name}}</option>
                                
                            </select>
                        </div>

                            </div>
                            <div class="col-12">

                            <div class="mb-3">
                            <label for="efeito" class="form-label">Província</label>
                            <select name="localizacao" id="efeito" class="form-control" required>
                                <option value="">Selecione Uma Província</option>
                                <option value="Luanda">Luanda</option>
                                <option value="Benguela">Benguela</option>
                                
                            </select>
                        </div>

                            </div>
                        </div>

                  
                       

                       

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><i class="mdi mdi-send me-1"></i> Solicitar</button>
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



