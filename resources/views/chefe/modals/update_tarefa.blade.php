 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="update_tarefa{{$tarefa->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Descrição da tarefa </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
                <div class="p-2">
                    <h5 class="mt-0">Tarefa:</h5>

                    <p class="text-muted mb-4">
                        {{ $tarefa->tarefa }}.
                    </p>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Objectivo</h5>
                                @foreach ($objectivos as $objectivo)

                                @if ($objectivo->id == $tarefa->objectivo)

                                {{ $objectivo->objectivo }}
                                    
                                @endif
                                    
                                @endforeach
                               
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Trimestre</h5>
                                <p>{{ $tarefa->trimestre }}º trimestre</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Nivel de Execução ({{ $tarefa->execucao }} %)</h5>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: {{ $tarefa->execucao }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row-->

                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#home-b1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                actualizar dados da tarefa
                            </a>
                        </li>
                       
                    </ul>
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('update_tarefa_chefe') }}" enctype="multipart/form-data"> 

                    @csrf
                    <input type="hidden" name="task" value="{{ $tarefa->id }}">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="home-b1">
                            <div class="row">
                                <div class="col-6">

                                    <textarea class="form-control form-control-light mb-2" placeholder="" id="example-textarea" rows="3" name="tarefa" style="resize:none">{{ $tarefa->tarefa }}</textarea>

                                </div>
                                <div class="col-6">

                                    <textarea class="form-control form-control-light mb-2" placeholder="" id="example-textarea" rows="3" name="descricao" style="resize:none" value="{{ $tarefa->tarefa }}">Descrição Sintetica da evidencia</textarea>

                                </div>
                            </div>
                            
                            <select class="form-control form-control-light mb-2" name="execucao" id="" required>
                                <option value="{{ $tarefa->execucao }}" selected>Nivel de execução da Tarefa</option>
                                <option value="10">10 %</option>
                                <option value="15">15 %</option>
                                <option value="20">20 %</option>
                                <option value="25">25 %</option>
                                <option value="30">30 %</option>
                                <option value="35">35 %</option>
                                <option value="40">40 %</option>
                                <option value="45">45 %</option>
                                <option value="50">50 %</option>
                                <option value="55">55 %</option>
                                <option value="60">60 %</option>
                                <option value="65">65 %</option>
                                <option value="70">70 %</option>
                                <option value="75">75 %</option>
                                <option value="80">80 %</option>
                                <option value="85">85 %</option>
                                <option value="90">90 %</option>
                                <option value="95">95 %</option>
                                <option value="100">100 %</option>
                                
                            </select>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <h5>evidencia</h5>
                                        <input type="file" name="avatar" class="form-control form-control-light mb-2">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <h5>Descrição da evidencia</h5>
                                        <textarea name="desc" class="form-control form-control-light mb-2" value="Sem descricao"></textarea>
                                       </div>
                                </div>
                            </div>
                            <div class="text-end">
                               
                                <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                    <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
                                </div>
                            </div>

                        </form>


<hr>

<span class="text-primary">Evidencias da Tarefa:{{$tarefa->tarefa}}</span>
<div class="row">
    @foreach ($evidencias as $evidencia)

    @if ($evidencia->tarefa == $tarefa->id)

    <div class="col-6">

        <div class="card mb-1 shadow-none border">
            <div class="p-2">
                <div class="row align-items-center">
                    <div class="col-auto">
                       
                        <img  src="{{asset('assets/images/users/' .$evidencia->avatar)}}" alt="user-image" class="avatar-sm rounded" alt="evidencia da tarefa">
                    </div>
                    <div class="col ps-0">
                       
                        <p class="mb-0">{{ $evidencia->descricao }}</p>
                    </div>
                    <div class="col-auto">
                        <!-- Button -->
                        <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('delete_evidencia_chefe') }}" enctype="multipart/form-data"> 

                            @csrf
                            <input type="hidden" name="evidencia" value="{{ $evidencia->id }}">
                            
                            <button class="btn btn-link" type="submit">
                                <span class="text-danger"><i class="dripicons-trash"></i></span>
                                </button>

                        </form>
                        
                    </div>
                </div>
            </div>
        </div>


    </div>
        
    @endif
    @endforeach
 
</div>
                           
                        </div>
                       
                    </div>

                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

