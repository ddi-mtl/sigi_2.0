 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="estrategia_update{{ $estrategia->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Actualizar Estrategia</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
                <div class="p-2">
                    <h5 class="mt-0">Descrição:</h5>
                   
                    <p class="text-muted mb-4">
                       {{  $estrategia->estrategia }}
                    </p>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Trimestre</h5>
                                <p>{{ $estrategia->trimestre }}º Trimestre</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Status</h5>
                                <p>{{ $estrategia->status }}</p>
                            </div>
                        </div>
                        @foreach ($colaboradores as $colaborador)

                        @if ($colaborador->id == $estrategia->supervisor)

                        <div class="col-md-4">
                            <div class="mb-4" id="tooltip-container">
                                <h5>Adicionado por:</h5>
                                <a href="javascript:void(0);" data-bs-container="#tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top" title="Mat Helme" class="d-inline-block">
                                    <img src="{{asset('assets/images/users/' .$colaborador->avatar)}}" class="rounded-circle avatar-xs" alt="friend">
                                </a> {{ $colaborador->name }}
                            </div>
                        </div>
                            
                        @endif
                            
                        @endforeach
                       
                    </div>
                    <!-- end row-->

                   
                    <div class="tab-content">
                        <div class="tab-pane show active" id="home-b1">
                            <form class="form" action="{{ route('update_estrategia')}}" role="form" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" value="{{ $estrategia->id }}">
                                <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">
                                <input type="hidden" name="supervisor" value="{{ Auth::user()->id }}">
                                <textarea style="resize:none" class="form-control form-control-light mb-2" placeholder="Escreva nova estratégia" id="example-textarea" rows="3" required name="estrategia"></textarea>
                                <div class="text-end">
                                    <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                        <button type="submit" class="btn btn-primary btn-sm"> <i class="mdi mdi-pencil"></i> Actualizar</button>
                                    </div>
                                </div>

                            </form>
                            <form class="form" action="{{ route('update_estrategia')}}" role="form" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="{{ $estrategia->id }}">
                                <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">
                                <input type="hidden" name="supervisor" value="{{ Auth::user()->id }}">
                                <div class="text-end">
                                    
                                    <div class="btn-group mb-2 ms-2 d-none d-sm-inline-block">
                                        <button type="submit" class="btn btn-danger btn-sm"> <i class="mdi mdi-delete"></i> Eliminar</button>
                                    </div>
                                </div>

                            </form>
                      
                        </div>
                    </div>

                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->