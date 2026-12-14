<!--  Task details modal -->
<div class="modal fade task-modal-content" id="info_detail_apoio{{ $objecto->id }}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">{{ $objectivo->objectivo }} <span class="badge bg-danger ms-2"></span></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
                <div class="p-2">
                   
                    <div class="row">
                        @if ($tarefas->where('colaborador','=',$colaborador->id)->count() == 0)

                        <h5 class="text-danger">Ainda Não Foram definidas tarefas referente a este objectivo</h5>

                        @else
                        <table class="table table-centered mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Tarefas</th>
                                <th>status</th>
                            </tr>
                        </thead>
                        <tbody>
                           
                        
                        

                        @foreach ($tarefas as $tarefa)

                        @if ($tarefa->colaborador == $colaborador->id && $tarefa->objectivo== $objecto->objectivo)

                        <tr>
                                <td>{{ $tarefa->tarefa }}</td>
                                <td>{{ $tarefa->execucao }}%</td>
                            </tr>
                            
                        @endif
                            
                        @endforeach

                        </tbody>
                        </table>

                            
                        @endif
                        
                        
                       
                    </div>
                    <!-- end row-->
                    @if ($tarefas->where('colaborador','=',$colaborador->id)->count() == 0)
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('delete_objecto_ap') }}" enctype="multipart/form-data"> 
                        @csrf
                        <input type="hidden" name="objectivo" value="{{ $objecto->id }}">

                        <div class="tab-content">
                            <div class="tab-pane show active" id="home-b1">
                                
                                <div class="text-end">
                                    
                                    <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </div>
                                </div> 
                            </div>
                           
                        </div>
                    </form>
                    
                    
                    
                    @endif

                   
                   

                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
