<!-- Compose Modal -->
<div id="interinar{{$direccao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Adicionar Interino</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add.interino') }}" enctype="multipart/form-data">
                    @csrf   
                    <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="matricula" class="form-label">Interinado</label>
                                    <select name="interinado" id="" class="form-control">
                                        @foreach($interinados as $interinado)
                                        @if($interinado->direccao == $direccao->id)
                                        @foreach($colaboradores as $colaborador)
                                        @if($interinado->colaborador == $colaborador->id)
                                        <option value="{{$colaborador->id}}">{{$colaborador->name}}</option>
                                        @endif
                                        @endforeach
                                        
                                        @endif
                                        @endforeach
                                       
                                       
                                    </select>
                                    
                                </div>
                            </div>
                            <div class="col-6">
                            <div class="mb-3">
                                    <label for="matricula" class="form-label">Interino</label>
                                    <select name="interino" id="" class="form-control">
                                        @foreach($interinos as $interino)
                                        @if($interino->direccao == $direccao->id)
                                        @foreach($colaboradores as $colaborador)
                                        @if($interino->colaborador == $colaborador->id)
                                        <option value="{{$colaborador->id}}">{{$colaborador->name}}</option>
                                        @endif
                                        @endforeach
                                        
                                        @endif
                                        @endforeach
                                       
                                       
                                    </select>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="marca" class="form-label">Data de Regresso</label>
                                    <input type="date" class="form-control" name="regresso" required="" placeholder="coloque uma marca">
                                    <span class="error-message text-danger" id="marca-error"></span>
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="descricao" class="form-label">Motivo</label>
                                    <textarea class="form-control" name="motivo" id="descricao" cols="10" rows="5" style="resize: none;" placeholder="Descrição suscinta do motivo da escolha do iterinado" required=""></textarea>
                                    <span class="error-message text-danger" id="descricao-error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="dismiss">Cancelar</button>
                            <button class="btn btn-primary btn-sm">Adicionar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
