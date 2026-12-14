        <!--  Task details modal -->
        <div class="modal fade task-modal-content" id="transporte_info{{$pedido->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="TaskDetailModalLabel">
                            Tipo do Pedido:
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