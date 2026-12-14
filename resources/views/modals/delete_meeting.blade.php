<!-- Compose Modal -->
<div id="delete_m{{ $reuniao->id }}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Adicionar Veiculo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add.indicador') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf
                    @foreach($meses as $mes)
                    @if($mes->status == 'current')
                    <input type="hidden" name="mes" value="{{$mes->id}}">
                    @endif
                    @endforeach   
                    <div class="row">
                       
                        <div class="col-6">
                        <div class="mb-3">
                                <label for="departamento" class="form-label">Tipo de Indicador</label>
                                <select class="form-select" name="tipo" id="tipo" required>
                                    <option value="" selected disabled>Selecione o tipo</option>
                                   
                                    <option value="numero">Mensurável</option>
                                    <option value="string">Não Mensurável</option>
                                    <option value="percentual">Percentual</option>
                                    
                                  
                                </select>
                                <span class="error-message text-danger" id="tipo-error"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="descricao" class="form-label">Indicador</label>
                                <textarea class="form-control" name="indicador" id="indicador" cols="10" rows="5" style="resize: none;" placeholder="Descrição suscinta do estado do veiculo" required></textarea>
                                <span class="error-message text-danger" id="descricao-error"></span>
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

