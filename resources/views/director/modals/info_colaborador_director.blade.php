<div class="modal fade task-modal-content" id="single_info{{$colaborador->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Informação do Colaborador</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add_tarefa_director') }}" enctype="multipart/form-data"> 
                    @csrf
                    <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Objectivos</label>
                                <ol>

                               
                               
                                    @foreach($objectos as $objecto)
                                    @if ($objecto->colaborador == $colaborador->id)
                                    @foreach($objectivos as $objectivo)
                                    @if($objectivo->id == $objecto->objectivo)
                                    
                                    <li>{{$objectivo->objectivo}}</li>
                                    @endif
                                    @endforeach
                                    
                                    @endif
                                    @endforeach

                                    </ol>
                               
                               
                            </div>
                        </div>
                       
                    </div>
                    <label class="control-label form-label">Defindo Nova Tarefa Para {{$colaborador->name}}</label>
                    <hr>
                    
                    <div class="row">

                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Lista de Objectivos Definidos</label>
                                <select class="form-select" name="objectivo" id="" required="">

                            
                                @foreach($objectos as $objecto)
                                    @if ($objecto->colaborador == $colaborador->id && $objecto->nota <=0)
                                    @foreach($objectivos as $objectivo)
                                    @if($objectivo->id == $objecto->objectivo)
                                    
                                    <option value="{{$objectivo->id}}">{{$objectivo->objectivo}}</option>
                                    @endif
                                    @endforeach
                                    
                                    @endif
                                    @endforeach
                               

                                </select>
                                
                                <div class="invalid-feedback">Por favor colocar o padrao de desempenho</div>
                            </div>
                        </div>
						<div class="col-6">
                            <div class="mb-3">
                            <label class="control-label form-label">Tarefa</label>
                                <textarea class="form-control" placeholder="Coloque a tarefa" type="text" name="tarefa" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar a tarefa</div>
                           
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
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->