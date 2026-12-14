 <!-- Compose Modal -->
 <div id="requisicao_pagar{{$peticao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Estado de aprovação da Requisição</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          
                <div class="modal-body">
                <p>Nota: Ja Se Passaram
                @php 
                use Carbon\Carbon;                           
                    $updated_at = Carbon::parse($peticao->updated_at);
                    $created_at = Carbon::parse($peticao->created_at);
                    $diff = $updated_at->diff($created_at);
                    $days = $diff->days;
                    $hours = $diff->h;
                    $resulte = "{$days} dias e " . sprintf("%02d", $hours) . " horas";
                @endphp    
<strong>{{$resulte}}</strong> desde a solicitação   
                </p> 
                <form method="POST" class="needs-validation" name="event-form" id="multiStepForm" novalidate="" action="{{ route('requisicao.pagamento') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
    @csrf

    <input type="hidden" name="peticao" value="{{$peticao->id}}">
    <input type="hidden" name="opt" value="aprovar">

 
    <div class="row">
      <div class="col-12">
        <div class="mb-3">
          <label for="nivel_solicitacao" class="form-label">Comprovativo de pagamento</label>
         <input type="file" class="form-control" name="comprovativo" required="">
        </div>
      </div>
    </div>
    <div class="text-end">
     
      <button type="submit" class="btn btn-primary btn-sm">Concluir Pagamento</button>
    </div>
 

</form>   
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->







