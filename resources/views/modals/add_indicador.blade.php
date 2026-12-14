<!-- Compose Modal -->
<div id="add_indicador" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Adicionar Veiculo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add.indicador') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf
                    @foreach($meses as $mes)
                    @if($mes->status == 'current')
                    <input type="hidden" name="mes" value="{{$mes->id}}">
                    @endif
                    @endforeach   
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="departamento" class="form-label">Departamento</label>
                                <select class="form-select" name="departamento" id="departamento" required>
                                    <option value="" selected disabled>Selecione o departamento</option>
                                    @foreach($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}">{{ $departamento->departamento }}</option>
                                    @endforeach
                                </select>
                                <span class="error-message text-danger" id="departamento-error"></span>
                            </div>
                        </div>
                        <div class="col-6">
                        <div class="mb-3">
                                <label for="departamento" class="form-label">Tipo de Indicador</label>
                                <select class="form-select" name="tipo" id="tipo" required>
                                    <option value="" selected disabled>Selecione o tipo</option>
                                   
                                    <option value="numero">Mensurável</option>
                                    <option value="string">Não Mensurável</option>
                                    <option value="percentual">Percentual</option>
                                    
                                  
                                </select>
                                <span class="error-message text-danger" id="tipo-error"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="descricao" class="form-label">Indicador</label>
                                <textarea class="form-control" name="indicador" id="indicador" cols="10" rows="5" style="resize: none;" placeholder="Descrição suscinta do estado do veiculo" required></textarea>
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
<script>
    function validateForm() {
        // Limpar mensagens de erro
        document.getElementById("departamento-error").textContent = '';
        document.getElementById("tipo-error").textContent = '';
        document.getElementById("indicador-error").textContent = '';

        // Obter valores dos campos
        var departamento = document.forms["event-form"]["departamento"].value;
        var tipo = document.forms["event-form"]["tipo"].value;
        var indicador = document.forms["event-form"]["indicador"].value;

        var valid = true;

        // Validação do campo Departamento
        if (departamento === "") {
            document.getElementById("departamento-error").textContent = "Selecione um departamento.";
            valid = false;
        }

        // Validação do campo Departamento
        if (tipo === "") {
            document.getElementById("tipo-error").textContent = "Selecione um tipo de indicador.";
            valid = false;
        }

        // Validação do campo Descrição
        if (indicador.length < 5) {
            document.getElementById("indicador-error").textContent = "Descrição inválida para o indicador. Mínimo de 5 caracteres.";
            valid = false;
        }

        return valid;
    }
</script>
