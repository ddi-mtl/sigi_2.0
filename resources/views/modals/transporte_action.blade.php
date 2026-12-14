<!-- Task details modal -->
<div class="modal fade task-modal-content" id="transporte_action{{$pedido->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">
                    Aprovar Pedido
                    @if($pedido->tipo_pedido == 'normal')
                    <span class="badge bg-primary ms-2">Normal</span>
                    @else
                    <span class="badge bg-warning ms-2">Urgente</span>
                    @endif 
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="p-2">
                    <h5 class="mt-0">Etinerários:</h5>
                    <ul class="list-inline">
                        @php $count = count($etinerarios->where('pedido', $pedido->id)); $i = 1; @endphp
                        @foreach($etinerarios as $etinerario)
                            @if($etinerario->pedido == $pedido->id)
                                <li class="list-inline-item">
                                    {{ $etinerario->rota }} ({{ $etinerario->descricao }}){{ $i < $count ? ' | ' : '' }}
                                </li>
                                @php $i++; @endphp
                            @endif
                        @endforeach
                    </ul>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-4">
                                <h5>Data de Partida</h5>
                                <p>{{ date('Y-m-d (H:i)', strtotime($pedido->partida)) }}</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-4">
                                <h5>Data de Regresso</h5>
                                <p>{{ date('Y-m-d (H:i)', strtotime($pedido->chegada)) }}</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-4" id="tooltip-container">
                                <h5>Motorista:</h5>
                                @if($pedido->motorista == 0)
                                "Por Definir"
                                @else
                                @foreach($colaboradores as $colaborador)
                                @if($colaborador->id == $pedido->motorista)
                                @php
                                    $nameParts = explode(' ', $colaborador->name);
                                    $firstName = $nameParts[0] ?? '';
                                    $lastName = end($nameParts) ?? '';
                                @endphp
                                <a href="javascript:void(0);" data-bs-container="#tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top" title="Mat Helme" class="d-inline-block">
                                    <img class="rounded-circle avatar-xs" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="Generic placeholder image">
                                    {{ $firstName }} {{ $lastName }}
                                </a>
                                @endif
                                @endforeach
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-4">
                                <h5>Tipo de Pedido</h5>
                                @if($pedido->tipo == 'urgente')
                                <p class="badge bg-warning">{{$pedido->tipo_pedido}}</p>
                                @else
                                <p class="badge bg-primary">{{$pedido->tipo_pedido}}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- end row-->
                    <hr>
                    <form method="POST" class="needs-validation" name="event-form" id="form-event_{{$pedido->id}}" novalidate="" action="{{ route('trasnporte_action') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="pedido" value="{{$pedido->id}}">
                        <div class="modal-body px-4 pb-4 pt-0">
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <input type="radio" name="approvalStatus" value="aprovar" onclick="aprovar('{{$pedido->id}}')"> Aprovar
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <input type="radio" name="approvalStatus" value="recusar" onclick="rejeitar('{{$pedido->id}}')"> Recusar
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="aprovar_{{$pedido->id}}" style="display: none;">
                                <div class="col-4">
                                    <div class="mb-3">
                                        <select name="viatura" class="form-control" required="" id="viatura" disabled required="">
                                            <option value="">Escolher Viatura</option>
                                            @foreach($viaturas as $viatura)
                                            <option value="{{$viatura->id}}">{{$viatura->marca}} {{$viatura->modelo}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if($pedido->motorista == 0)
                                <div class="col-4">
                                    <div class="mb-3">
                                        <select name="motorista" class="form-control" required="" id="motorista" disabled required="">
                                            <option value="">Definir Motorista</option>
                                            @foreach($colaboradores as $colaborador)
                                            <option value="{{$colaborador->id}}">{{$colaborador->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="row" id="rejeitar_{{$pedido->id}}" style="display: none;">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <textarea name="motivo" class="form-control" placeholder="Motivo para recusar"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="mb-3">
                                    <button class="btn btn-primary" id="sb_{{$pedido->id}}" disabled onclick="submitForm('{{$pedido->id}}')">Confirmar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <script>
                        function aprovar(id) {
                            document.getElementById("aprovar_" + id).style.display = 'block';
                            document.getElementById("rejeitar_" + id).style.display = 'none';
                            enableFields("aprovar_" + id);
                            disableFields("rejeitar_" + id);
                            document.getElementById("sb_" + id).disabled = false;
                        }

                        function rejeitar(id) {
                            document.getElementById("aprovar_" + id).style.display = 'none';
                            document.getElementById("rejeitar_" + id).style.display = 'block';
                            disableFields("aprovar_" + id);
                            enableFields("rejeitar_" + id);
                            document.getElementById("sb_" + id).disabled = false;
                        }

                        function enableFields(sectionId) {
                            var section = document.getElementById(sectionId);
                            var inputs = section.getElementsByTagName("input");
                            var selects = section.getElementsByTagName("select");
                            for (var i = 0; i < inputs.length; i++) {
                                inputs[i].disabled = false;
                            }
                            for (var i = 0; i < selects.length; i++) {
                                selects[i].disabled = false;
                            }
                        }

                        function disableFields(sectionId) {
                            var section = document.getElementById(sectionId);
                            var inputs = section.getElementsByTagName("input");
                            var selects = section.getElementsByTagName("select");
                            for (var i = 0; i < inputs.length; i++) {
                                inputs[i].disabled = true;
                            }
                            for (var i = 0; i < selects.length; i++) {
                                selects[i].disabled = true;
                            }
                        }

                        function submitForm(id) {
                            document.getElementById("form-event_" + id).submit();
                        }
                    </script>
                            <ul class="nav nav-tabs nav-bordered mb-3">
                                <li class="nav-item">
                                    <a href="#home-b1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                        Lista de Passageiros
                                    </a>
                                </li>
                               
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane show active" id="home-b1">
                                @foreach($passageiros as $passageiro)
                                @if($passageiro->pedido == $pedido->id)
                                @foreach($colaboradores as $colaborador)
                                @if($colaborador->id == $passageiro->colaborador)
                                <div class="d-flex mt-2">
                                        <img class="me-3 avatar-sm rounded-circle" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="Generic placeholder image">
                                      
                                        <div class="w-100">
                                          
                                          
                                            <h5 class="mt-0">{{$colaborador->name}}</h5>
                                            
                                        </div>
                                       
                                    </div>
                                @endif
                                @endforeach
                                    
                                    @endif
                                    @endforeach
                                </div>
                               
                            </div>

                        </div> <!-- .p-2 -->
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->