<!-- Compose Modal -->
<div id="guia_send{{$guia->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Enviar Baixa Médica Para {{$guia->entidade}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{route('super.enviar')}}" enctype="multipart/form-data"> 
            @csrf
           
            
                        <input type="hidden" name="guia" value="{{$guia->id}}">
                        <h5 class="text-primary">Certeza que Pretende Enviar Esta Guia Médica a {{$guia->entidade}} ?</h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Nome da Entidade/Clinica</label>
                                <input class="form-control" type="text" name="entidade" value="{{$guia->entidade}}" disabled>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                <label for="inicio" class="form-label">Email da Entidade/Clinica</label>
                                <input class="form-control" type="email" name="email" value="{{$guia->email}}">
                                </div>
                            </div>
                        </div>
                      
                       
                        <div class="row">
                            <div class="col-6">
                            <label for="efeito" class="form-label">Data de Marcação</label>
                            <input type="text" name="marcacao" class="form-control" id="" value="{{$guia->marcacao}}" disabled>

                            </div>
                            <div class="col-6">
                            <label for="efeito" class="form-label">Consulta</label>
                            <input type="text" name="provincia" class="form-control" id="" value="{{$guia->consulta}}" disabled>

                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="mb-3">

                            <div class="col-12">
                            <label for="efeito" class="form-label">Mensagem Para {{$guia->entidade}}</label>
                            <textarea class="form-control" name="message" id="" cols="30" rows="5" style="resize: none;" placeholder="Escreva Uma Mensagem Que Ira com o anexo para {{$guia->entidade}}" required=""></textarea>
                            
                            </div>

                            </div>
                           
                           
                        </div>

                  
                     
<br>
                      <div class="text-end">
                            <button type="submit" class="btn btn-primary">Enviar</button>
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



