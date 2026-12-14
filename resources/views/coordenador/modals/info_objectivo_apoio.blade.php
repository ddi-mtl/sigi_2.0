 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="info_objectivo_apoio{{ $objectivo->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Informação do objectivo</h4>
               
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              
                <div class="p-2">
                    <h5 class="mt-0">objectivo:</h5>
                   
                    <p class="text-muted mb-4">
                     {{ $objectivo->objectivo }}
                    </p>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5>colaboradores</h5>
                                <p>56 executando o objectivo</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5>Departamento</h5>
                                @if ($objectivo->departamento == 0)
                                    
                                    <p>Todos Departamentos</p>
                                @else
                                @foreach ($departamentos as $departamento)

                                @if ($departamento->id == $objectivo->departamento)

                                <p>{{ $departamento->departamento }}</p>
                                    
                                @endif
                                    
                                @endforeach
                                
                                @endif
                                
                            </div>
                        </div>
                        

                       
                            
                     
                       
                    </div>
                    <!-- end row-->
<hr>
                   
                    <div class="tab-content">
                        <div class="tab-pane show active" id="home-b1">
                            <div class="row">
                              
                                    
                                  
                                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('update_objectivo_apoio') }}" enctype="multipart/form-data"> 
                                            @csrf
                                            <input type="hidden" name="obj" value="{{ $objectivo->id }}">
                                            <input type="hidden" name="option" value="update">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="mb-3">
                                                        <label class="control-label form-label">Objectivo</label>
                                                        <textarea class="form-control" placeholder="Coloque o nome do colaborador" type="text" name="objectivo" id="event-title" required="" value="{{ $objectivo->objectivo }}" style="resize:none">{{ $objectivo->objectivo }}</textarea>
                                                        <div class="invalid-feedback">Por favor introduza um nome válido</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="mb-3">
                                                        <label class="control-label form-label">Escolher departamento</label>
                                                        <select class="form-select" name="departamento" id="event-category" required="">
                                                            <option value="{{ $objectivo->departamento }}">
                                                               
                                                                @foreach ($departamentos as $departamento)
            
                                                                @if ($departamento->id == $objectivo->departamento)
            
                                                                {{ $departamento->departamento }}
                                                                    
                                                                @endif
                                                                    
                                                                @endforeach
                                                            </option>
                                                            <option value="0">Todos departamentos</option>
                                                            @foreach ($departamentos as $departamento)
                        
                                                            <option value="{{ $departamento->id }}">{{ $departamento->departamento }}</option>
                                                                
                                                            @endforeach
                                                            
                                                        </select>
                                                        <div class="invalid-feedback">Por favor escolha uma estratégia</div>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                            <div class="row">
                                            <div class="col-6">
                                                    <div class="mb-3">
                                                        <label class="control-label form-label">Redefinir Estratégia</label>
                                                        <select class="form-select" name="estrategia" id="event-category" required="">
                                                            <option value="{{ $objectivo->estrategia }}">
                                                              
                                                                @foreach($estrategias as $estrategia)
                                                                @if($objectivo->estrategia == $estrategia->id)
                                                                {{ $estrategia->estrategia }}
                                                                @endif
                                                                @endforeach
                                                            </option>
                                                            @foreach ($estrategias as $estrategia)
                        
                                                            <option value="{{ $estrategia->id }}">{{ $estrategia->estrategia }}</option>
                                                                
                                                            @endforeach
                                                            
                                                        </select>
                                                        <div class="invalid-feedback">Por favor escolha uma estratégia</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="mb-3">
                                                        <label class="control-label form-label">Transferir Objectivo</label>
                                                        <select class="form-select" name="transferir" id="event-category" required="">
                                                            <option value="{{ $objectivo->estrategia }}">
                                                              
                                                                @foreach($trimestres as $trimestre)
                                                                @if($trimestre->id == $objectivo->trimestre)
                                                                {{ $objectivo->trimestre }}º trimestre({{ $trimestre->ano }})
                                                                @endif
                                                                @endforeach
                                                            </option>
                                                            @foreach ($trimestres as $trimestre)

                                                            @if ($trimestre->status != 'close')

                                                            <option value="{{ $trimestre->id }}">{{ $trimestre->trimestre }}º({{ $trimestre->ano }})</option>
                                                                
                                                            @endif
                        
                                                            
                                                                
                                                            @endforeach
                                                            
                                                        </select>
                                                        <div class="invalid-feedback">Por favor escolha uma estratégia</div>
                                                    </div>
                                                </div>
                                               
                                               
                                            </div>
                                            
                                           
                                            <div class="text-end">
                                             
                                                    <div class="col-12">
    
                                                        <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                                            <button type="submit" class="btn btn-primary btn-sm"> <i class="mdi mdi-update"></i> Actualizar</button>
                                                        </div>
    
                                                    </div>
                                              
                                               
                                            </div>
            
                                        </form>
                                      
                                 




                                            <form class="form" action="{{ route('update_objectivo_apoio')}}" role="form" method="POST">
                                                @csrf
                                                
                                                <input type="hidden" name="obj" value="{{ $objectivo->id }}">
                                                <input type="hidden" name="option" value="delete">
                                               
                                                <div class="text-end">
                                                    
                                                    <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                                        <button type="submit" class="btn btn-danger btn-sm"> <i class="mdi mdi-delete"></i> Eliminar</button>
                                                    </div>
                                                </div>
                
                                            </form>

                                      

                               
                            </div>
                           
                           
                      
                        </div>
                    </div>
                    <hr>
                    

                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->