<div class="modal fade task-modal-content" id="info_dir_obj{{$colaborador->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Informação do Colaborador</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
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
                </div>

            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->