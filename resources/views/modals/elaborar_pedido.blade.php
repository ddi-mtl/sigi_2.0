<!-- Compose Modal -->
<div id="elaborar_pedido" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Elaboração de Pedido  Baixa Médica</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('guias.elaborar.pedido') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Colaborador</label>
                               
                                <select name="colaborador" class="form-control" id="" required="">
                                @foreach($colaboradores->sortBy('name') as $colaborador)
                                    <option value="{{$colaborador->id}}">{{$colaborador->name}}</option>
                                @endforeach
                            </select>

                               
                               </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Consulta</label>
                                <input class="form-control" type="text" name="consulta" placeholder="Descreva a consulta" required="">
                                </div>
                            </div>
                           
                        </div>
            
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Nome da Entidade/Clinica</label>
                                <input class="form-control" type="text" name="entidade" placeholder="Nome da Clinica" required="">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Email da Entidade/Clinica</label>
                                <input class="form-control" type="email" name="email" placeholder="Email da Clinica" required="">
                                </div>
                            </div>
                        </div>
                      
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Credencial</label>
                                    <textarea name="credencial" id="" cols="30" rows="6" class="form-control" style="resize: none">Vimos por este meio informar que nos responsabilizamos pelo pagamento de Consulta de XXXXXXXXX a ser feita XXXXXXXXXXXXXXX, portadora do BIº N.º XXXXXXXXXXX, Trabalhadora desta Empresa
                                </textarea>
                               
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Solicitação</label>
                                    <textarea name="solicitacao" id="" cols="30" rows="4" class="form-control" style="resize: none;">Solicitamos que a respectiva Factura seja emitida em nome da MULTITEL – Serviços de Telecomunicações, Lda.
                                </textarea>
                               
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                            <label for="efeito" class="form-label">Data de Marcação</label>
                            <input type="date" name="marcacao" class="form-control" id="" required="">

                            </div>
                            <div class="col-6">
                            <label for="efeito" class="form-label">Provincia</label>
                            <select name="localizacao" id="" class="form-control" required="">
                                <option value="Luanda">Luanda</option>
                                <option value="Benguela">Benguela</option>
                            </select>
                           

                            </div>
                        </div>

                  
                     
<br>
                      <div class="text-end">
                            <button type="submit" class="btn btn-primary">Elaborar</button>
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



