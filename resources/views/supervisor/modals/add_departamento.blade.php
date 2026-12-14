<div class="modal fade" id="add_departamento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('add_departamento') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Cadastrar departamento</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="ad-nome">Designação do departamento</label>
                            <input class="form-control" type="text" name="departamento" id="ad-nome" maxlength="50" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="ad-sigla">Sigla</label>
                            <input class="form-control" type="text" name="sigla" id="ad-sigla" maxlength="10" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="ad-direccao">Direção</label>
                            <select class="form-select" name="direccao" id="ad-direccao" required>
                                <option value="">Selecione a direção</option>
                                @foreach ($direccaos as $direccao)
                                    <option value="{{ $direccao->id }}">{{ $direccao->direccao }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ad-chefe">Chefe de departamento</label>
                            <select class="form-select" name="chefe" id="ad-chefe">
                                <option value="">Sem chefe</option>
                                <option value="director">O próprio director da direção</option>
                                @include('supervisor.modals.partials.opcoes_colaboradores', ['lista' => $candidatos])
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="ad-coordenador">Coordenador</label>
                            <select class="form-select" name="coordenador" id="ad-coordenador">
                                <option value="">Sem coordenador</option>
                                <option value="director">O próprio director da direção</option>
                                @include('supervisor.modals.partials.opcoes_colaboradores', ['lista' => $candidatos])
                            </select>
                        </div>
                    </div>
                    <div class="form-text mb-3">
                        Quem for escolhido passa a pertencer a este departamento. Se já era chefe ou coordenador de outra área,
                        essa área fica sem chefe/coordenador.
                    </div>
                    <div class="mb-1">
                        <label class="form-label" for="ad-avatar">Imagem <small class="text-muted">(opcional)</small></label>
                        <input class="form-control" type="file" name="avatar" id="ad-avatar" accept="image/*">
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
