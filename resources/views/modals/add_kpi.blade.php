<!--  Task details modal -->
<div class="modal fade task-modal-content" id="task-detail-modal" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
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
                        @foreach($direccaos as $direccao)
                            <li class="nav-item">
                                <a href="#home-b1{{$direccao->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link @if($first) active @endif">
                                    @if($direccao->sigla == 'DCO')
                                        DMN
                                    @else
                                        {{$direccao->sigla}}
                                    @endif
                                </a>
                            </li>
                            @php $first = false; @endphp
                        @endforeach
                        @foreach($deps as $dep)
                            <li class="nav-item">
                                <a href="#home-b{{$dep->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                    @if($dep->sigla == 'UAQ')
                                        DSQ
                                    @else
                                        {{$dep->sigla}}
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add_kpi') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf

                    <div class="tab-content">
                        @php $first = true; @endphp
                        @foreach($direccaos as $direccao)
                            <div class="tab-pane @if($first) show active @endif" id="home-b1{{$direccao->id}}">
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
                                                                <th>M.Passada/Realizada</th>
                                                                <th>Nova Meta</th>
                                                             
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($indicadores as $indicador)
                                                            @if($indicador->direccao == $direccao->id && $indicador->status == 'open')
                                                            <tr>
                                                                <td class="table-user">
                                                                   
                                                                    {{$indicador->indicador}}
                                                                </td>
                                                                <td>@foreach($departamentos as $departamento)
                                                                    @if($departamento->id == $indicador->departamento)
                                                                    {{$departamento->sigla}}
                                                                    @endif
                                                                    @endforeach
                                                                </td>
                                                                <td>
                                                                @php
                                                                    $indice = $indices->where('indicador', $indicador->id)->last();
                                                                @endphp
                                                                @if($indice)
                                                                    {{$indice->meta}} / {{$indice->realizado}}
                                                                @else
                                                                    N/A /N/A
                                                                @endif
                                                            </td>
                                                                <td>
                                                                    <input type="hidden" name="indicador[]" value="{{$indicador->id}}">
                                                                    <input class="form-control" type="text" name="meta[]" required>
                                                                </td>
                                                                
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
                        @foreach($deps as $dep)
                            <div class="tab-pane" id="home-b{{$dep->id}}">
                                                         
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
                                                                <th>M.Passada/Realizada</th>
                                                                <th>Nova Meta</th>
                                                             
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($indicadores as $indicador)
                                                            @if($indicador->departamento == $dep->id && $indicador->status == 'open')
                                                            <tr>
                                                                <td class="table-user">
                                                                   
                                                                    {{$indicador->indicador}}
                                                                </td>
                                                                <td>@foreach($departamentos as $departamento)
                                                                    @if($departamento->id == $indicador->departamento)
                                                                    {{$departamento->sigla}}
                                                                    @endif
                                                                    @endforeach
                                                                </td>
                                                                <td>
                                                                @php
                                                                    $indice = $indices->where('indicador', $indicador->id)->last();
                                                                @endphp
                                                                @if($indice)
                                                                    {{$indice->meta}} / {{$indice->realizado}}
                                                                @else
                                                                    N/A /N/A
                                                                @endif
                                                            </td>
                                                                <td>
                                                                    <input type="hidden" name="indicadorr[]" value="{{$indicador->id}}">
                                                                    <input class="form-control" type="text" name="metaa[]" required>
                                                                </td>
                                                                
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
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    </form>
                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
