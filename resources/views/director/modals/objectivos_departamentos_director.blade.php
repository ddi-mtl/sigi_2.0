<div class="modal fade task-modal-content" id="objectivos_departamentos_director{{$departamento->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true"> 
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Objectivos de {{$departamento->departamento}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Objectivos</label>
                                <ol>

                               
                               
                                    @foreach($objectivos as $objectivo)
                                    @if ($objectivo->departamento == $departamento->id || $objectivo->departamento == 0)
                                   
                                    
                                    <li>{{$objectivo->objectivo}}</li>
                                   
                                    @endif
                                    @endforeach

                                    </ol>
                               
                               
                            </div>
                        </div>
                        
                       
                    </div>
                  
                </div>
           
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->