<!-- Compose Modal -->
<div id="veiculo_edit{{$viatura->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Editando o  Veiculo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('edit.veiculo') }}" enctype="multipart/form-data">
                    @csrf  
                    <input type="hidden" name="veiculo" value="{{$viatura->id}}"> 
                    <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="matricula" class="form-label">Matricula</label>
                                    <input type="text" class="form-control" name="matricula" required="" value="{{$viatura->matricula}}">
                                    <span class="error-message text-danger" id="matricula-error"></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="capacidade" class="form-label">Capacidade</label>
                                    <input type="number" class="form-control" name="capacidade" min="2" required="" value="{{$viatura->capacidade}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="marca" class="form-label">Marca</label>
                                    <input type="text" class="form-control" name="marca" required="" value="{{$viatura->marca}}">
                                    <span class="error-message text-danger" id="marca-error"></span>
                                </div>
                            </div>
                            <div class ="col-6">
                                <div class="mb-3">
                                    <label for="modelo" class="form-label">Modelo</label>
                                    <input type="text" class="form-control" name="modelo" required="" value="{{$viatura->modelo}}">
                                    <span class="error-message text-danger" id="modelo-error"></span>
                                </div>
                            </div>
                            <div class="row">

                            <div class ="col-12">
                                <div class="mb-3">
                                    <label for="estado" class="form-label">Estado do Veiculo</label>
                                    <select name="status" id="" class="form-control" required="">
                                        <option value="close">Em Manutenção</option>
                                        <option value="open">Em Funcionamento</option>
                                    </select>
                                   
                                </div>
                            </div>

                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="descricao" class="form-label">Descrição</label>
                                    <textarea class="form-control" name="descricao" id="descricao" cols="10" rows="5" style="resize: none;" placeholder="Descrição suscinta do estado do veiculo" required="" >{{$viatura->descricao}}</textarea>
                                    <span class="error-message text-danger" id="descricao-error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                        <button class="btn btn-primary btn-sm" data-bs-dismiss="modal">Actualizar</button>
                       
                    </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


