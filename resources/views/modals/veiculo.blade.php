<!-- Compose Modal -->
<div id="veiculo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Adicionar Veiculo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('add.veiculo') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf   
                    <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="matricula" class="form-label">Matricula</label>
                                    <input type="text" class="form-control" name="matricula" required="" placeholder="Coloque uma matricula">
                                    <span class="error-message text-danger" id="matricula-error"></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="capacidade" class="form-label">Capacidade</label>
                                    <input type="number" class="form-control" name="capacidade" placeholder="Capacidade do veiculo" min="2" required="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="marca" class="form-label">Marca</label>
                                    <input type="text" class="form-control" name="marca" required="" placeholder="coloque uma marca">
                                    <span class="error-message text-danger" id="marca-error"></span>
                                </div>
                            </div>
                            <div class ="col-6">
                                <div class="mb-3">
                                    <label for="modelo" class="form-label">Modelo</label>
                                    <input type="text" class="form-control" name="modelo" required="" placeholder="coloque um modelo">
                                    <span class="error-message text-danger" id="modelo-error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="descricao" class="form-label">Descrição</label>
                                    <textarea class="form-control" name="descricao" id="descricao" cols="10" rows="5" style="resize: none;" placeholder="Descrição suscinta do estado do veiculo" required=""></textarea>
                                    <span class="error-message text-danger" id="descricao-error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="dismiss">Cancelar</button>
                            <button class="btn btn-primary btn-sm">Adicionar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script>
    function validateForm() {
        var matricula = document.forms["event-form"]["matricula"].value;
        var marca = document.forms["event-form"]["marca"].value;
        var modelo = document.forms["event-form"]["modelo"].value;
        var descricao = document.forms["event-form"]["descricao"].value;

        document.getElementById("matricula-error").textContent = '';
        document.getElementById("marca-error").textContent = '';
        document.getElementById("modelo-error").textContent = '';
        document.getElementById("descricao-error").textContent = '';

        if (!/^([A-Z]{2}-\d{2}-\d{2}-[A-Z]{2}|[A-Z]{3}-\d{4})$/.test(matricula)) {
            document.getElementById("matricula-error").textContent = "AA-01-12-LD OU GPL-1234";
            return false;
        }

        if (marca.length < 2) {
            document.getElementById("marca-error").textContent = "Marca ao menos 2 caracteres";
            return false;
        }

        if (modelo.length < 2) {
            document.getElementById("modelo-error").textContent = "Modelo muito curto";
            return false;
        }

        if (descricao.length < 5) {
            document.getElementById("descricao-error").textContent = "Descrição invalida";
            return false;
        }
    }
</script>
