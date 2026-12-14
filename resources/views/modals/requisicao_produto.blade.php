
  <!-- Compose Modal -->
<div id="requisicao_produto{{$peticao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Novo Produto/Serviço da Requisição</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
             
<!-- Multi-Step Form -->
 <form method="POST" class="needs-validation" name="event-form" id="multiStepForm" novalidate="" action="{{ route('add.requisicao.produto') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
    @csrf
  <!-- Step 2: Produto Informações -->
  <input type="hidden" name="peticao" value="{{$peticao->id}}">
    <div class="row">
      <div class="col-6">
        <div class="mb-3">
          <label for="designacao" class="form-label">Designação</label>
          <input class="form-control" type="text" name="designacao" placeholder="Coloque a Designação" required>
        </div>
      </div>
      <div class="col-6">
        <div class="mb-3">
          <label for="grupo" class="form-label">Grupo de Compra</label>
          <select name="grupo" class="form-control">
            <option value="Equipamento Administrativo">Equipamento Administrativo</option>
            <option value="Equipamento Basico">Equipamento Basico</option>
            <option value="Serviços">Serviços</option>
            <option value="Rede Core">Rede Core</option>
            <option value="Equipamento Informatico">Equipamento Informatico</option>
            <option value="Equipamento Networking">Equipamento Networking</option>
            <option value="Sw/Aplicações">Sw/Aplicações</option>
            <option value="Meios">Meios</option>
            <option value="Rede Cliente">Rede Cliente</option>
            <option value="Equipamento Teste & Medida">Equipamento Teste & Medida</option>
            <option value="Publicidade & Marketing">Publicidade & Marketing</option>
            <option value="Internet">Internet</option>
            <option value="Outros">Outros</option>
            <!-- Add more options as needed -->
          </select>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-6">
        <div class="mb-3">
          <label for="preco" class="form-label">Preço unitário</label>
          <input class="form-control" type="number" name="preco" placeholder="Preço Unitário" required>
        </div>
      </div>
      <div class="col-6">
        <div class="mb-3">
          <label for="quantidade" class="form-label">Quantidade</label>
          <input class="form-control" type="number" name="quantidade" placeholder="Quantidade de Produto" required>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="mb-3">
          <label for="justificacao" class="form-label">Justificação/Observações:</label>
          <textarea class="form-control" name="justificacao" cols="5" rows="2" style="resize: none;" required placeholder="Motivação da Compra"></textarea>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-6">
        <div class="mb-3">
          <label for="fornecedor" class="form-label">Fornecedor</label>
          <input class="form-control" type="text" name="fornecedor" required placeholder="Coloque o Nome do Fornecedor">
        </div>
      </div>
      <div class="col-6">
        <div class="mb-3">
          <label for="nif" class="form-label">NIF do Fornecedor</label>
          <input class="form-control" type="text" name="nif" required placeholder="Coloque o NIF do Fornecedor">
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-6">
        <div class="mb-3">
          <label for="proforma" class="form-label">Proforma do Fornecedor</label>
          <input class="form-control" type="file" name="proforma" required>
        </div>
      </div>
      <div class="col-6">
        <div class="mb-3">
          <label for="comparado" class="form-label">Outras Proformas</label>
          <input class="form-control" type="file" name="comparado[]" required multiple>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="mb-3">
          <label for="fundamento" class="form-label">Escolha fundamentada</label>
          <textarea class="form-control" name="fundamento" cols="5" rows="2" style="resize: none;" required placeholder="Escolha fundamentada do Fornecedor e pedido de Adjudicação"></textarea>
        </div>
      </div>
    </div>
    <div class="text-end">
      <button type="submit" class="btn btn-primary btn-sm">Adicionar Produto</button>
    </div>
</form>

                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->





