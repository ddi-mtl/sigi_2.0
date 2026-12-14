<!-- Your other HTML and PHP code -->
<div id="transporte_edit{{$pedido->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Solicitação de Transporte</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('transporte.edit') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="transporte" value="{{$pedido->id}}">
                        <input type="hidden" name="accao" value="edit">
                        <div class="alert alert-danger" id="alert-message" style="display: none;">
                            <strong>Alerta:</strong> <span id="error-message"></span>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="partida" class="form-label">Horário de Partida</label>
                                    <input type="datetime-local" class="form-control" name="partida" value="{{$pedido->partida}}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="chegada" class="form-label">Horário de Chegada</label>
                                    <input type="datetime-local" class="form-control" name="chegada" value="{{$pedido->chegada}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="motorista" class="form-label">Motorista</label>
                                    <select name="motorista" id="motorista" class="form-control" required="">
                                        <option value="{{$pedido->motorista}}" selected>
                                            @if($pedido->motorista == 0)
                                                Solicitar a Logistica
                                            @else
                                                @foreach($colaboradores as $driver)
                                                    @if($driver->id == $pedido->motorista)
                                                        {{$driver->name}}
                                                    @endif
                                                @endforeach
                                            @endif
                                        </option>
                                        @foreach($colaboradores as $motorista)
                                            @if($motorista->id != $pedido->motorista)
                                                <option value="{{$motorista->id}}">{{$motorista->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="efeito" class="form-label">Tipo de Viagem</label>
                                    <select name="tipo_pedido" id="efeito" class="form-control" required>
                                        @if($pedido->tipo_pedido == 'normal')
                                            <option value="normal" selected>Normal</option>
                                            <option value="urgente">Urgente</option>
                                        @else
                                            <option value="urgente" selected>Urgente</option>
                                            <option value="normal" selected>Normal</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm" name="action" value="solicitar"><i class="mdi mdi-send me-1"></i> Solicitar</button>
                        </div>
                    </form>
                 
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('transporte.edit') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="transporte" value="{{$pedido->id}}">
                        <input type="hidden" name="accao" value="delete">
                    <div class="text-end">
                        <br>
                    <button type="submit" class="btn btn-danger btn-sm" > Eliminar</button>
                      
                    </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function validateStep(step) {
            var isValid = true;
            var errorMessage = "";

            if (step === 0) {
                var partidaDate = new Date($("input[name='partida']").val());
                var chegadaDate = new Date($("input[name='chegada']").val());

                if (isNaN(partidaDate) || isNaN(chegadaDate)) {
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

        $("#form-event").submit(function(event) {
            if (!validateStep(currentStep)) {
                event.preventDefault();
            } else if (currentStep === 2 && !validatePassageiros()) {
                displayErrorMessage("Some emails do not exist in the database.");
                event.preventDefault();
            }
        });
    });
</script>
