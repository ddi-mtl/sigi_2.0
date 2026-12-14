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
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate action="{{ route('ferias_todos') }}" enctype="multipart/form-data">
                        @csrf
                        <!-- Data de Início -->
                        <div class="mb-3">
                            <label for="inicio" class="form-label">Data de Início das Férias</label>
                            <input type="date" class="form-control" name="inicio" id="inicio" required onchange="calculateReturnDate()">
                            <div id="inicio-error-message" class="text-danger mt-1"></div>
                        </div>

                        <!-- Total de Dias -->
                        <div class="mb-3">
                            <label for="total_dias" class="form-label">Total de Dias</label>
                            <input type="number" min="2" max="22" class="form-control" name="total_dias" id="total_dias" min="1" required oninput="calculateReturnDate()">
                            <div id="error-message" class="text-danger mt-1"></div>
                        </div>

                        <!-- Previsão de Data de Regresso -->
                        <div class="mb-3">
                            <label for="previsao_regresso" class="form-label">Previsão de Data de Regresso</label>
                            <input type="date" class="form-control" name="previsao_regresso" id="previsao_regresso" readonly>
                        </div>

                        <!-- Solicitação de Subsídio -->
                        <div class="mb-3">
                            <input class="form-check-input" type="radio" name="flexRadioDefault[]" id="flexRadioDefault1" checked>
                            <label class="form-check-label" for="flexRadioDefault1">
                              Solicitar Subsídio
                            </label>
                        </div>
                        <div class="mb-3">
                            <input class="form-check-input" type="radio" name="flexRadioDefault[]" id="flexRadioDefault2">
                            <label class="form-check-label" for="flexRadioDefault2">
                              Não Solicitar Subsídio
                            </label>
                        </div>

                        <!-- Motivo -->
                        <div class="mb-3">
                            <label for="motivo" class="form-label">Motivo de Solicitação de Férias</label>
                            <textarea class="form-control" name="motivo" id="motivo" cols="30" rows="5" style="resize: none;" placeholder="Campo Obrigatório" required></textarea>
                        </div>

                        <!-- Botão de Enviar -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="mdi mdi-send me-1"></i> Enviar Solicitação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script>
    function calculateReturnDate() {
        const inicioInput = document.getElementById('inicio');
        const totalDiasInput = document.getElementById('total_dias');
        const previsaoRegresso = document.getElementById('previsao_regresso');
        const errorMessage = document.getElementById('error-message');
        const inicioErrorMessage = document.getElementById('inicio-error-message');
        const feriasRestantesButton = document.getElementById('ferias-restantes');
        const feriasRestantes = parseInt(feriasRestantesButton.getAttribute('data-dias')); // Dias restantes de férias

        const totalDias = parseInt(totalDiasInput.value);
        const inicio = inicioInput.value;

        // Validação da data de início
        if (inicio) {
            const hoje = new Date();
            const inicioDate = new Date(inicio);

            // Verifica se a data de início está no futuro e tem pelo menos 3 dias de antecedência
            hoje.setHours(0, 0, 0, 0); // Remove a hora para comparar somente as datas
            const diferencaDias = Math.ceil((inicioDate - hoje) / (1000 * 60 * 60 * 24)); // Diferença em dias

            if (diferencaDias < 3) {
                inicioErrorMessage.textContent = "A data de início deve ser maior que a data atual e ter pelo menos 3 dias de antecedência.";
                previsaoRegresso.value = ''; // Limpa a previsão
                return;
            } else {
                inicioErrorMessage.textContent = ''; // Remove a mensagem de erro se válida
            }
        }

        // Validação do intervalo de dias (2 a 22)
        if (totalDias < 2 || totalDias > 22) {
            errorMessage.textContent = "O total de dias deve ser maior que 1 e menor ou igual a 22.";
            previsaoRegresso.value = ''; // Limpa a previsão
            return;
        }

        // Validação do saldo de dias de férias restantes
        if (totalDias > feriasRestantes) {
            errorMessage.textContent = `Você só tem ${feriasRestantes} dias restantes de férias.`;
            previsaoRegresso.value = ''; // Limpa a previsão
            return;
        } else {
            errorMessage.textContent = ''; // Remove a mensagem de erro se válida
        }

        // Feriados fixos
        const feriados = [
            { mes: 11, dia: 25 }, // 25 de dezembro
            { mes: 0, dia: 1 }    // 1 de janeiro
        ];

        // Calcula a data de retorno
        if (inicio && totalDias > 0) {
            let inicioDate = new Date(inicio);
            let diasContados = 0;

            while (diasContados < totalDias) {
                // Incrementa o dia
                inicioDate.setDate(inicioDate.getDate() + 1);

                // Verifica se o dia não é sábado (6) ou domingo (0)
                const ehFinalDeSemana = inicioDate.getDay() === 0 || inicioDate.getDay() === 6;

                // Verifica se é um feriado
                const ehFeriado = feriados.some(feriado => 
                    inicioDate.getMonth() === feriado.mes && inicioDate.getDate() === feriado.dia
                );

                // Incrementa o contador de dias se não for final de semana nem feriado
                if (!ehFinalDeSemana && !ehFeriado) {
                    diasContados++;
                }
            }

            // Atualiza o campo de previsão de regresso
            previsaoRegresso.value = inicioDate.toISOString().split('T')[0];
        } else {
            previsaoRegresso.value = '';
        }
    }
</script>




