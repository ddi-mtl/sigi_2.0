 <!-- Compose Modal -->
 <div id="tarefas_all{{$objectivo->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">{{ $objectivo->objectivo }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <style>
                        .tablee {
                          display: table;
                          width: 100%;
                          border-collapse: collapse;
                          margin-bottom: 20px;
                        }
                      
                        .rowe {
                          display: table-row;
                        }
                      
                        .celle {
                          display: table-cell;
                          padding: 8px;
                          border: 1px solid #ddd;
                        }
                      
                        .headere {
                          font-weight: bold;
                          background-color: #f2f2f2;
                        }
                      </style>
                      
                      <div class="tablee">
                       

                        @foreach ($tarefas as $tarefa)

                        @if ($tarefa->objectivo == $objectivo->id)
                        <div class="rowe">

                        <div class="celle">{{ $tarefa->tarefa }}</div>
                        <div class="celle">{{ $tarefa->execucao }}%</div>
                    </div>
                            
                        @endif
                            
                        @endforeach
                   
                        
                       
                          
                          
                       
                        
                       
                      </div>
                      
                </div>
                
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</div>






