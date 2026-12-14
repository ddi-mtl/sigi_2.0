<div class="modal fade task-modal-content" id="feedback" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Dar Feed Back do Seu Resultado Final</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('coordenador_feedback') }}"> 
                    @csrf
                  
                   <input type="hidden" name="colaborador" value="{{$resultado->colaborador}}">
                    <input type="hidden" name="trimestre" value="{{$resultado->trimestre}}">
                     <input type="hidden" name="obs" value="sem">
                   
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">

                     <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Feed Back</label>
                               <select class="form-control" name="feedback">
                               <option value="Positivo"> Concordo Com O Meu Resultado Final</option>
                                <option value="Negativo"> Não Concordo Com O Meu Resultado Final</option>
                                 <option value="Razoavel"> Aceito Mas Poderia Ter Sido melhor</option>
                               </select>
                                <div class="invalid-feedback">Por favor De Seu feed Back</div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Motivo</label>
                                <textarea class="form-control" placeholder="Coloque O Motivo do Seu Feedback Do Resultado Final" type="email" name="motivo" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar a tarefa</div>
                            </div>
                        </div>
                       
                    </div>
                   
                  
                    <div class="row">
                        <div class="col-6">
                           
                        </div>
                        <div class="col-6 text-end">
                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="btn-save-event">Concluir</button>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->