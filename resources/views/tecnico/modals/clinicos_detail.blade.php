<link rel="stylesheet" type="text/css" href="http://keith-wood.name/css/jquery.signature.css">
<div class="modal fade task-modal-content" id="clinicos_detail{{$clinico->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Editar Quadro Clinico</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('clinico.add') }}" enctype="multipart/form-data">  
                    @csrf
                    <input type="hidden" name="opt" value="edit">

                    <input type="hidden" name="clinico" value="{{ htmlspecialchars($clinico->id, ENT_QUOTES, 'UTF-8') }}"> 
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Quadro Médico</label>
                                <input type="text" class="form-control" name="quadro" placeholder="Coloque um quadro médico" value="{{$clinico->quadro}}" required="">
                                <div class="invalid-feedback">Por favor colocar estado de quadro médico válido</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Anexo</label>
                                <input type="file" class="form-control" name="anexo">
                                <div class="invalid-feedback">Por favor colocar um ficheiro válido</div>
                            </div>
                        </div>
                       
                    </div>
                   

                  
                    <div class="row">
                        <div class="col-6">
                           
                        </div>
                        <div class="col-6 text-end">
                           
                            <button type="submit" class="btn btn-success" id="btn-save-event">Actualizar</button>
                        </div>
                    </div>
                </div>
            </form>
            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('clinico.add') }}" enctype="multipart/form-data">  
                    @csrf
                    <input type="hidden" name="opt" value="delete">

                    <input type="hidden" name="clinico" value="{{ htmlspecialchars($clinico->id, ENT_QUOTES, 'UTF-8') }}"> 
                <div class="modal-body px-4 pb-4 pt-0">
                   
                    <div class="row">
                        <div class="col-6">
                           
                        </div>
                        <div class="col-6 text-end">
                           
                            <button type="submit" class="btn btn-danger" id="btn-save-event">Apagar</button>
                        </div>
                    </div>
                </div>
            </form>
           
            
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
