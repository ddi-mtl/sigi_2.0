<div class="modal fade task-modal-content" id="add_objectivo_apoio{{$trimestre->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Adicionar novo Objectivo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add_objectivo_apoio') }}" enctype="multipart/form-data"> 
                    @csrf
                    @foreach ($direccaos as $direccao)
                    <input type="hidden" name="direccao" value="{{ $direccao->id }}">
                    @endforeach
                    <input type="hidden" name="trimestre" value="{{$trimestre->id}}">

                  
                   
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Alinhamento estratégico</label>
                                <select class="form-select" name="estrategia" id="event-category" required="">
                                    <option >Selecione uma estratégia</option>
                                    @foreach ($estrategias as $estrategia)

                                    <option value="{{ $estrategia->id }}">{{ $estrategia->estrategia }}</option>
                                        
                                    @endforeach
                                    
                                </select>
                                <div class="invalid-feedback">Por favor escolha uma estratégia</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Escolher departamento</label>
                                <select class="form-select" name="departamento" id="event-category" required="">
                                    <option value="0">Todos departamentos</option>
                                    @foreach ($departamentos as $departamento)

                                    <option value="{{ $departamento->id }}">{{ $departamento->departamento }}</option>
                                        
                                    @endforeach
                                    
                                </select>
                                <div class="invalid-feedback">Por favor escolha uma estratégia</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Objectivo</label>
                                <textarea class="form-control" placeholder="Coloque o email corporativo" type="email" name="objectivo" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar o email</div>
                            </div>
                        </div>
                       
                    </div>
                    <div class="row">

                        <div class="col-4">
                            <div class="mb-3">
                                <label class="control-label form-label">Padrao de desempenho</label>
                                <textarea class="form-control" placeholder="O que pretende atingir ?" type="text" name="padrao" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar o padrao de desempenho</div>
                            </div>
                        </div>
						<div class="col-4">
                            <div class="mb-3">
                                <label class="control-label form-label">Prazo de execução</label>
                                <textarea class="form-control" placeholder="Em Quantos dias se pretende executar ?" type="text" name="prazo" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar o prazo de execucao</div>
                            </div>
                        </div>
						
						<div class="col-4">
                            <div class="mb-3">
                                <label class="control-label form-label">Indicador de desempnho</label>
                                <textarea class="form-control" placeholder="Instrumento de medição para controlar metas" type="text" name="indicador" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar o indicador de desempenho</div>
                            </div>
                        </div>
                       
                    </div>
                    
                  
                    <div class="row">
                        <div class="col-6">
                           
                        </div>
                        <div class="col-6 text-end">
                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="btn-save-event">Adicionar</button>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->