 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="info_recibo{{ $colaborador->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Informação do Recibo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              
                <div class="p-2">
                   
                    <div class="tab-content">
                        <div class="tab-pane show active" id="home-b1">
                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('update_colaborador') }}" enctype="multipart/form-data"> 
                                @csrf
                                <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                <input type="hidden" name="option" value="update">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="control-label form-label">Nome do colaborador</label>
                                            <input class="form-control" placeholder="Coloque o nome do colaborador" type="text" name="name" id="event-title" required="" value="{{ $colaborador->name }}">
                                            <div class="invalid-feedback">Por favor introduza um nome válido</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="control-label form-label">Email corporativo</label>
                                            <input class="form-control" placeholder="Coloque o email corporativo" type="email" name="email" id="event-title" required="" value="{{ $colaborador->email }}">
                                            <div class="invalid-feedback">Por favor colocar o email</div>
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="row">
                                    
                                   
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label class="control-label form-label">Genero</label>
                                            <select class="form-select" name="genero" id="event-category" required="">
                                                <option value="femenino" selected="">Femenino</option>
                                                <option value="masculino">Masculino</option>
                                            </select>
                                            <div class="invalid-feedback">Por favor selecione um  genero</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label class="control-label form-label">Função do colaborador</label>
                                            <input class="form-control" placeholder="Coloque a palavra passe" type="text" name="funcao" id="event-title" required="" value="{{ $colaborador->funcao }}">
                                            <div class="invalid-feedback">Por favor colocar o nome</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label class="control-label form-label">carregar imagem</label>
                                            <input class="form-control" placeholder="Coloque a palavra passe" type="file" name="avatar" id="event-title" required="" accept="image/*">
                                            <div class="invalid-feedback">Por favor carrgue um arquivo</div>
                                        </div>
                                    </div>
                                   
                                </div>
                               
                                <div class="text-end">
                                    <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                        <button type="submit" class="btn btn-primary btn-sm"> <i class="mdi mdi-pencil"></i> Actualizar</button>
                                    </div>
                                </div>

                            </form>
                            					
                      
                        </div>
                    </div>

                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->