<!-- Compose Modal -->
<div id="parecer{{$solicitacao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Parecer da Solicitação de Gozo de Férias de {{$user->name}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="requires-validation" name="event-form" id="form-event" novalidate action="{{ route('vacation.parecer') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="solicitacao" value="{{ htmlspecialchars($solicitacao->id, ENT_QUOTES, 'UTF-8') }}">

                        <div class="mb-3">
                            <label for="parecer" class="form-label">Parecer da Solicitação</label>
                            <select name="parecer" id="parecer-select" class="form-control" required>
                                <option value="sim">Aprovar</option>
                                <option value="nao">Não Aprovar</option>
                            </select>
                        </div>

                        <div class="mb-3" id="motivo-container" style="display: none;">
                            <label for="motivo" class="form-label">Motivo de Solicitação de Férias</label>
                            <textarea class="form-control" name="motivo" id="motivo" cols="30" rows="5" style="resize: none;" placeholder="Campo Obrigatório ao Rejeitar"></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><i class="mdi mdi-send me-1"></i> Confirmar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const parecerSelect = document.getElementById('parecer-select');
        const motivoContainer = document.getElementById('motivo-container');
        const motivoTextarea = document.getElementById('motivo');

        // Função para alternar visibilidade e obrigatoriedade do campo "motivo"
        const toggleMotivoField = () => {
            if (parecerSelect.value === 'nao') {
                motivoContainer.style.display = 'block';
                motivoTextarea.setAttribute('required', 'required');
            } else {
                motivoContainer.style.display = 'none';
                motivoTextarea.removeAttribute('required');
                motivoTextarea.value = ''; // Limpa o campo quando ele for ocultado
            }
        };

        // Adiciona o evento de mudança ao select
        parecerSelect.addEventListener('change', toggleMotivoField);

        // Inicializa o comportamento com o valor padrão do select
        toggleMotivoField();
    });
</script>
