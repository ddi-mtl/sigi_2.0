 <!-- Compose Modal -->
 <div id="requisicao_status_off{{$peticao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Estado de aprovação da Requisição</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">

               <p> Nota:<strong style="text-transform: uppercase;"> {{$peticao->actual}}</strong>
Demorou
                    @php
                    use Carbon\Carbon;
                    $data_up = Carbon::parse($peticao->data_up);
$updated_at = Carbon::parse($peticao->updated_at);

$diff = $data_up->diff($updated_at);

$dias = $diff->days;
$horas = $diff->h;


$result = "{$dias} dias e " . sprintf("%02d", $horas) . " horas";
@endphp    
<strong>{{$result}}</strong>

                para <span class="text-danger">Rejeitar</span> esta solicitação</p>
                

                <h3 class="text-danger text-center"><i class="mdi mdi-alert-outline"></i> Solicitação Rejeitada Pelo {{$peticao->actual}}</h3>

                
                   @if($peticao->area == 'tecnica')
                   <div class="row justify-content-center">
                            <div class="col-lg-12 col-md-10 col-sm-12">
        
 
 <div class="horizontal-steps mt-5 mb-5 pb-5" id="tooltip-container">
<div class="horizontal-steps-content">
@if($peticao->actual == 'director')
<div class="step-item current">
@else
                                   <div class="step-item">
                                    @endif
                                      
                                
                                            <span>Director</span>
                                       
                                    </div> 
 @if($peticao->actual == 'logistica')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>Logistica</span>
                                       
                                    </div> 
 @if($peticao->actual == 'CTO')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>CTO</span>
                                       
                                    </div> 
 @if($peticao->actual == 'CEO')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>CEO</span>
                                       
                                    </div> 
 
 
 
								@if($peticao->actual == 'finanças')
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
@if($peticao->actual == 'director')
<div class="step-item current">
@else
                                   <div class="step-item">
                                    @endif
                                      
                                
                                            <span>Director</span>
                                       
                                    </div> 
 @if($peticao->actual == 'logistica')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>Logistica</span>
                                       
                                    </div> 
 @if($peticao->actual == 'CEO')
                                   <div class="step-item current">
                                      
                                   @else
                                   <div class="step-item">
                                      
                                   @endif
                                            <span>CEO</span>
                                       
                                    </div> 
 @if($peticao->actual == 'finanças')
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
                </div>
             
               
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->






