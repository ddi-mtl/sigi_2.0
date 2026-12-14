<div class="modal fade" id="add_direccao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('add_direccao') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Cadastrar direção</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="adr-nome">Designação da direção</label>
                            <input class="form-control" type="text" name="direccao" id="adr-nome" maxlength="50" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="adr-sigla">Sigla</label>
                            <input class="form-control" type="text" name="sigla" id="adr-sigla" maxlength="10" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="adr-enq">Enquadramento</label>
                        <textarea class="form-control" name="enquadramento" id="adr-enq" rows="3" maxlength="250" style="resize:none" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="adr-director">Director</label>
                            <select class="form-select" name="director" id="adr-director" required>
                                <option value="">Selecione o director</option>
                                @include('supervisor.modals.partials.opcoes_colaboradores', ['lista' => $colaboradores])
                            </select>
                            <div class="form-text">Quem já é director de outra direção aparece desativado.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="adr-avatar">Imagem <small class="text-muted">(opcional)</small></label>
                            <input class="form-control" type="file" name="avatar" id="adr-avatar" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Cadastrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
