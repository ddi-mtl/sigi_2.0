<link rel="stylesheet" type="text/css" href="http://keith-wood.name/css/jquery.signature.css">
<div class="modal fade task-modal-content" id="agregado_detail{{$agregado->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Editar Informações do Agregado</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('agregados') }}" enctype="multipart/form-data">  
                    @csrf
                    <input type="hidden" name="opt" value="edit">

                    <input type="hidden" name="agregado" value="{{ htmlspecialchars($agregado->id, ENT_QUOTES, 'UTF-8') }}"> 
                <div class="modal-body px-4 pb-4 pt-0">
                <div class="row">
                        
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Nome do Agregado</label>
                                <input type="text" class="form-control" name="agregados" value="{{$agregado->agregado}}">
                                <div class="invalid-feedback">Por favor colocar nome valido</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Grau de Parentesco</label>
                                <select name="grau" id="" class="form-control" required="">
                                    <option value="">Seleção obrigatória</option>
                                    @if(($agregados->where('grau','companheira'))->count() == 0 || ($agregados->where('grau','companheiro'))->count() )
                                    @if(Auth::user()->genero == 'masculino')
                                    <option value="companheira">Esposa</option>
                                    @else
                                    <option value="companheiro">Esposo</option>
                                    @endif
                                    @endif
                                   


                                    <option value="filho(a)">Filho/Filha</option>
                                    @if(($agregados->where('grau','pais'))->count() < 2)
                                    <option value="pais">Pai/Mãe</option>
                                    @endif
                                   
                                    <option value="irmao(ã)">Irmao/Irmã</option>
                                    <option value="outro">Outro</option>
                                </select>
                                <div class="invalid-feedback">Por favor selecione correctamente</div>
                            </div>
                        </div>
                       
                    </div>
                    <div class="row">
                        
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Idade do Agregado</label>
                                <input type="date" class="form-control" name="idade" value="{{$agregado->idade}}" required="">
                                <div class="invalid-feedback">Por favor colocar uma data válida</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Documento de verificação do grau</label>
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
            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('agregados') }}" enctype="multipart/form-data">  
                    @csrf
                    <input type="hidden" name="opt" value="delete">

                    <input type="hidden" name="agregado" value="{{ htmlspecialchars($agregado->id, ENT_QUOTES, 'UTF-8') }}"> 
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
