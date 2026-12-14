<!--  Task details modal -->
<div class="modal fade task-modal-content" id="add_meta" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">INDICADORES DE DESEMPENHO SEMANAL</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="p-2">
                    <h5 class="mt-0">Defina as Metas dos Indicadores por Departamentos</h5>
                   
                    

                    <ul class="nav nav-tabs nav-bordered mb-3">
                        @php $first = true; @endphp
                        @foreach($departamentos as $departamento)
                            <li class="nav-item">
                                <a href="#home-b1{{$departamento->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link @if($first) active @endif">
                                    
                                        {{$departamento->sigla}}
                                   
                                </a>
                            </li>
                            @php $first = false; @endphp
                        @endforeach
                       
                    </ul>
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add_resultado') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf

                    <div class="tab-content">
                        @php $first = true; @endphp
                        @foreach($departamentos as $departamento)
                            <div class="tab-pane @if($first) show active @endif" id="home-b1{{$departamento->id}}">
                            <div class="row">
							<div class="col-xl-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive-sm">
                                                    <table class="table table-striped table-centered mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Indicador</th>
                                                                <th>Departamento</th>
                                                                <th>Meta</th>
                                                                <th>Realizado</th>
                                                             
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($indicadores as $indicador)
                                                            @if($indicador->departamento == $departamento->id && $indicador->status == 'open')
                                                            <tr>
                                                                <td class="table-user">
                                                                   
                                                                    {{$indicador->indicador}}
                                                                </td>
                                                                <td>
                                                                    {{$departamento->sigla}}
                                                                   
                                                                </td>
                                                                
                                                                   
                                                            @foreach($indices as $indice)
                                                            @if($indice->indicador == $indicador->id && $indice->data == $kpi->data)
                                                            <td> {{$indice->meta}}</td>
                                                            <td>
                                                                    <input type="hidden" name="indice[]" value="{{$indice->id}}">
                                                                    <input class="form-control" type="text" name="realizado[]" value="{{$indice->realizado}}" required>
                                                                </td>
                                                            @endif
                                                            @endforeach
                                                               
                                                            
                                                                
                                                                
                                                            </tr>
                                                            @endif
                                                            
                                                            @endforeach
                                                           
                                                           
                                                        </tbody>
                                                    </table>
                                                </div> <!-- end table-responsive-->                     

                                    </div> <!-- end card body-->
                                </div> <!-- end card -->
                            </div><!-- end col-->
							</div>

                            </div>
                            @php $first = false; @endphp
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    </form>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
