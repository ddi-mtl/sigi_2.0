<!-- Modal para inserir telefone -->
<!-- Task details modal -->
<div class="modal fade task-modal-content" id="assinatura{{ $colaborador->id }}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Confirmar Presença</h4> <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="p-2">
                    <form method="POST" action="{{ route('meeting.enviar.codigo') }}"> @csrf <input type="hidden" name="lista" value="{{ $participante->id }}"> <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                        <div class="mb-3"> <label for="telefone" class="form-label">Número de Telefone</label> <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="Coloque o seu número de telefone para receber o código" required> 
                        </div> 
                        <button class="btn btn-primary" type="submit">Receber Código</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal para inserir código de confirmação -->
<div class="modal fade" id="confirmarCodigo{{ $colaborador->id }}" tabindex="-1" aria-labelledby="confirmarCodigoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmarCodigoLabel">Inserir Código de Confirmação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('meeting.verificarCodigo') }}">
                    @csrf
                    <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                    <input type="hidden" name="lista" value="{{ $participante->id }}">

                    <div class="mb-3">
                        <label for="codigo" class="form-label">Código de Confirmação</label>
                        <input type="text" class="form-control" id="codigo" name="codigo"
                            placeholder="Insira o código recebido" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Confirmar Código</button>
                </form>
            </div>
        </div>
    </div>
</div>


@if(session('abrirCodigo') && session('abrirCodigo') == $colaborador->id)
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var codigoModal = new bootstrap.Modal(document.getElementById("confirmarCodigo{{ $colaborador->id }}"));
        codigoModal.show();
    });
</script>
@endif