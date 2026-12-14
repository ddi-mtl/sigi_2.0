 <!--  Task details modal -->
        <div class="modal fade task-modal-content" id="trimestre{{ $trimestre->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="TaskDetailModalLabel">Configuração do trimestre</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    
                        <div class="p-2">
                            <h5 class="mt-0">Descrição:</h5>
    
                            <p class="text-muted mb-4">
                                configurações referentes ao {{ $trimestre->trimestre }}º trimestre de {{ $trimestre->ano }}.
                            </p>
    
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <h5>Data de inicio do trimestre</h5>
                                        <p>{{ $trimestre->inicio }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <h5>Data de fim do trimestre</h5>
                                        <p>{{ $trimestre->fim }}</p>
                                    </div>
                                </div>
                                @foreach ($colaboradores as $colaborador)

                                @if ($colaborador->id == $trimestre->supervisor)

                                <div class="col-md-4">
                                    <div class="mb-4" id="tooltip-container">
                                        <h5>Supervisor:</h5>
                                        <a href="javascript:void(0);" data-bs-container="#tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top" title="Mat Helme" class="d-inline-block">
                                            <img src="{{asset('assets/images/users/' .$colaborador->avatar)}}" class="rounded-circle avatar-xs" alt="friend">
                                        </a> {{ $colaborador->name }}
                                    </div>
                                </div>
                                    
                                @endif
                                    
                                @endforeach
                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <h5>Peso dos objectivos</h5>
                                        <p>{{ $trimestre->objectivo }} %</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <h5>Peso do comportamento</h5>
                                        <p>{{ $trimestre->comportamento }} %</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <h5>Estado actual</h5>
                                        <div class="progress">
                                            @if ($trimestre->configuracao < 100)

                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: {{ $trimestre->configuracao }}%">{{ $trimestre->configuracao }}%</div>

                                            @else

                                            <div class="progress-bar bg-success" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: {{ $trimestre->configuracao }}%">{{ $trimestre->configuracao }}%</div>

                                                
                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                            <!-- end row-->

                            <ul class="nav nav-tabs nav-bordered mb-3">
                                <li class="nav-item">
                                    <a href="#home-1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                        Estrategias do trimestre
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#home-2" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                        Aspectos comportamentais
                                    </a>
                                </li>
								<li class="nav-item">
                                    <a href="#home-3" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                        Percentagem e prazos
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane show active" id="home-1">
                                    <form class="form" action="{{ route('add_estrategia')}}" role="form" method="POST">
                                        @csrf
                                        <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">
                                        <input type="hidden" name="supervisor" value="{{ Auth::user()->id }}">
                                        <label for="task-priority" class="form-label">Nova estrategia</label>
                                        <textarea style="resize:none" class="form-control form-control-light mb-2" placeholder="Escreva nova estratégia" id="example-textarea" rows="3" required name="estrategia"></textarea>
                                        <div class="text-end">
                                            <div class="btn-group mb-2 d-none d-sm-inline-block">
                                                
                                            </div>
                                            <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                                <button type="submit" class="btn btn-primary btn-sm">Nova estratégia</button>
                                            </div>
                                        </div>

                                    </form>

                                    <div class="text-center mt-2">
                                        <a href="javascript:void(0);" class="text-danger">Load more </a>
                                    </div>
                                </div>
								  <div class="tab-pane show" id="home-2">
                                    <form class="form" action="{{ route('add_aspecto')}}" role="form" method="POST">
                                        @csrf
                                        <input type="hidden" name="supervisor" value="{{ Auth::user()->id }}">
                                       
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label class="control-label form-label">Aspecto</label>
                                                    <input class="form-control" placeholder="Coloque o aspecto comportamental" type="text" name="aspecto" id="event-title" required="" >
                                                    <div class="invalid-feedback">por favor coloque o aspecto</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label class="control-label form-label">Descrição do aspecto</label>
                                                    
                                                    <textarea style="resize:none" class="form-control form-control-light mb-2" placeholder="Escreva novo aspecto a ser avaliado" id="example-textarea" rows="3" required name="descricao"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        
                                        <div class="text-end">
                                            <div class="btn-group mb-2 d-none d-sm-inline-block">
                                                
                                            </div>
                                            <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                                <button type="submit" class="btn btn-primary btn-sm">Adicionar aspecto</button>
                                            </div>
                                        </div>

                                    </form>

                                    <div class="row">
                               
                                
                                        @foreach ($aspectos as $aspecto)
        
                                        
        
                                        <div class="col-md-4">
                                            <div class="mb-4" id="tooltip-container">
                                                <h5>{{$aspecto->aspecto}}</h5>
                                                <a href="javascript:void(0);" data-bs-container="#tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top" title="Mat Helme" class="d-inline-block">
                                                    
                                                </a>  
                                                <form class="form" action="{{ route('delete_aspecto')}}" role="form" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="supervisor" value="{{ Auth::user()->id }}">
                                                    <input type="hidden" name="aspecto" value="{{ $aspecto->id }}">
                                                   
                                                {{$aspecto->descricao}}<button type="submit" class="btn btn-danger btn-sm"> <i class="mdi mdi-delete"></i></button>
                                            </form>
                                    
                                            </div>
                                        </div>
                                            
                                      
                                            
                                        @endforeach
                                       
                                    </div>
                                   

                                    <div class="text-center mt-2">
                                        <a href="javascript:void(0);" class="text-danger">Load </a>
                                    </div>
                                </div>
                                <div class="tab-pane show" id="home-3">
                                    <form class="form" action="{{ route('add_percentagem')}}" role="form" method="POST">
                                        @csrf
                                        <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">
                                        <input type="hidden" name="configuracao" value="{{ $trimestre->configuracao }}">
                                        <input type="hidden" name="peso_objectivo" value="{{ $trimestre->objectivo }}">
                                       
                                        <div class="row">
                                            <div class="col-2">

                                            </div>
                                            <div class="col-4">
                                               
                                              
                                                <div class="mb-3">
                                                    <label for="task-priority" class="form-label">Inicio das avaliações</label>
                                                    <span class="input-group-text bg-primary border-primary text-white">
                                                        <i class="mdi mdi-calendar-range font-13"></i>
                                                    </span>
                                                    <input type="text" class="form-control form-control-light" id="birthdatepicker" data-toggle="date-picker" data-single-date-picker="true" name="inicio" required>
                                                    
                                                </div>

                                            </div>
                                            <div class="col-4">
                                                <div class="mb-3">
                                                    <label for="task-priority" class="form-label">Fim das avaliações</label>
                                                    <span class="input-group-text bg-primary border-primary text-white">
                                                        <i class="mdi mdi-calendar-range font-13"></i>
                                                    </span>
                                                    <input type="text" class="form-control form-control-light" id="birthdatepicker" data-toggle="date-picker" data-single-date-picker="true" name="fim" required>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-2">

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-2">

                                            </div>
                                            <div class="col-8">
                                                <div class="mb-3">
                                                    <label class="form-label">Percentagem dos objectivos</label>
                                                    <input type="number" class="form-control form-control-light" name="objectivo" placeholder="coloque uma percentagem" max="100" min="45" required>
                                                </div>
                                               
                                            </div>
                                            
                                            <div class="col-2">

                                            </div>
                                        </div>
                                       
                                        
                                        <div class="text-end">
                                            <div class="btn-group mb-2 d-none d-sm-inline-block">
                                                
                                            </div>
                                            <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                                <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
                                            </div>
                                        </div>

                                    </form>

                                    <div class="text-center mt-2">
                                        <a href="javascript:void(0);" class="text-danger">ooo </a>
                                    </div>
                                </div>
                              
                              </div>


                        </div> <!-- .p-2 -->
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->