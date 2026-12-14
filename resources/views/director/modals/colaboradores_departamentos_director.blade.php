<div class="modal fade task-modal-content" id="colaboradores_departamentos{{$departamento->id}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true"> 
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Colaboradores da {{$departamento->departamento}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <th>
                                    Colaborador
                                </th>
                             
                                    <th>Objectivos</th>
                               
                                <th>tarefas</th>
                              
                            </thead>
                            <tbody>

                            @foreach($meus as $meu)
                               @if($meu->departamento == $departamento->id)
                               @foreach($colaboradores as $colaborador)
                               @if($meu->colaborador == $colaborador->id)
                               
                               
                               <tr>
                                    <td>{{$colaborador->name}}</td>
                                    <td>
                                       
                                        {{$objectos->where('colaborador','=',$colaborador->id)->count()}}
                                    </td>
                                    <td>
                                    {{$tarefas->where('colaborador','=',$colaborador->id)->count()}}
                                    </td>
                                   
                                </tr>
                               
                               @endif
                               @endforeach
                               @endif
                               @endforeach
                                
                            </tbody>
                        </table>
                    </div>
                        
                        
                               
                               
                               
                               
                            
                       
                    </div>
                   
                  
                </div>
          
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->