

<div id="refund" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Solicitação de Reembolso</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-formo" id="form-evento" novalidate="" action="{{ route('transporte.add') }}" enctype="multipart/form-data">
                    @csrf
                    <!-- Step 1: Justificação -->
                    <div class="step" id="step1">
                        <h4>Criar Justificação de Despesa</h4>
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Despesa</label>
                            <select class="form-control" id="tipo" name="tipoDespesa" required>
                                <option value="Material">Material</option>
                                <option value="Outro">Outro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="data" class="form-label">Data</label>
                            <input type="date" class="form-control" id="data" name="data" required>
                        </div>
                        <div class="mb-3">
                            <label for="motivo" class="form-label">Motivo</label>
                            <textarea class="form-control" id="motivo" name="motivo" rows="3" placeholder="Digite o motivo" required></textarea>
                        </div>
                        <button type="button" class="btn btn-primary" id="nextStep1">Próximo</button>
                    </div>

                    <!-- Step 2: Item de Despesa -->
                    <div class="step" id="step2" style="display: none;">
                        <h4>Adicionar Item de Despesa</h4>
                        <div id="item-container">
                            <div class="item-row">
                                <div class="mb-3">
                                    <label for="item_nome" class="form-label">Nome do Item</label>
                                    <input type="text" class="form-control" name="item_nome[]" required>
                                </div>
                                <div class="mb-3">
                                    <label for="item_valor" class="form-label">Valor</label>
                                    <input type="number" class="form-control" name="item_valor[]" required>
                                </div>
                                <div class="mb-3">
                                    <label for="caminhoImagem" class="form-label">Imagem</label>
                                    <input type="file" class="form-control" name="anexos[]" multiple accept=".jpg,.pdf">
                                </div>
                                <div class="mb-3">
                                    <label for="caminhoFatura" class="form-label">Factura</label>
                                    <input type="file" class="form-control" name="anexos[]" multiple accept=".jpg,.pdf">
                                </div>
                                <button type="button" class="btn btn-danger remove-item">Remover Item</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary add-item">Adicionar Item</button>
                        <hr>
                        <button type="button" class="btn btn-secondary" id="prevStep2">Anterior</button>
                        <button type="submit" class="btn btn-success">Salvar</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script>
    $(document).ready(function() {
        var currentStep = 0;

        function showStep(step) {
            $(".step").hide();
            $(".step:eq(" + step + ")").show();
        }

        $("#nextStep1").click(function() {
            currentStep++;
            showStep(currentStep);
        });

        $("#prevStep2").click(function() {
            currentStep--;
            showStep(currentStep);
        });

        $(".add-item").click(function() {
            var itemRow = $(".item-row:first").clone();
            itemRow.find("input").val("");
            $("#item-container").append(itemRow);
        });

        $(document).on("click", ".remove-item", function() {
            $(this).closest(".item-row").remove();
        });

        showStep(currentStep);

        // Carregar itens de despesa ao clicar em uma linha da tabela
        $(".justificacao-row").click(function() {
            var justificacaoId = $(this).data("id");
            $.get(`/justificacoes-despesas/${justificacaoId}/itens`, function(data) {
                var itensTableBody = $("#itensDespesaTableBody");
                itensTableBody.empty();
                data.forEach(function(item) {
                    itensTableBody.append(`
                        <tr>
                            <td>${item.descricao}</td>
                            <td>${item.valor}</td>
                            <td>${item.caminhoImagem ? '<a href="' + item.caminhoImagem + '">Ver Imagem</a>' : 'N/A'}</td>
                            <td>${item.caminhoFicheiro ? '<a href="' + item.caminhoFicheiro + '">Ver Factura</a>' : 'N/A'}</td>
                        </tr>
                    `);
                });
                $("#itensDespesaModal").modal("show");
            });
        });
    });
</script>