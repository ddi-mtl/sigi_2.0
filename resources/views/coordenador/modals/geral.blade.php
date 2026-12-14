<!-- Compose Modal -->
<div id="geral{{$solicitacao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Dar Paracer da Solicitação de Gozo de Férias</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                <form method="POST" class="requires-validation" name="event-form" id="form-event" novalidate action="{{ route('geral.parecer.apoio') }}" enctype="multipart/form-data">
                    @csrf
                        <input type="hidden" name="solicitacao" value="{{ htmlspecialchars($solicitacao->id, ENT_QUOTES, 'UTF-8') }}">
                        <div class="mb-3">
                            <label for="parecer" class="form-label">Parecer da Solicitação</label>
                            <select name="progress" id="" class="form-control" require="" type="number">
                                <option value="20">Aprovar</option>
                                <option value="-60">Não Aprovar</option>
                                <option value="1">Solicitar Outra Data</option>
                            </select>
                        </div>

                       

                        <div class="mb-3">
                            <label for="motivo" class="form-label">Motivo de Solicitação de Férias</label>
                            <textarea class="form-control" name="motivo" id="motivo" cols="30" rows="5" style="resize: none;" placeholder="Campo Não Obrigatório" require=""></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><i class="mdi mdi-send me-1"></i> Enviar Solicitação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
