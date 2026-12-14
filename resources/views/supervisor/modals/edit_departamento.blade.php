{{-- Modal único, preenchido por JavaScript a partir dos data-* do botão "Editar departamento" --}}
<div class="modal fade" id="editar_departamento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('update_departamento') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="ed-id">
                <div class="modal-header">
                    <h4 class="modal-title">Editar departamento</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="ed-nome">Designação do departamento</label>
                            <input class="form-control" type="text" name="departamento" id="ed-nome" maxlength="50" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="ed-sigla">Sigla</label>
                            <input class="form-control" type="text" name="sigla" id="ed-sigla" maxlength="10" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="ed-direccao">Direção</label>
                            <select class="form-select" name="direccao" id="ed-direccao" required>
                                @foreach ($direccaos as $direccao)
                                    <option value="{{ $direccao->id }}">{{ $direccao->direccao }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ed-chefe">Chefe de departamento</label>
                            <select class="form-select" name="chefe" id="ed-chefe">
                                <option value="">Sem chefe</option>
                                <option value="director">O próprio director da direção</option>
                                @include('supervisor.modals.partials.opcoes_colaboradores', ['lista' => $candidatos])
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ed-coordenador">Coordenador</label>
                            <select class="form-select" name="coordenador" id="ed-coordenador">
                                <option value="">Sem coordenador</option>
                                <option value="director">O próprio director da direção</option>
                                @include('supervisor.modals.partials.opcoes_colaboradores', ['lista' => $candidatos])
                            </select>
                        </div>
                    </div>
                    <div class="form-text mb-3">
                        Quem for escolhido passa a pertencer a este departamento. Se já era chefe ou coordenador de outra área,
                        essa área fica sem chefe/coordenador. O chefe/coordenador anterior continua no departamento como técnico.
                    </div>
                    <div class="mb-1">
                        <label class="form-label" for="ed-avatar">Nova imagem <small class="text-muted">(opcional)</small></label>
                        <input class="form-control" type="file" name="avatar" id="ed-avatar" accept="image/*">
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
