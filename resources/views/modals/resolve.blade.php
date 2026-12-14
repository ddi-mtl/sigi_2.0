 <!-- Compose Modal -->
 <div id="resolve" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Finalizando Avaliação Em Atraso</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          
                <div class="modal-body">
                    <p>Colaborador:</p>
                <p>Nota:Ao Atribuir Esta Nota Administrativa Estou ciente que faço com o concentimento dos avaliados e avaliadores!</p> 
                <form method="POST" class="needs-validation" name="event-form" id="multiStepForm" novalidate="" action="{{ route('requisicao.pagamento') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
    @csrf

    
    <input type="hidden" name="opt" value="aprovar">

 
    <div class="row">
      <div class="col-6">
        <div class="mb-3">
          <label for="nivel_solicitacao" class="form-label">Média Obj. Operacionais</label>
         <input type="text" class="form-control" name="operacionais" required="" value="{{ $nota }}">
        </div>
      </div>
      <div class="col-6">
        <div class="mb-3">
          <label for="nivel_solicitacao" class="form-label">Média Asp. Comportamentais</label>
         <input type="text" class="form-control" name="comportamentais" required="">
        </div>
      </div>
    </div>
    <div class="text-end">
     
      <button type="submit" class="btn btn-primary btn-sm">Concluir Avaliação</button>
    </div>
 

</form>   
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->







