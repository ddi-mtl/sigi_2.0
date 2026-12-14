<!-- Compose Modal -->
<div id="justificar_preview{{$falta->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Anexos da Justificação</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                
                <table class="table table-bordered table-centered mb-0">
    <thead>
        @if($anexos->where('falta', $falta->id)->count() > 0)
        <tr>
            <th>Anexo</th>
            <th class="text-center">Opções</th>
        </tr>
        @else
        <h4><i class="text-secondary">Sem Ficheiros Anexados...</i></h4>
        @endif
    </thead>
    <tbody>
        @php 
        $count = 0;
        @endphp

        @foreach($anexos as $anexo)
        @if($anexo->falta == $falta->id)
        <tr>
            <td class="table-user">
                @php 
                $count++;
                @endphp
                <a href="{{ route('/preview-anexoo/', ['filename' => $anexo->anexo]) }}" target="_blank"><i class="text-primary">Anexo {{$count}}</i></a>
   
            </td>
            <td class="table-action text-center">
                <form method="POST" action="{{ route('coordenador.justifica.anexo.delete') }}">
                    @csrf
                    <input type="hidden" name="anexo" value="{{$anexo->id}}">
                    <button class="btn btn-link btn-sm" type="submit">
                        <i class="mdi mdi-delete text-danger me-1"></i>
                        <span class="text-danger">Apagar</span>
                    </button>
                </form>
            </td>
        </tr>
        @endif
        @endforeach
    </tbody>
</table>



                <hr>
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('coordenador.justifica.anexo') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="falta" value="{{$falta->id}}">
                       
                      
                        <div class="row">
                            <div class="col-8">
                                <div class="mb-3">
                                  
                                    <label for="ficheiro" class="form-label">Anexar Ficheiros</label>
                            <input type="file" class="form-control" name="ficheiros[]" multiple required>

                                  
                              
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="mb-3">
                                    
                                <label for="ficheiro" class="form-label">Confirm</label>
                               
                               <button type="submit" class="btn btn-primary"><i class="mdi mdi-send me-1"></i> Anexar</button>
                                
                             
                               
                                   
                                </div>
                            </div>
                        </div>
                       

                       
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->




