<div class="modal fade task-modal-content" id="recibo{{$recibo->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Comprovativo/Recibo de Salário</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('recibo.sign') }}" enctype="multipart/form-data"> 
                    @csrf
                    <input type="hidden" name="recibo" value="{{$recibo->id}}">
                    <div class="modal-body px-4 pb-4 pt-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <iframe class="form-control" src="{{ asset('assets/images/users/' . $recibo->recibo) }}" frameborder="0" width="600" height="500"></iframe>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                            </div>
                            <div class="col-6 text-end">
                                @if($recibo->status == 'enviado')
                                <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Cancelar</button>
                           
                           <button type="submit" class="btn btn-primary" id="btn-save-event"><i class="mdi mdi-pencil"></i> Assinar Recibo</button>
                          
                           
                                @else
                                <button type="button" class="btn btn-primary me-1" data-bs-dismiss="modal">Recibo Assinado</button>
                           

                                @endif
                           
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
