<!-- Compose Modal -->
<div id="requisicao_status{{$peticao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Estado de aprovação da Requisição</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    @if($peticao->actual == 'close')
                        <p class="text-success">Solicitação concluída com êxito</p>
                    @else
                        <p>Nota:<strong style="text-transform: uppercase;"> {{$peticao->actual}}</strong>
                            Demorou
                            <?php
                                $data_up = \Carbon\Carbon::parse($peticao->data_up);
                                $updated_at = \Carbon\Carbon::parse($peticao->updated_at);

                                $diff = $data_up->diff($updated_at);

                                $dias = $diff->days;
                                $horas = $diff->h;

                                $result = "{$dias} dias e " . sprintf("%02d", $horas) . " horas";
                            ?>    
                            <strong>{{$result}}</strong> para aprovar esta solicitação
                        </p>
                        <p>Nota: Já Se Passaram
                            <?php
                                $updated_at = \Carbon\Carbon::parse($peticao->updated_at);
                                $created_at = \Carbon\Carbon::parse($peticao->created_at);

                                $diff = $updated_at->diff($created_at);

                                $days = $diff->days;
                                $hours = $diff->h;

                                $resulte = "{$days} dias e " . sprintf("%02d", $hours) . " horas";
                            ?>    
                            <strong>{{$resulte}}</strong> desde a solicitação
                        </p>

                        @if($peticao->area == 'tecnica')
                   <div class="row justify-content-center">
                            <div class="col-lg-12 col-md-10 col-sm-12">
        
 
 <div class="horizontal-steps mt-5 mb-5 pb-5" id="tooltip-container">
<div class="horizontal-steps-content">
                                   <div class="step-item">
                                      
                                
                                            <span>Director</span>
                                       
                                    </div> 
 @if($peticao->actual == 'director')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>Logistica</span>
                                       
                                    </div> 
 @if($peticao->actual == 'logistica')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>CTO</span>
                                       
                                    </div> 
 @if($peticao->actual == 'CTO')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>CEO</span>
                                       
                                    </div> 
 
 
 
								@if($peticao->actual == 'CEO')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>Finanças</span>
                                       
                                    </div> 
 
 <div class="process-line" style="width: {{$peticao->progress}}%;"></div>
 
 </div>
  </div>
   </div>
  </div>
                               
                   @else
                   <div class="row justify-content-center">
                            <div class="col-lg-12 col-md-10 col-sm-12">
        
 
 <div class="horizontal-steps mt-5 mb-5 pb-5" id="tooltip-container">
<div class="horizontal-steps-content">
                                   <div class="step-item">
                                      
                                
                                            <span>Director</span>
                                       
                                    </div> 
 @if($peticao->actual == 'director')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>Logistica</span>
                                       
                                    </div> 
 @if($peticao->actual == 'logistica')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>CEO</span>
                                       
                                    </div> 
 @if($peticao->actual == 'CEO')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>Finanças</span>
                                       
                                    </div> 
 
 
 
								
 
 <div class="process-line" style="width: {{$peticao->progress}}%;"></div>
 
 </div>
  </div>
   </div>
  </div>
                               
                   @endif
                    @endif
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
