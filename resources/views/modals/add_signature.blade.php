 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="add_signature" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Carregando Assinatura</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    
               
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('signature.add') }}" enctype="multipart/form-data"> 
                        @csrf
                    <div class="modal-body px-4 pb-4 pt-0">


                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                        <label class="control-label form-label">Colaborador</label>
                            
                         <select name="colaborador" id="" class="form-control" required="">
                            @foreach($apenas as $apena)
                            <option value="{{$apena->id}}">{{$apena->name}}</option>
                            @endforeach
                         </select>

                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label class="control-label form-label">Carregar Ficheiro de Assinatura</label>
                            <input class="form-control" placeholder="carregue o ficheiro" type="file" name="sign" id="event-title" required="">
                            <div class="invalid-feedback">Por favor carregue ficheiro de assinatura</div>
                        </div>
                    </div>
                </div>
                   
                        
                        
                           
                        </div>
                        <div class="row">
                            <div class="col-6">
                               
                            </div>
                            <div class="col-6 text-end">
                                <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success" id="btn-save-event">Enviar</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->