<div class="modal fade" id="pop_colaborador" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('agregar_colaborador') }}">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Agregar colaboradores ao departamento</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="agregar-departamento">Departamento de destino</label>
                        <select class="form-select" name="departamento" id="agregar-departamento" required>
                            <option value="">Selecione o departamento</option>
                            @foreach ($departamentos as $dep)
                                <option value="{{ $dep->id }}">{{ $dep->departamento }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="form-label">Colaboradores</label>
                    <input type="text" class="form-control mb-2" data-filtro="#lista-agregar"
                           placeholder="Pesquisar por nome ou departamento actual...">

                    <div class="list-group org-lista" id="lista-agregar">
                        @foreach ($candidatos as $c)
                            @php
                                $depC    = optional($meus->firstWhere('colaborador', $c->id))->departamento;
                                $nomeDep = $depC ? optional($departamentos->firstWhere('id', $depC))->departamento : null;
                                $coordDe = $departamentos->firstWhere('coordenador', $c->id);
                                $chefeDe = $departamentos->firstWhere('chefe', $c->id);
                            @endphp
                            <label class="list-group-item d-flex align-items-center item-busca"
                                   data-busca="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($c->name . ' ' . $nomeDep)) }}">
                                <input class="form-check-input me-3" type="checkbox" name="colaboradores[]" value="{{ $c->id }}">
                                <span class="flex-grow-1">{{ $c->name }}</span>
                                @if ($coordDe)
                                    <span class="badge bg-primary ms-1">Coordena: {{ $coordDe->departamento }}</span>
                                @elseif ($chefeDe)
                                    <span class="badge bg-warning ms-1">Chefia: {{ $chefeDe->departamento }}</span>
                                @elseif ($nomeDep)
                                    <span class="badge bg-info ms-1">Actual: {{ $nomeDep }}</span>
                                @else
                                    <span class="badge bg-secondary ms-1">Sem departamento</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                    <small class="text-muted d-block mt-2">
                        Quem não tem departamento é inserido; quem já tem é transferido. Quem era coordenador/chefe de outra área
                        deixa de o ser nela.
                    </small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Agregar</button>
                </div>
            </form>
        </div>
    </div>
</div>
