<div class="modal fade task-modal-content" id="tarefas_atraso{{$objectivo->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Adicionando nova Tarefa</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add_tarefa_atraso') }}"> 
                    @csrf
                    <input type="hidden" name="objectivo" value="{{$objectivo->id}}">
                     <input type="hidden" name="colaborador" value="{{$colaborador->id}}">
                     <input type="hidden" name="trimestre" value="{{$trimestre->id}}">
                   
                   
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        <div class="col-8">
                            <div class="mb-3">
                                <label class="control-label form-label">Tarefa</label>
                                <textarea class="form-control" placeholder="Coloque a Tarefa" type="text" name="tarefa" id="event-title" required="" style="resize:none"></textarea>
                                <div class="invalid-feedback">Por favor colocar a tarefa</div>
                            </div>
                        </div>

                         <div class="col-4">
                            <div class="mb-3">
                                <label class="control-label form-label">Percentagem de Conclusão %</label>
                                <select name="percentagem" id="" min="5" max="100" class="form-control">
                                    <option value="5">5%</option>
                                    <option value="10">10%</option>
                                    <option value="15">15%</option>
                                    <option value="20">20%</option>
                                    <option value="25">25%</option>
                                    <option value="30">30%</option>
                                    <option value="35">35%</option>
                                    <option value="40">40%</option>
                                    <option value="45">45%</option>
                                    <option value="50">50%</option>
                                    <option value="55">55%</option>
                                    <option value="60">60%</option>
                                    <option value="70">70%</option>
                                    <option value="75">75%</option>
                                    <option value="80">80%</option>
                                    <option value="85">85%</option>
                                    <option value="90">90%</option>
                                    <option value="95">95%</option>
                                    <option value="100">100%</option>
                                </select>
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






