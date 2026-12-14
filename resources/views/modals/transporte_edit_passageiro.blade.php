<style>
    .etinerario-container {
        margin-bottom: 10px;
    }
</style>

<div id="transporte_edit_passageiro{{$pedido->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Solicitação de Transporte</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('transporte.passageiro.add') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="pedido" value="{{$pedido->id}}">
                        <div class="alert alert-danger" id="alert-message" style="display: none;">
                            <strong>Alerta:</strong> <span id="error-message"></span>
                        </div>
                        <h3>Adicionar Passageiro</h3>
                        <div class="row">
                            <div class="passageiro-container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="passageiro">Passageiro</label>
                                            <input type="email" name="passageiro" class="form-control passageiro-input" placeholder="Passageiro" required="">
                                            <div id="passageiro-error" class="error-message"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm">Adicionar Passageiro</button>
                        </div>
                    </form>

                    <hr>
                    <h5 class="text-secondary">Passageiros da Solicitação</h5>

                    <div class="mt-3">
                        <ul class="email-list">
                            @foreach($passageiros as $passageiro)
                            @if($pedido->id == $passageiro->pedido)
                            @foreach($colaboradores as $colaborador)
                            @if($passageiro->colaborador == $colaborador->id)
                            <li class="unread">
                                <div class="email-sender-info">
                                    <a href="javascript: void(0);" class="email-title">{{$colaborador->name}}</a>
                                </div>
                                <div class="email-action-icons">
                                    <ul class="list-inline">
                                        <li class="list-inline-item">
                                            <form method="POST" class="needs-validation" name="event-form" id="form-event-delete" novalidate="" action="{{ route('transporte.passageiro.delete') }}" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="opt" id="" value="delete">
                                                <input type="hidden" name="passageiro" value="{{$passageiro->id}}">
                                                <button type="submit" class="btn btn-link">
                                                    <a href="javascript:void(0);">
                                                        <i class="mdi mdi-delete email-action-icons-item"></i>
                                                    </a>
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            @endif
                            @endforeach
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('form-event').addEventListener('submit', function (event) {
        var passageiroInput = document.querySelector('.passageiro-input');

        // Add validation for passageiro input
        if (passageiroInput.value.length < 5) {
            displayError('passageiro-error', 'Este Passageiro não consta na Base de Dados.');
            event.preventDefault();
        } else if (passageiroInput.value === '{{$pedido->motorista}}') {
            displayError('passageiro-error', 'O Passageiro deve ser diferente do Motorista.');
            event.preventDefault();
        } else {
            hideError('passageiro-error');
        }
    });

    function displayError(elementId, message) {
        var errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        errorElement.style.color = 'red'; // Adjust styling as needed
    }

    function hideError(elementId) {
        var errorElement = document.getElementById(elementId);
        errorElement.textContent = '';
    }
</script>
