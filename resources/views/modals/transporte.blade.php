<style>
    fieldset {
        display: none;
    }
    fieldset:first-of-type {
        display: block;
    }
    .etinerario-container {
        margin-bottom: 10px;
    }
    .progress-container {
        margin: 20px 0;
    }

    .progress-bar {
        height: 20px;
        border-radius: 2px;
        background-color: #007bff;
        position: relative;
        overflow: hidden;
        width: 0;
        transition: width 0.5s;
    }
</style>

<div id="transporte" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Solicitação de Transporte</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-formo" id="form-evento" novalidate="" action="{{ route('transporte.add') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="alert alert-danger" id="alert-message" style="display: none;">
                            <strong>Alerta:</strong> <span id="error-message"></span>
                        </div>
                        <fieldset>
                            <h3>Definir Horário</h3>
                            <div class="progress-container">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label for="partida" class="form-label">Horário de Partida</label>
                                            <input type="datetime-local" class="form-control" name="partida" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label for="chegada" class="form-label">Horário de Chegada</label>
                                            <input type="datetime-local" class="form-control" name="chegada" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="motorista" class="form-label">Motorista</label>
                                        <select name="motorista" id="motorista" class="form-control" required="">
                                            <option value="0">Solicitar a Logistica</option>
                                            @foreach($colaboradores as $motorista)
                                            <option value="{{$motorista->id}}">{{$motorista->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="efeito" class="form-label">Tipo de Viagem</label>
                                        <select name="tipo_pedido" id="efeito" class="form-control" required>
                                            <option value="normal">Normal</option>
                                            <option value="urgente">Urgente</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm next">Avançar</button>
                        </fieldset>

                        <fieldset>
                            <h3>Definição de Etinerário</h3>
                            <div class="progress-container">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="etinerario-container">
                                    <div class="row">
                                        <div class="col-5">
                                            <div class="mb-3">
                                                <label for="etinerario">Etinerário</label>
                                                <input type="text" name="etinerario[]" class="form-control etinerario-input" placeholder="Etinerário" required="">
                                            </div>
                                        </div>
                                        <div class="col-7">
                                            <div class="mb-3">
                                                <label for="etinerario">Descrição</label>
                                                <input type="text" name="descricao[]" class="form-control descricao-input" placeholder="Descrição da Atividade" required="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-primary btn-sm add-etinerario">Novo Etinerário</button>
                            <hr>
                            <br>
                            <button type="button" class="btn btn-secondary btn-sm previous">Voltar</button>
                            <button type="button" class="btn btn-primary btn-sm next">Avançar</button>
                        </fieldset>

                        <fieldset>
                            <h3>Seleção dos Passageiros</h3>
                            <div class="progress-container">
                              <div class="progress">
                              |<div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                             </div>
                            </div>
                            <div class="row">
                                <div class="passageiro-container">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="etinerario">Passageiro</label>
                                               <input type="email" name="passageiro[]" class="form-control" placeholder="Adicione o email do Passageiro" required>
                                    
                                            </div>
                                        </div>
</div>
</div>
</div>
<button class="btn btn-primary btn-sm add-passageiro">Novo Passageiro</button>
<hr>
                            <br>
                            
                            <button type="button" class="btn btn-secondary btn-sm previous">Voltar</button>
                            <button type="button" class="btn btn-primary btn-sm next">Avançar</button>
                            
                        </fieldset>
                        <fieldset>
    <h3>Termos & Condições</h3>
    <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="termsCheckbox" required>
        <p class="form-check-label">Comprometo-me a Seguir o Itinerário da Solicitação</p>
        <p class="form-check-label">Comprometo-me a Fazer Bom uso da Viatura e Garanto Devolvê-la à Sede em caso de avarias</p>
        </div>
    <button type="button" class="btn btn-secondary btn-sm previous">Voltar</button>
    <button type="submit" class="btn btn-primary btn-sm" name="action" value="solicitar" id="submitButton">
        <i class="mdi mdi-send me-1"></i> Solicitar
    </button>
</fieldset>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var currentStep = 0;

        function showStep(step) {
            $("fieldset").hide();
            $("fieldset:eq(" + step + ")").show();
            updateProgressBar(step);
        }

        $(".next").click(function() {
            if (currentStep < $("fieldset").length - 1) {
                if (validateStep(currentStep)) {
                    currentStep++;
                    showStep(currentStep);
                }
            }
        });

        $(".previous").click(function() {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
            }
        });

        showStep(currentStep);

        function updateProgressBar(step) {
            var progressBars = $(".progress-bar");
            var totalSteps = $("fieldset").length;

            progressBars.each(function(index) {
                var progressBar = $(this);
                var progressValue = (step / (totalSteps - 1)) * 100;
                progressBar.css("width", progressValue + "%");
                progressBar.text(progressValue.toFixed(0) + "%");
            });
        }

        function validateStep(step) {
            var isValid = true;
            var errorMessage = "";

            if (step === 0) {
                var partidaDate = new Date($("input[name='partida']").val());
                var chegadaDate = new Date($("input[name='chegada']").val());

                if (partidaDate == "Invalid Date" || chegadaDate == "Invalid Date") {
                    errorMessage = "A Data de Partida ou Data de Chegada Não Devem Ser Nulas";
                    isValid = false;
                }

                if (partidaDate <= new Date()) {
                    errorMessage = "A data de partida deve ser superior à data atual.";
                    isValid = false;
                }

                if (chegadaDate <= partidaDate) {
                    errorMessage = "A data de chegada deve ser superior à data de partida.";
                    isValid = false;
                }
            } else if (step === 1) {
                var etinerario = $(".etinerario-input");

                for (var i = 0; i < etinerario.length; i++) {
                    if (etinerario[i].value.length < 5) {
                        errorMessage = "Cada etinerário deve ter pelo menos 5 caracteres.";
                        isValid = false;
                        break;
                    }
                }
            } else if (step === 2) {
                var passageiros = $("input[name='passageiro[]']");

                for (var i = 0; i < passageiros.length; i++) {
                    if (passageiros[i].value.length < 5) {
                        errorMessage = "Um dos Emails colocados não consta da lista";
                        isValid = true;
                        break;
                    }
                }
            }

            if (!isValid) {
                displayErrorMessage(errorMessage);
            } else {
                hideErrorMessage();
            }

            return isValid;
        }

        function displayErrorMessage(message) {
            $("#alert-message").show();
            $("#error-message").text(message);
        }

        function hideErrorMessage() {
            $("#alert-message").hide();
            $("#error-message").text("");
        }

        $(".add-etinerario").click(function() {
            var container = $(".etinerario-container");
            var newInput = '<div class="row">' +
                            '<div class="col-5">' +
                                '<div class="mb-3">' +
                                    '<label for="etinerario">Etinerário</label>' +
                                    '<input type="text" name="etinerario[]" class="form-control etinerario-input" placeholder="Etinerário" required>' +
                                '</div>' +
                            '</div>' +
                            '<div class="col-7">' +
                                '<div class="mb-3">' +
                                    '<label for="etinerario">Descrição</label>' +
                                    '<input type="text" name="descricao[]" class="form-control descricao-input" placeholder="Descrição da Atividade" required>' +
                                '</div>' +
                            '</div>' +
                            '</div>';
            container.append(newInput);
            container.append("<br>");
        });

        $(".add-passageiro").click(function() {
            var container = $(".passageiro-container");
            var newInput = '<input type="email" name="passageiro[]" class="form-control" placeholder="Coloque  Email do Passageiro" required>';
            container.append(newInput);
            container.append("<br>");
        });

        $("#form-evento").submit(function(event) {
        if (!validateStep(currentStep)) {
            event.preventDefault();
        } else if (currentStep === 2 && !validatePassageiros()) {
            displayErrorMessage("Some emails do not exist in the database.");
            event.preventDefault();
        } else if (currentStep === 3 && !$("#termsCheckbox").prop("checked")) {
            displayErrorMessage("Você deve concordar com os Termos & Condições.");
            event.preventDefault();
        }
    });
    });
</script>
