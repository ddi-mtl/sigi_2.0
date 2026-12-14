<!-- Compose Modal -->
<div id="processo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Adicionar Novo Processo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('processo.add') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Titulo do Documento</label>
                                    <input type="text" class="form-control" name="titulo" placeholder="Titulo do Processo" required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Elaborado Por</label>
                                    <select name="director" id="efeito" class="form-control" required>
                                <option value="">Escolha</option>
                                @foreach($directores as $director)
                                <option value="{{$director->id}}">{{$director->name}}</option>
                               
                                @endforeach
                            </select>
                                 </div>
                            </div>

                           
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Processo</label>
                                    <input type="file" class="form-control" name="file" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Orientação das Assinaturas</label>
                                    <select name="orientation" id="efeito" class="form-control" required>
                                <option value="">Escolha</option>
                              
                                <option value="h">Horizontal</option>
                                <option value="v">Vertical</option>
                               
                               
                            </select>
                                </div>
                            </div>

                           
                        </div>
                        <div class="row">
                           
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Pelorio</label>
                                    <select name="pelorio" id="efeito" class="form-control" required>
                                <option value="">Escolha</option>
                              
                                <option value="CEO">Direção Geral (CEO)</option>
                                <option value="CTO">Direção Executiva (CTO)</option>
                               
                               
                            </select>
                                </div>
                            </div>

                           
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="inicio" class="form-label">Descrição</label>
                                    <textarea class="form-control" name="motivo" id="motivo" cols="30" rows="5" style="resize: none;" placeholder="Pequena Descrição do processo" required pattern="[^0-9]*" title="A descrição não pode conter números." oninput="validateTextarea()"></textarea>

                                </div>
                            </div>  
                        </div>
                        <div class="text-end">
                        <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">cancelar</button>
                            <button type="submit" class="btn btn-primary"> Salvar</button>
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



