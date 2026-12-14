 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="update_task{{$tarefa->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Descrição da Tarefa</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

               <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        <div class="col-4">
                            <div class="mb-3">
                           
                                <label class="control-label form-label">Objectivo</label>
                                <p class="form-control">

                                @foreach ($objectivos as $objectivo)
                                        @if ($objectivo->id == $tarefa->objectivo)
                                         {{ $objectivo->objectivo }}
                                         @endif
                                    @endforeach
                                
                                .</p>
                                <div class="invalid-feedback">Por favor introduza um nome válido</div>
                           
                                
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="control-label form-label">Tarefa</label>
                                <p class="form-control">{{ $tarefa->tarefa }}.</p>
                                <div class="invalid-feedback">Por favor introduza um nome válido</div>
                             </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="control-label form-label">Nivel de Execucao:({{ $tarefa->execucao }}%)</label>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: {{ $tarefa->execucao }}%">
                                    </div>
                                </div>
                                <div class="invalid-feedback">Por favor colocar o nivel</div>
                            </div>
                         </div>
                           
                        </div>
                    </div>
                   <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#home-b1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                Actualizar Dados da Tarefa
                            </a>
                        </li>
                       
                    </ul>
                    
               
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('update_tarefa') }}" enctype="multipart/form-data"> 

                    @csrf
                    <input type="hidden" name="task" value="{{ $tarefa->id }}">
                    <div class="modal-body px-4 pb-4 pt-0">

                        <div class="row">
                           
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="control-label form-label">Tarefa</label>
                                    <textarea class="form-control" name="tarefa" style="resize:none">{{ $tarefa->tarefa }}</textarea>
                                    <div class="invalid-feedback">Por favor selecione uma Execução</div>
                                </div>
                            </div>
                           
                        </div>
                        
                        <div class="row">
                           
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="control-label form-label">Actualizar Nivel de Execução</label>
                                    <select class="form-select" name="execucao" id="event-category">
                                        <option value="{{ $tarefa->execucao }}" selected>{{$tarefa->execucao}}%</option>
                                        <option value="0">0%</option>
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
                                        <option value="65">65%</option>
                                        <option value="70">70%</option>
                                        <option value="75">75%</option>
                                        <option value="80">80%</option>
                                        <option value="85">85%</option>
                                        <option value="90">90%</option>
                                        <option value="95">95%</option>
                                        <option value="100">100%</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor selecione uma Execução</div>
                                </div>
                            </div>
                           
                        </div>
                        <div class="row">

                             <div class="col-6">
                                <div class="mb-3">
                                    <label class="control-label form-label">Carregar Imagem</label>
                                    <input class="form-control" placeholder="Coloque a palavra passe" type="file" name="avatar" id="event-title" accept="image/*">
                                    <div class="invalid-feedback">Por favor colocar o nome</div>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="control-label form-label">Descrição Sintética da evidencia</label>
                                     <textarea class="form-control" placeholder="" id="example-textarea" name="descricao" style="resize:none" placeholder="Descrição da evidencia"></textarea>
                                    <div class="invalid-feedback">Por favor colocar o nome</div>
                                </div>
                            </div>
                           
                           
                            
                           
                        </div>
                        <div class="row">
                            <div class="col-6">
                               
                            </div>
                            <div class="col-6 text-end">
                                <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Actualizar</button>
                            </div>
                        </div>
                    </div>
                </form>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.task-modal-content').forEach(modal => {
        modal.addEventListener('shown.bs.modal', function () {
            const fileInput = modal.querySelector('input[type="file"][name="avatar"]');
            const textArea = modal.querySelector('textarea[name="descricao"]');

            fileInput.addEventListener("change", function () {
                if (fileInput.files.length > 0) {
                    textArea.setAttribute("required", "required");
                } else {
                    textArea.removeAttribute("required");
                }
            });
        });
    });
});
</script>
