<div class="modal fade task-modal-content" id="ajustar_tarefa{{ $objecto->objectivo }}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Ajustando Peso das Tarefas</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('ajustar_tarefa_coordenador') }}"> 
                    @csrf
                    <input type="hidden" name="objectivo" value="{{ $objecto->objectivo }}">
                    <input type="hidden" name="opt" value="ajustar">
                   
                   
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        @foreach ($tarefas as $tarefa)

                        @if ($tarefa->objectivo == $objecto->objectivo && $tarefa->colaborador == Auth::user()->id)
                        
                        <input type="hidden" name="tarefa[]" value="{{ $tarefa->id }}">
						 <div class="col-4">
                            <div class="mb-3">
                                <label class="control-label form-label">{{ $tarefa->tarefa }}</label>
                                <input  class="form-control" placeholder="" type="number" name="peso[]" id="event-title" required="" value="{{$tarefa->peso}}">
                                <div class="invalid-feedback">Por favor colocar o peso da tarefa</div>
                            </div>
                        </div>
						 @endif
                            
                        @endforeach
                       
                    </div>
                   
                  
                    <div class="row">
                        <div class="col-6">
                            
                          
                        </div>
                        <div class="col-6 text-end">
                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="btn-save-event">Ajustar</button>
                        </div>
                    </div>
                </div>
            </form>
            <form class="form" action="{{ route('ajustar_tarefa_coordenador') }}" role="form" method="POST">
                @csrf
                <input type="hidden" name="objectivo" value="{{ $objecto->objectivo }}">
                <input type="hidden" name="opt" value="igualar">

                @foreach ($tarefas as $tarefa)

                        @if ($tarefa->objectivo == $objecto->objectivo && $tarefa->colaborador == Auth::user()->id)
                        <input type="hidden" name="tarefa[]" value="{{ $tarefa->id }}">
						 
						 @endif
                            
                        @endforeach
               
                <div class="row">
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary" id="btn-save-event">Igualar</button>
                      
                    </div>
                    <div class="col-6 text-end">
                        
                        
                    </div>
                </div>

            </form>
      
            
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->