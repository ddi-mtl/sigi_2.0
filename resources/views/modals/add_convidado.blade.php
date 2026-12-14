<!-- Compose Modal -->
<div id="add_convidado" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Adicionar Convidado</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add.convidado') }}" enctype="multipart/form-data" onsubmit="return validateForm()">

                    @csrf
                    <input type="hidden" name="reuniao" value="{{$reuniao->id}}">
                    <div class="row">
                        <div class="col-12-md">

                            <div class="mb-3">

                                <label for="departamento" class="form-label">Nome </label>
                                <input type="text" class="form-control" name="nome" placeholder="coloque seu nome" required>
                                <span class="error-message text-danger" id="tipo-error"></span>

                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6-md">

                            <div class="mb-3">

                                <label for="departamento" class="form-label">Funcao </label>
                                    <input type="text" class="form-control" name="funcao" placeholder="coloque sua função" required>
                                    <span class="error-message text-danger" id="tipo-error"></span>
                                
                            </div>

                        </div>
                        <div class="col-6-md">

                            <div class="mb-3">

                                <label for="departamento" class="form-label">Area </label>
                                    <input type="text" class="form-control" name="area" placeholder="coloque departamento ou area da empresa" required>
                                    <span class="error-message text-danger" id="tipo-error"></span>

                            </div>

                        </div>
                       
                    </div>
                    <div class="row">
                        <div class="col-12-md">
                            <div class="mb-3">
                                <textarea class="form-control" name="assinatura" id="" cols="30" rows="10" style="resize: none" disabled placeholder="Este Dispositivo não suporta assinatura elctronica"></textarea>
                   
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