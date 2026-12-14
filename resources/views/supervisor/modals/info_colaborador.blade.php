 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="info_colaborador{{ $colaborador->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Informação do colaborador</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              
                <div class="p-2">
                    <h5 class="mt-0">Descrição:</h5>
                   
                    <p class="text-muted mb-4">
                      Aqui Vai uma breve descrição das habilidades do colaborador que melhor o destacam
                    </p>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-4" id="tooltip-container">
                                <h5>Nome completo</h5>
                                <a href="javascript:void(0);" data-bs-container="#tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top" title="Mat Helme" class="d-inline-block">
                                    <img src="{{asset('assets/images/users/' .$colaborador->avatar)}}" class="rounded-circle avatar-xs" alt="friend">
                                </a> {{ $colaborador->name }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Função</h5>
                                <p>{{ $colaborador->funcao }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Departamento</h5>
                                <p>{{ $mapaDepartamentos->get(optional($colaborador->meu)->departamento, 'Não definido') }}</p>
                            </div>
                        </div>
                        

                       
                            
                     
                       
                    </div>
                    <!-- end row-->
<hr>
                   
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
                                                <option value="femenino" {{ $colaborador->genero == 'femenino' ? 'selected' : '' }}>Femenino</option>
                                                <option value="masculino" {{ $colaborador->genero == 'masculino' ? 'selected' : '' }}>Masculino</option>
                                            </select>
                                            <div class="invalid-feedback">Por favor selecione um  genero</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label class="control-label form-label">Departamento</label>
                                            <select class="form-select" name="departamento">
                                                <option value="0">Não definido</option>
                                                @foreach($departamentos as $dep)
                                                    <option value="{{ $dep->id }}"
                                                        {{ optional($colaborador->meu)->departamento == $dep->id ? 'selected' : '' }}>
                                                        {{ $dep->departamento }}
                                                    </option>
                                                @endforeach
                                            </select>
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
                                            <input class="form-control" placeholder="Coloque a palavra passe" type="file" name="avatar" id="event-title" accept="image/*">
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
                            					<div class="tab-content">
                        <div class="tab-pane show active" id="home-b1">
                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('update_pass') }}" enctype="multipart/form-data"> 
                                @csrf
                                <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label class="control-label form-label">Nova Palavra Passe</label>
                                            <input class="form-control" placeholder="Coloque a password" type="password" name="password" id="event-title" required="">
                                            <div class="invalid-feedback">Por favor introduza uma password válida</div>
                                        </div>
                                    </div>
									<div class="col-4">
                                        <div class="mb-3">
                                            <label class="control-label form-label">Repetir Palavra Passe</label>
                                            <input class="form-control" placeholder="Coloque a password" type="password" name="r_password" id="event-title" required="">
                                            <div class="invalid-feedback">Por favor introduza uma password válida</div>
                                        </div>
                                    </div>
									<div class="col-4">
                                    <div class="mb-3">
                                            <br>
                                            <button type="submit" class="btn btn-primary btn-sm"> <i class="mdi mdi-update"></i> Redefinir</button>
                                        </div>
									
                                    </div>
                                    
                                   
                                </div>
                                
        
                            </form>
							</div>
						</div>
                            <form class="form" action="{{ route('update_colaborador')}}" role="form" method="POST">
                                @csrf
                                
                                <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                <input type="hidden" name="option" value="delete">
                               
                                <div class="text-end">
                                    
                                    <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                        <button type="submit" class="btn btn-danger btn-sm"> <i class="mdi mdi-delete"></i> Eliminar</button>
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