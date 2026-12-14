
<div class="modal fade task-modal-content" id="comportamento" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Aspectos comportamentais</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-xl-12">
                      
                            <div class="card-body">

                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('avaliar_director') }}"> 
                             
                                    @csrf
                                    <div id="progressbarwizard">

                                        <ul class="nav nav-pills nav-justified form-wizard-header mb-3">
                                            @foreach ($aspectos as $aspecto)

                                            <li class="nav-item">
                                                <a href="#aspecto{{ $aspecto->id }}" data-bs-toggle="tab" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                   
                                                    <span class="d-none d-sm-inline">{{ $aspecto->aspecto }}</span>
                                                </a>
                                            </li>
                                                
                                            @endforeach
                                           
                                            
                                           
                                           
                                        </ul>
                                    
                                        <div class="tab-content b-0 mb-0">

                                            
                                            @foreach ($aspectos as $aspecto)
                                                
                                           
                                    
                                            <div class="tab-pane" id="aspecto{{ $aspecto->id }}">
                                                <div class="row">
                                                    <p>
                                                      
                                                            {{ $aspecto->descricao }}
                                                        
                                                    </p>
                                                    <ul>
                                                        <li>0%-30%  <span class="text-danger">INSUFICIENTE</span></li>
                                                        <li>31%-59%  <span class="text-warning">SATISFEITO</span></li>
                                                        <li>60%-90%  <span class="text-primary">BOM</span></li>
                                                        <li>91%-100%  <span class="text-success">MUITO BOM</span></li>
                                                    </ul>
                                                    <div class="col-12">
                                                        <div class="row mb-3">
                                                            
                                                            <div class="col-md-9">
                                                                <input type="hidden" name="aspecto[]" value="{{ $aspecto->id }}">
                                                                @foreach ($colaboradores as $colaborador)
                                                                <input type="hidden" name="colaborador" value="{{ $colaborador->id }}"> 
                                                                @endforeach
                                                                
                                                                <input type="number" class="form-control" id="userName1" name="nota[]" placeholder="Atribua Uma Nota Para {{ $aspecto->aspecto }}" required="" min="0" max="100">
                                                            </div>
                                                        </div>
                                                       
                                                        
                                                      
                                                    </div> <!-- end col -->
                                                </div> <!-- end row -->
                                            </div>

                                            @endforeach

                                           

                                            <ul class="list-inline mb-0 wizard">
                                                
                                                <li class="next list-inline-item float-end">
                                                   
                                                    <button type="submit" class="btn btn-info btn-sm">Concluir</button>
                                                </li>
                                            </ul>

                                        </div> <!-- tab-content -->
                                    </div> <!-- end #progressbarwizard-->
                                </form>

                               
                            </div> <!-- end card-body -->
                       
                    </div> <!-- end col -->

                   
              </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

