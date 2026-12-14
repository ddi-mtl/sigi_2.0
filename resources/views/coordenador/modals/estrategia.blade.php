<div class="modal fade task-modal-content" id="estrategia" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Transferir Objectivos</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('apoio_estrategia') }}" enctype="multipart/form-data"> 
                   
                   @csrf
                
                   
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                     
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Estratégia </label>

                                <textarea name="estrategia" id="" placeholder="coloque uma pequena estratégia" class="form-control"></textarea>
                                <div class="invalid-feedback">Por favor selecione um trimestre</div>
                            </div>
                        </div>
                       
                       
                       
                    </div>
                   
                    
                  
                    <div class="row">
                        <div class="col-6">
                           
                        </div>
                        <div class="col-6 text-end">
                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="btn-save-event">Transferir</button>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->