 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="update_recibo{{$recibo->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Actualizando Recibo de Sálario</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    
               
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('recibo.send') }}" enctype="multipart/form-data"> 
                        @csrf
                        <input type="hidden" name="recibo" value="{{$recibo->id}}">
                    <div class="modal-body px-4 pb-4 pt-0">

                    <input type="hidden" name="colaborador" value="{{$colaborador->id}}">
                    <input type="hidden" name="action" value="update">
                    @foreach($actuals as $actual)
                          
                          <input type="hidden" name="ano" value="{{$actual->id}}">
                  @endforeach
                  @foreach($currents as $current)
                        <input type="hidden" name="mes" value="{{$current->id}}">
                @endforeach
                   
                        
                        <div class="row">
                        <div class="col-12">
                        <div class="mb-3">
                            <label class="control-label form-label">Carregar Ficheiro de Recibo</label>
                            <input class="form-control" placeholder="carregue o ficheiro" type="file" name="pdf" id="event-title" required="" accept="application/pdf">
                            <div class="invalid-feedback">Por favor carregar ficheiro de recibo salarial referente ao mês de ...</div>
                        </div>
                    </div>

                           
                        </div>
                        <div class="row">
                            <div class="col-6">
                               
                            </div>
                            <div class="col-6 text-end">
                                <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success" id="btn-save-event">Actualizar</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->