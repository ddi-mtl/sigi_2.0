<!--  Task details modal -->
@php
    use App\Models\Evidencia;
@endphp
<div class="modal fade task-modal-content" id="task-detail-modal{{ $tarefa->id }}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">{{ $tarefa->tarefa }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
                <div class="p-2">
                    <h5 class="mt-0">Objectivo:</h5>

                    <p class="text-muted mb-4">
                        @foreach ($objectivos as $objectivo)

                        @if ($objectivo->id == $tarefa->objectivo)

                        {{ $objectivo->objectivo }}.
                            
                        @endif
                            
                        @endforeach
                     
                    </p>

                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('task_update_chefe') }}"> 
                        @csrf
                        <input type="hidden" name="tarefa" value="{{ $tarefa->id }}">
                        <input type="hidden" name="objectivo" value="{{ $tarefa->objectivo }}">
                        <input type="hidden" name="colaborador" value="{{ $tarefa->colaborador }}">                    
                    <div class="row">
                        <div class="col-5">
                                <div class="mb-4">
                                    <h5>Execução:{{ $tarefa->execucao }} %</h5>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: {{ $tarefa->execucao }}%"></div>
                                    </div>
                                </div>
                           
                            
                        </div>
                        
                        <div class="col-5">

                            <div class="mb-4">
                                <h5>Revisar Execucao</h5>
                                <select class="form-control form-control-light mb-2" name="execucao" id="" required>
                                    <option value="{{ $tarefa->execucao }}" selected>Nivel de execução da Tarefa</option>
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
                            </div>
                            
                        </div>
                        <div class="col-1">
                            <div class="mb-4">
                                <h5>...</h5>

                           <button type="submit" class="btn btn-primary">Actualizar</button>
                            </div>
                            
                        </div>
                       
                    </div>

                </form>
                   

                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#home-b1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                Evidencias
                            </a>
                        </li>
                        
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane show active" id="home-b1">
                    
                       

                        <div class="row">

                           

                           
                           
        
                            <div class="col-lg-12">
                               
                                   
                                     
                                           <div id="carouselExampleCaption{{ $tarefa->id }}" class="carousel slide" data-bs-ride="carousel">
                                                    <div class="carousel-inner" role="listbox">
                                                        
                                                        @foreach ($evidencias as $evidencia)

                            @if ($evidencia->tarefa == $tarefa->id)

                            @php
                                $primeiro=Evidencia::where('tarefa','=',$tarefa->id)->first();

                               
                            @endphp

                            @if ($evidencia->id == $primeiro->id)

                            <div class="carousel-item active">

                                @else

                                <div class="carousel-item">
                                
                            @endif

                                <img style="width: 50%"  src="{{asset('assets/images/users/' .$evidencia->avatar)}}" alt="user-image" class="d-block img-fluid">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">First slide label</h3>
                                    <p style="color:black"><strong>{{ $evidencia->descricao }}</strong>.</p>
                                </div>
                            </div>
                                
                            @endif
                                
                            @endforeach
                                                    </div>
                                                    <a class="carousel-control-prev" href="#carouselExampleCaption{{ $tarefa->id }}" role="button" data-bs-slide="prev">
                                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Previous</span>
                                                    </a>
                                                    <a class="carousel-control-next" href="#carouselExampleCaption{{ $tarefa->id }}" role="button" data-bs-slide="next">
                                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Next</span>
                                                    </a>
                                                </div>
                                          
                                        
                                       
                                       

                                  
                            </div> <!-- end col -->
    
                        </div>
                        <!-- end row -->

                   

                
                        </div>
                       
                    </div>

                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

