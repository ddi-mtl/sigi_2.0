 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="add_colaborador" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Adicionar Novo Colaborador</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    
               
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add_colaborador') }}" enctype="multipart/form-data"> 
                        @csrf
                    <div class="modal-body px-4 pb-4 pt-0">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="control-label form-label">Nome do colaborador</label>
                                    <input class="form-control" placeholder="Coloque o nome do colaborador" type="text" name="name" id="event-title" required="">
                                    <div class="invalid-feedback">Por favor introduza um nome válido</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="control-label form-label">Email corporativo</label>
                                    <input class="form-control" placeholder="Coloque o email corporativo" type="email" name="email" id="event-title" required="">
                                    <div class="invalid-feedback">Por favor colocar o email</div>
                                </div>
                            </div>
                           
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="control-label form-label">Palavra passe</label>
                                    <input class="form-control" placeholder="Coloque a palavra passe" type="password" name="password" id="event-title" required="">
                                    <div class="invalid-feedback">Por favor colocar a palavra passe</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="control-label form-label">Repetir Palavra passe</label>
                                    <input class="form-control" placeholder="Coloque a palavra passe" type="password" name="senha" id="event-title" >
                                    <div class="invalid-feedback">Por favor repetir a palavra passe</div>
                                </div>
                            </div>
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
                           
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="control-label form-label">Função do colaborador</label>
                                    <input class="form-control" placeholder="Coloque a palavra passe" type="text" name="funcao" id="event-title" required="">
                                    <div class="invalid-feedback">Por favor colocar o nome</div>
                                </div>
                            </div>
                           
                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="control-label form-label">Carregar imagem <small class="text-muted">(opcional)</small></label>
                                    <input class="form-control" type="file" name="avatar" id="event-avatar" accept="image/*">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="control-label form-label">Cargo que exerce</label>
                                    <select class="form-select" name="role_id" id="event-category" required="">
                                        <option value="2">Director</option>
                                        <option value="3">Chefe de departamento</option>
                                        <option value="4">Coordenador</option>
                                        <option value="5">Técnico</option>
                                        <option value="5">Auxiliar</option>
                                        <option value="6">Prestador de Serviço</option>
                                        <option value="7">Estágiario</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor selecione um  cargo</div>
                                </div>
                            </div>
                           
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="control-label form-label">Departamento</label>
                                    <select class="form-select" name="departamento">
                                        <option value="0">Não definido</option>
                                        @foreach($departamentos as $dep)
                                            <option value="{{ $dep->id }}">{{ $dep->departamento }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                               
                            </div>
                            <div class="col-6 text-end">
                                <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success" id="btn-save-event">Adicionar</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->