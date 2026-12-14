<link rel="stylesheet" type="text/css" href="http://keith-wood.name/css/jquery.signature.css">
<div class="modal fade task-modal-content" id="signature" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Adicionando Assinatura Digital</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('signature') }}" enctype="multipart/form-data">  
                    @csrf

                    <input type="hidden" name="colaborador" value="{{ htmlspecialchars($colaborador->id, ENT_QUOTES, 'UTF-8') }}"> 
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Assinatura</label>
                                <input type="file" class="form-control" name="signature">
                                <div class="invalid-feedback">Por favor colocar a tarefa</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Extensão</label>
                                <input type="text" class="form-control" name="extensao" required="">
                                <div class="invalid-feedback">Por favor colocar a tarefa</div>
                            </div>
                        </div>
                       
                    </div>
                   
                  
                    <div class="row">
                        <div class="col-6">
                           
                        </div>
                        <div class="col-6 text-end">
                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Limpar</button>
                            <button type="submit" class="btn btn-success" id="btn-save-event">Salvar</button>
                        </div>
                    </div>
                </div>
            </form>
            
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
