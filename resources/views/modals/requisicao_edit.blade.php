 <!-- Compose Modal -->
<div id="requisicao_edit{{$peticao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Editando Requisição</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
             
<!-- Multi-Step Form -->
 <form method="POST" class="needs-validation" name="event-form" id="multiStepForm" novalidate="" action="{{ route('edit.requisicao') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
    @csrf

    <input type="hidden" name="peticao" value="{{$peticao->id}}">

  <!-- Step 1: Informações Gerais -->
  <div class="step step1 active">
    <legend>Passo 1: Informações Gerais da Requisição</legend>
    <div class="row">
      <div class="col-6">
        <div class="mb-3">
          <label for="description" class="form-label">Descrição do Mérito</label>
          <input type="text" class="form-control" required name="description" placeholder="Coloque uma Descrição" value="{{$peticao->descricao}}">
        </div>
      </div>
      <div class="col-6">
        <div class="mb-3">
          <label for="area_solicitacao" class="form-label">Área da Solicitação</label>
          <select class="form-control" name="area" required>
            <option value="{{$peticao->area}}" selected>Aréa {{$peticao->area}}</option>
            <option value="tecnica">Área Técnica</option>
            <option value="administrativa">Área Administrativa</option>
            <option value="outra">Outra Área</option>
          </select>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-6">
        <div class="mb-3">
          <label for="nivel_solicitacao" class="form-label">Nível de Urgência</label>
          <select class="form-control" name="nivel" required>
            <option value="{{$peticao->nivel}}" selected>{{$peticao->nivel}}</option>
            <option value="normal">Normal</option>
            <option value="urgente">Urgente</option>
          </select>
        </div>
      </div>
      <div class="col-6">
        <div class="mb-3">
          <label for="tipo_compra" class="form-label">Tipo de Compra</label>
          <select class="form-control" name="tipo" required>
          <option value="{{$peticao->tipo}}" selected>{{$peticao->tipo}}</option>
            <option value="especifica">Específica</option>
            <option value="geral">Geral</option>
            <option value="acordo_quadro">Acordo Quadro</option>
          </select>
        </div>
      </div>
    </div>
    
  </div>


    <div class="text-end">
     
      <button type="submit" class="btn btn-success btn-sm">Actualizar</button>
    </div>
 

</form>

                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->






