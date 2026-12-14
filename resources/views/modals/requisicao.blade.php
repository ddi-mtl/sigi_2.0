

  <!-- Compose Modal -->
<div id="requisicao" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Nova Requisição</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
             
<!-- Multi-Step Form -->
 <form method="POST" class="needs-validation" name="event-form" id="multiStepForm" novalidate="" action="{{ route('add.requisicao') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
    @csrf

  <!-- Step 1: Informações Gerais -->
  <div class="step step1 active">
    <div class="row">
      <div class="col-8">
        <div class="mb-3">
          <label for="description" class="form-label">Descrição do Mérito</label>
          <input type="text" class="form-control" required name="description" placeholder="Coloque uma Descrição">
        </div>
      </div>
      <div class="col-4">
        <div class="mb-3">
          <label for="nivel_solicitacao" class="form-label">Nível de Urgência</label>
          <select class="form-control" name="nivel_solicitacao" required>
            <option value="normal">Normal</option>
            <option value="urgente">Urgente</option>
          </select>
        </div>
      </div>
    </div>
    <hr>
   
  </div>
  <fieldset>
    <div class="row">
        <div class="etinerario-container">
            <div class="row">
                <div class="col-8">
                    <div class="mb-3">
                        <label for="designacao">Designação do Equipamento</label>
                        <input type="text" name="designacao[]" class="form-control etinerario-input" placeholder="Designação e referência" required="">
                    </div>
                </div>
              
                <div class="col-4">
                    <div class="mb-3">
                        <label for="quantidade">Quantidade</label>
                        <input type="text" name="quantidade[]" class="form-control descricao-input" placeholder="Quantidade" required="">
                    </div>
                </div>
            </div>
            <div class="row">
              <div class="col-12">
                  <div class="mb-3">
                      <label for="justificacao">Obs</label>
                      <textarea class="form-control" name="justificacao[]" id="" cols="5" rows="3" style="resize: none" placeholder="Observação Necessária" required=""></textarea>
                  </div>
              </div>
          </div>
        </div>
    </div>
    <button class="btn btn-primary btn-sm add-etinerario">Novo Equipamento</button>
    <hr>
    <br>
    <button type="button" class="btn btn-secondary btn-sm previous">Voltar</button>
    <button type="submit" class="btn btn-primary btn-sm next">Enviar Requisição</button>
</fieldset>

</form>

                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
      var currentStep = 0;

      $(".previous").click(function() {
          if (currentStep > 0) {
              currentStep--;
              showStep(currentStep);
          }
      });

      $(".add-etinerario").click(function() {
          var container = $(".etinerario-container");
          var newFieldset = $('<fieldset class="border border-dotted p-2 mb-3"></fieldset>');
          newFieldset.append('<div class="row">' +
                                  '<div class="col-8">' +
                                      '<div class="mb-3">' +
                                          '<label for="etinerario">Designação do Equipamento</label>' +
                                          '<input type="text" name="designacao[]" class="form-control etinerario-input" placeholder="Designação e referência" required>' +
                                      '</div>' +
                                  '</div>' +
                                  '<div class="col-4">' +
                                      '<div class="mb-3">' +
                                          '<label for="etinerario">Quantidade</label>' +
                                          '<input type="text" name="quantidade[]" class="form-control descricao-input" placeholder="Quantidade" required>' +
                                      '</div>' +
                                  '</div>' +
                              '</div>' +
                              '<div class="row">' +
                                  '<div class="col-12">' +
                                      '<div class="mb-3">' +
                                          '<label for="etinerario">Obs</label>' +
                                          '<textarea class="form-control" name="justificao[]" id="" cols="5" rows="3" style="resize: none" placeholder="Observação Necessária"></textarea>' +
                                      '</div>' +
                                  '</div>' +
                              '</div>');

          // Add delete button
          var deleteButton = $('<button type="button" class="btn btn-danger btn-sm delete-fieldset">Delete</button>');
          deleteButton.click(function() {
              newFieldset.remove();
          });
          newFieldset.append(deleteButton);

          container.append(newFieldset);
      });

      showStep(currentStep);
  });
</script>








