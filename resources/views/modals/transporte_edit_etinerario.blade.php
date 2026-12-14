<style>

    .etinerario-container {
        margin-bottom: 10px;
    }

</style>

<div id="transporte_edit_etinerario{{$pedido->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Solicitação de Transporte</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('transporte.etinerario.add') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="pedido" value="{{$pedido->id}}">
    <div class="alert alert-danger" id="alert-message" style="display: none;">
        <strong>Alerta:</strong> <span id="error-message"></span>
    </div>
    <h3>Definição de Etinerário</h3>
    <div class="row">
        <div class="rota-container">
            <div class="row">
                <div class="col-5">
                    <div class="mb-3">
                        <label for="etinerario">Etinerário</label>
                        <input type="text" name="etinerario" class="form-control rota-input" placeholder="Etinerário" required="">
                        <div id="rota-error" class="error-message"></div>
                    </div>
                </div>
                <div class="col-7">
                    <div class="mb-3">
                        <label for="etinerario">Descrição</label>
                        <input type="text" name="descricao" class="form-control descricaos-input" placeholder="Descrição da Atividade" required="">
                        <div id="descricao-error" class="error-message"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-end">
        <button type="submit" class="btn btn-primary btn-sm">Adicionar Etinerario</button>
    </div>

    <script>
        document.getElementById('form-event').addEventListener('submit', function (event) {
            var etinerarioInput = document.querySelector('.rota-input');
            var descricaoInput = document.querySelector('.descricaos-input');

            if (etinerarioInput.value.length < 5) {
                displayError('rota-error', 'Rota deve ter pelo menos 5 caracteres.');
                event.preventDefault();
            } else {
                hideError('rota-error');
            }

            if (descricaoInput.value.length < 5) {
                displayError('descricaos-error', 'Descrição deve ter pelo menos 5 caracteres.');
                event.preventDefault();
            } else {
                hideError('descricaos-error');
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
</form>


                    <hr>
                    <h5 class="text-secondary">Etinerário das Actividades</h5>
                   
                   
                   
                    <div class="mt-3">
                                                <ul class="email-list">

                                                @foreach($etinerarios as $etinerario)
                    @if($etinerario->pedido == $pedido->id)
                    
                    

                    <li class="unread">
                                                        <div class="email-sender-info">
                                                            
                                                            <a href="javascript: void(0);" class="email-title">{{$etinerario->rota}} ({{$etinerario->descricao}})</a>
                                                        </div>
                                                        
                                                        <div class="email-action-icons">
                                                            <ul class="list-inline">
                                                               
                                                                <li class="list-inline-item">
                                                                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('transporte.etinerario.delete') }}" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <input type="hidden" name="opt" id="" value="delete">
                                                                    <input type="hidden" name="etinerario" value="{{$etinerario->id}}">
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
                                                   
													</ul>
													</div>
                    
               

                </div>
            </div>
        </div>
    </div>
</div>
