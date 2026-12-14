<!-- Modal de Edição de Férias -->
<div id="edit_feria{{ $feria->id }}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Editar Solicitação de Férias</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="edit-event-form" id="edit-form-event-{{ $feria->id }}" novalidate action="{{ route('edit.ferias') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="feria_id" value="{{ $feria->id }}">

                        <!-- Data de Início -->
                        <div class="mb-3">
                            <label for="edit_inicio_{{ $feria->id }}" class="form-label">Data de Início das Férias</label>
                            <input type="date" class="form-control" name="edit_inicio" id="edit_inicio_{{ $feria->id }}" required 
                                   value="{{ $feria->inicio }}" onchange="calculateEditReturnDate({{ $feria->id }})">
                            <div id="edit-inicio-error-message-{{ $feria->id }}" class="text-danger mt-1"></div>
                        </div>

                        <!-- Total de Dias -->
                        <div class="mb-3">
                            <label for="edit_total_dias_{{ $feria->id }}" class="form-label">Total de Dias</label>
                            <input type="number" min="2" max="22" class="form-control" name="edit_total_dias" 
                                   id="edit_total_dias_{{ $feria->id }}" required 
                                   value="{{ collect(\Carbon\CarbonPeriod::create($feria->inicio, $feria->fim))->filter(function ($date) {
                                        return !$date->isWeekend(); // Excluir sábados e domingos
                                    })->count() -1 }}" 
                                   oninput="calculateEditReturnDate({{ $feria->id }})">
                            <div id="edit-error-message-{{ $feria->id }}" class="text-danger mt-1"></div>
                        </div>

                        <!-- Previsão de Data de Regresso -->
                        <div class="mb-3">
                            <label for="edit_previsao_regresso_{{ $feria->id }}" class="form-label">Previsão de Data de Regresso</label>
                            <input type="date" class="form-control" name="edit_previsao_regresso" 
                                   id="edit_previsao_regresso_{{ $feria->id }}" readonly 
                                   value="{{ $feria->fim }}">
                        </div>

                        <!-- Solicitação de Subsídio -->
                        <div class="mb-3">
                            <input class="form-check-input" type="radio" name="edit_flexRadioDefault_{{ $feria->id }}" id="edit_flexRadioDefault1_{{ $feria->id }}" checked>
                            <label class="form-check-label" for="edit_flexRadioDefault1_{{ $feria->id }}">
                                Solicitar Subsídio
                            </label>
                        </div>
                        <div class="mb-3">
                            <input class="form-check-input" type="radio" name="edit_flexRadioDefault_{{ $feria->id }}" id="edit_flexRadioDefault2_{{ $feria->id }}">
                            <label class="form-check-label" for="edit_flexRadioDefault2_{{ $feria->id }}">
                                Não Solicitar Subsídio
                            </label>
                        </div>

                        
                        <!-- Botão de Enviar -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="mdi mdi-send me-1"></i> Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->



<script>
function calculateEditReturnDate(id) {
    const inicioInput = document.getElementById(`edit_inicio_${id}`);
    const totalDiasInput = document.getElementById(`edit_total_dias_${id}`);
    const previsaoRegresso = document.getElementById(`edit_previsao_regresso_${id}`);
    const errorMessage = document.getElementById(`edit-error-message-${id}`);
    const inicioErrorMessage = document.getElementById(`edit-inicio-error-message-${id}`);

    const totalDias = parseInt(totalDiasInput.value);
    const inicio = inicioInput.value;

    if (inicio) {
        const hoje = new Date();
        const inicioDate = new Date(inicio);

        // Validação: data de início deve ser futura e ter pelo menos 3 dias de antecedência
        hoje.setHours(0, 0, 0, 0);
        const diferencaDias = Math.ceil((inicioDate - hoje) / (1000 * 60 * 60 * 24));

        if (diferencaDias < 3) {
            inicioErrorMessage.textContent = "A data de início deve ser maior que a data atual e ter pelo menos 3 dias de antecedência.";
            previsaoRegresso.value = '';
            return;
        } else {
            inicioErrorMessage.textContent = '';
        }
    }

    // Validação do intervalo de dias
    if (totalDias < 2 || totalDias > 22) {
        errorMessage.textContent = "O total de dias deve ser maior que 1 e menor ou igual a 22.";
        previsaoRegresso.value = '';
        return;
    } else {
        errorMessage.textContent = '';
    }

    // Cálculo da data de retorno
    if (inicio && totalDias > 0) {
        let inicioDate = new Date(inicio);
        let diasContados = 0;

        while (diasContados < totalDias) {
            inicioDate.setDate(inicioDate.getDate() + 1);
            if (inicioDate.getDay() !== 0 && inicioDate.getDay() !== 6) { // Ignorar fins de semana
                diasContados++;
            }
        }

        previsaoRegresso.value = inicioDate.toISOString().split('T')[0];
    } else {
        previsaoRegresso.value = '';
    }
}


</script>





