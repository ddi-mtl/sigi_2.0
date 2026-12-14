<!-- Compose Modal -->
<div id="requisicao_produto_update{{$peticao->id}}" class="modal fade" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true" style="z-index: 999999999999999;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Novo Produto/Serviço da Requisição</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">

                    <!-- Multi-Step Form -->
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="designacao" class="form-label">Selecione O Produto/Serviço</label>
                                <select name="produto" id="produtoDropdown" class="form-control">
                                    <option value="">Selecione o produto/serviço</option>
                                    @foreach($demandas as $demanda)
                                    @if($demanda->peticao == $peticao->id)
                                    <option value="{{$demanda->id}}">{{$demanda->designacao}}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Form to display the selected demanda information -->
                    <form method="POST" class="needs-validation" name="event-form" id="demandaInfoForm" novalidate="" action="{{ route('update.requisicao.produto') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
                        <input type="hidden" name="opt" value="edit">
                        <input type="hidden" name="demanda" id="demandaInput" reandonly>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="designacao" class="form-label">Designação</label>
                                    <input class="form-control" type="text" name="designacao" id="designacaoInput" placeholder="Designação" readonly>
                                </div>
                            </div>
                            
                            </div>
                            <div class="row">
                              <div class="col-6">
                                <div class="mb-3">
                                  <label for="Preco">Preço Unitario</label>
                                  <input class="form-control" type="text" name="preco" id="precoInput" placeholder="Preço" readonly>
                                </div>
                              </div>
                              <div class="col-6">
                                <div class="mb-3">
                                  <label for="Preco">Quantidade</label>
                                  <input class="form-control" type="text" name="quantidade" id="quantidadeInput" placeholder="Preço" readonly>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="designacao" class="form-label">Motivo da Compra</label>
                                    <textarea class="form-control" type="text" name="justificacao" id="motivoInput" readonly></textarea>
                                </div>
                            </div>
                            
                            </div>
                            <div class="row">
                              <div class="col-6">
                                <div class="mb-3">
                                  <label for="Preco">Fornecedor</label>
                                  <input class="form-control" type="text" name="fornecedor" id="fornecedorInput" placeholder="Preço" readonly>
                                </div>
                              </div>
                              <div class="col-6">
                                <div class="mb-3">
                                  <label for="Preco">Nif Fornecedor</label>
                                  <input class="form-control" type="text" name="nif" id="nifInput" placeholder="Preço" readonly>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-6">
                                <div class="mb-3">
                                  <label for="Preco">Proforma</label>
                                  <input class="form-control" type="file" name="proforma" readonly>  
                                </div>
                              </div>
                              <div class="col-6">
                                <div class="mb-3">
                                  <label for="Preco">Outras Proformas</label>
                                  <input class="form-control" type="file" name="outras" readonly>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="designacao" class="form-label">Justificação</label>
                                    <textarea class="form-control" type="text" name="fundamentacao" id="fundamentacaoInput" readonly></textarea>
                                </div>
                            </div>
                            
                            </div>
                            <div class="text-end">
     
      <button type="submit" class="btn btn-success btn-sm">Actualizar</button>
    </div>
                       
                        <!-- Add other fields as needed -->
                    </form>
                    <form method="POST" class="needs-validation" name="event-form" id="demandaInfoForms" novalidate="" action="{{ route('update.requisicao.produto') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
                        <input type="hidden" name="opt" value="delete">
                        <input type="hidden" name="demanda" id="demandaInputDelete" readonly>
                    
                    <div class="text-end">
     
                    <button class="btn btn-danger btn-sm prev-step">Eliminar</button>
    </div>
                    </form>

                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Include jQuery and add the following script -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function () {
        // Event listener for changes in the dropdown
        $('#produtoDropdown').on('change', function () {
            var demandaId = $(this).val();

            // AJAX request to fetch demanda information
            $.ajax({
                url: '/fetch-demanda-info/' + demandaId, // Adjust the route to fetch demanda info
                method: 'GET',
                success: function (data) {
                    // Populate the form with the fetched demanda information
                    $('#designacaoInput').val(data.designacao);
                    $('#precoInput').val(data.preco_unitario);
                    $('#quantidadeInput').val(data.quantidade);
                    $('#motivoInput').val(data.justificacao);
                    $('#fornecedorInput').val(data.fornecedor);
                    $('#nifInput').val(data.nif_fornecedor);
                    $('#fundamentacaoInput').val(data.fundamentacao);
                    $('#demandaInput').val(data.id);
                    $('#demandaInputDelete').val(data.id);
                    // Enable the input fields if needed
                    $('#demandaInfoForm input').prop('readonly', false);
                    $('#demandaInfoForms input').prop('readonly', false);
                },
                error: function (error) {
                    console.log(error);
                }
            });
        });
    });
</script>
