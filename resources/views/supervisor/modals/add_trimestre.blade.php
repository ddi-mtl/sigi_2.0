<div class="modal fade task-modal-content" id="add_trimestre" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Adicionando novo Trimestre</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add_trimestre') }}"> 
                    @csrf
                    <input type="hidden" name="supervisor" value="{{ Auth::user()->id }}">
                   
                   
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Missão</label>
                                <textarea class="form-control" placeholder="Coloque a missao do trimestre" type="text" name="missao" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar a Missão do trimestre</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Visão</label>
                                <textarea class="form-control" placeholder="Coloque a visão" type="text" name="visao" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar a visão</div>
                            </div>
                        </div>
                       
                       
                    </div>
                    <div class="row">
                        
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Valores</label>
                                <textarea class="form-control" placeholder="Coloque o email corporativo" type="text" name="valores" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar os valores</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="control-label form-label">Orientação estratégica</label>
                                <textarea class="form-control" placeholder="Coloque o email corporativo" type="text" name="orientacao" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar a orientação</div>
                            </div>
                        </div>
                       
                       
                    </div>
                    <div class="row">
                        
                       
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Introdução</label>
                                <textarea class="form-control" placeholder="Coloque o email corporativo" type="text" name="introducao" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar a orientação</div>
                            </div>
                        </div>
                       
                       
                    </div>
                   
                    <div class="row">
                        
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="example-month" class="form-label">Inicio do trimestre</label>
                                <input class="form-control" id="example-month" type="month" name="inicio" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="example-month" class="form-label">Fim do trimestre</label>
                                <input class="form-control" id="example-month" type="month" name="fim" required>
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