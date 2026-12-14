<div class="modal fade task-modal-content" id="transferir_objectivo_apoio{{$trimestre->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Transferir Objectivos</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('transferir_objectivo_ap') }}" enctype="multipart/form-data"> 
                    @csrf
                    @foreach ($direccaos as $direccao)
                    <input type="hidden" name="direccao" value="{{ $direccao->id }}">
                    @endforeach
                    <input type="hidden" name="trimestre" value="{{$trimestre->id}}">

                
                   
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                     <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Escolher Objectivos</label>
                                 @foreach ($objectivos as $objectivo)

                                 @if ($objectivo->trimestre == $trimestre->id)

                                 <div class="form-check mt-1">
                                    <input name="objectivos[]" type="checkbox" class="form-check-input" id="checklist1" value="{{ $objectivo->id }}">
                            <label class="form-check-label strikethrough" for="checklist1">
                                    {{ $objectivo->objectivo }}
                                </label>
                            </div>
                                     
                                 @endif
                                     
                                 @endforeach
                               
                                <div class="invalid-feedback">Por favor escolha uma estratégia</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Selecione o trimestre que pretende transferir </label>
                                <select class="form-select" name="trimestre" id="event-category" required="">
                                    <option >{{ $trimestre->trimestre }}º trimestre ({{ $trimestre->ano }})</option>
                                    @foreach ($trimestres as $trimestre)

                                    @if ($trimestre->status != 'close')

                                    <option value="{{ $trimestre->id }}">{{ $trimestre->trimestre }}º trimestre ({{ $trimestre->ano }})</option>
                                        
                                    @endif

                                   
                                        
                                    @endforeach
                                    
                                </select>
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