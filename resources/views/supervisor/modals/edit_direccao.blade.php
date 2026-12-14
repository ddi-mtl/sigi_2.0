{{-- Modal único, preenchido por JavaScript a partir dos data-* do botão "Editar direção" --}}
<div class="modal fade" id="editar_direccao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('update_direccao') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="edr-id">
                <div class="modal-header">
                    <h4 class="modal-title">Editar direção</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="edr-nome">Designação da direção</label>
                            <input class="form-control" type="text" name="direccao" id="edr-nome" maxlength="50" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="edr-sigla">Sigla</label>
                            <input class="form-control" type="text" name="sigla" id="edr-sigla" maxlength="10" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="edr-enq">Enquadramento</label>
                        <textarea class="form-control" name="enquadramento" id="edr-enq" rows="3" maxlength="250" style="resize:none" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="edr-director">Director</label>
                            <select class="form-select" name="director" id="edr-director" required>
                                @include('supervisor.modals.partials.opcoes_colaboradores', ['lista' => $colaboradores])
                            </select>
                            <div class="form-text">
                                Ao trocar o director, o anterior passa a técnico e o novo recebe o papel de director.
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="edr-avatar">Nova imagem <small class="text-muted">(opcional)</small></label>
                            <input class="form-control" type="file" name="avatar" id="edr-avatar" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>
