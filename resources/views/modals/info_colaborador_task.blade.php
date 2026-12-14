<div class="modal fade task-modal-content" id="single_info_task{{$colaborador->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Informação das Tarefas do colaborador</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="control-label form-label">Objectivos</label>
                                @foreach($objectos as $objecto)
                                @if ($objecto->colaborador == $colaborador->id)
                                    @foreach($objectivos as $objectivo)
                                        @if($objectivo->id == $objecto->objectivo)
                                            <div class="objective-item mb-4">
                                                <h5 class="objective-title bg-light p-2 rounded">
                                                    <i class="mdi mdi-target me-1"></i>
                                                    {{ $objectivo->objectivo }}
                                                </h5>
                                                
                                                <div class="tasks-container">
                                                    @foreach($tarefas as $tarefa)
                                                        @if($tarefa->objectivo == $objectivo->id && $tarefa->colaborador == $colaborador->id)
                                                            <div class="task-card mb-3 p-3 border rounded">
                                                                <div class="row align-items-center">
                                                                    <!-- Tarefa -->
                                                                    <div class="col-md-5 mb-2 mb-md-0">
                                                                        <div class="d-flex align-items-center">
                                                                            <i class="mdi mdi-checkbox-blank-circle-outline text-muted me-2"></i>
                                                                            <span>{{ $tarefa->tarefa }}</span>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <!-- Progresso -->
                                                                    <div class="col-md-4 mb-2 mb-md-0">
                                                                        <div class="progress-container">
                                                                            <div class="progress progress-sm">
                                                                                <div class="progress-bar bg-{{ $tarefa->execucao == 100 ? 'success' : 'warning' }}" 
                                                                                     role="progressbar" 
                                                                                     style="width: {{ $tarefa->execucao }}%" 
                                                                                     aria-valuenow="{{ $tarefa->execucao }}" 
                                                                                     aria-valuemin="0" 
                                                                                     aria-valuemax="100">
                                                                                </div>
                                                                            </div>
                                                                            <small class="text-muted">{{ $tarefa->execucao }}% concluído</small>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <!-- Ações -->
                                                                    <div class="col-md-3 text-md-end">
                                                                        <form method="POST" action="{{ route('delete_tarefa_gga') }}" class="d-inline">
                                                                            @csrf
                                                                            <input type="hidden" name="tarefa" value="{{ $tarefa->id }}">
                                                                            <button type="submit" 
                                                                                    class="btn btn-sm btn-outline-danger" 
                                                                                    onclick="return confirm('Tem certeza que deseja apagar esta tarefa?')"
                                                                                    data-bs-toggle="tooltip" 
                                                                                    title="Apagar Tarefa">
                                                                                <i class="mdi mdi-trash-can-outline"></i> Apagar
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach
                               
                               
                            </div>
                        </div>
                       
                    </div>
                   
                    <div class="row">
                        <div class="col-6">
                           
                        </div>
                        
                    </div>
                </div>
          
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<style>
    .objective-item {
        border-left: 3px solid #6c757d;
        padding-left: 10px;
    }
    
    .objective-title {
        font-size: 1.05rem;
        color: #495057;
    }
    
    .task-card {
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }
    
    .task-card:hover {
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .progress-container {
        position: relative;
    }
    
    .progress-container small {
        position: absolute;
        right: 0;
        bottom: -18px;
        font-size: 0.75rem;
    }
</style>