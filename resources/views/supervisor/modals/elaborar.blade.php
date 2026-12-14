<!-- Compose Modal -->
<div id="elaborar{{$guia->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Elaboração de  Baixa Médica</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('super.guias.elaborar') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
            
                        <input type="hidden" name="guia" value="{{$guia->id}}">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Nome da Entidade/Clinica</label>
                                <input class="form-control" type="text" name="entidade" placeholder="{{$guia->entidade}}" required="">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Email da Entidade/Clinica</label>
                                <input class="form-control" type="email" name="email" placeholder="{{$guia->email}}" required="">
                                </div>
                            </div>
                        </div>
                      
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Credencial</label>
                                    <textarea name="credencial" id="" cols="30" rows="6" class="form-control" style="resize: none">{{$guia->credencial}}</textarea>
                               
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Solicitação</label>
                                    <textarea name="solicitacao" id="" cols="30" rows="4" class="form-control" style="resize: none;">{{$guia->solicitacao}}</textarea>
                               
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                            <label for="efeito" class="form-label">Data de Marcação</label>
                            <input type="text" name="marcacao" class="form-control" id="" value="{{$guia->marcacao}}" disabled>

                            </div>
                            <div class="col-6">
                            <label for="efeito" class="form-label">Provincia</label>
                            <input type="text" name="provincia" class="form-control" id="" value="{{$guia->localizacao}}" disabled>

                            </div>
                        </div>

                  
                     
<br>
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
    function validateTextarea() {
        const textarea = document.getElementById('motivo');
        const inputValue = textarea.value.trim();
        const containsNumber = /\d/.test(inputValue);

        if (containsNumber) {
            textarea.setCustomValidity('A descrição não pode conter números.');
        } else {
            textarea.setCustomValidity('');
        }
    }

    // Attach the validation function to the textarea's input event
    document.getElementById('motivo').addEventListener('input', validateTextarea);
</script>



