 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="confirma" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">AJustar Resultado Final</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    
               
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('supervisor.ajuste') }}" enctype="multipart/form-data"> 
                        @csrf
                        <input type="hidden" name="colaborador" value="{{$resultado->colaborador}}">
                        <input type="hidden" name="trimestre" value="{{$resultado->trimestre}}">
                        <input type="hidden" name="feed" value="{{$feedback->id}}">
                    <div class="modal-body px-4 pb-4 pt-0">
                        <div class="row">

                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="control-label form-label">Objectivos</label>
                                    <input class="form-control" placeholder="Coloque o nome do colaborador" type="text" name="objectivo" id="event-title" value="{{$resultado->objectivos}}">
                                    <div class="invalid-feedback">Por favor introduza o reajuste do objectivo</div>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="control-label form-label">Comportamento</label>
                                    <input class="form-control" placeholder="Coloque o email corporativo" type="text" name="comportamento" id="event-title" value="{{$resultado->comportamento}}">
                                    <div class="invalid-feedback">Por favor colocar o reajuste do comportamento</div>
                                </div>
                            </div>
                           
                        </div>
                         <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="control-label form-label">Motivo do Ajuste</label>
                                    <textarea class="form-control" placeholder="Coloque O Motivo" name="motivo" row="30" col="10" style="resize:none" required="">
                                    </textarea>
                                    <div class="invalid-feedback">Por favor introduza um nome válido</div>
                                </div>
                            </div>
                            
                        </div>
                       
                        <div class="row">
                            <div class="col-6">
                               
                            </div>
                            <div class="col-6 text-end">
                                <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btn-save-event">Ajustar</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->