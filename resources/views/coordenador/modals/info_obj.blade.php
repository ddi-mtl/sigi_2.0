<!-- Objective Details Modal -->
<div class="modal fade" id="info_objectivo{{ $objectivo->id}}" tabindex="-1" aria-labelledby="objectiveDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="objectiveDetailLabel">
                    <i class="mdi mdi-information-outline me-2"></i>Detalhes do Objectivo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                <!-- Objective Overview -->
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3">Descrição</h6>
                    <div class="card bg-light border-0 p-3">
                        <p class="mb-0">{{ $objectivo->objectivo }}</p>
                    </div>
                </div>

                <!-- Stats Row -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm mb-3 mb-md-0">
                            <div class="card-body">
                                <h6 class="fw-semibold mb-3">
                                    <i class="mdi mdi-account-group-outline me-1"></i> Colaboradores
                                </h6>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary rounded-pill me-2">56</span>
                                    <span class="text-muted">executando este objectivo</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="fw-semibold mb-3">
                                    <i class="mdi mdi-office-building-outline me-1"></i> Departamento
                                </h6>
                                @if ($objectivo->departamento == 0)
                                    <span class="badge bg-soft-primary text-primary">Todos Departamentos</span>
                                @else
                                   
                                        @if ($departamentos->id == $objectivo->departamento)
                                        <span class="badge bg-soft-info text-info">{{ $departamentos->departamento }}</span>
                                        @endif
                                   
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Edit Form -->
                <form method="POST" action="{{ route('update_objectivo_apoio') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="obj" value="{{ $objectivo->id }}">
                    <input type="hidden" name="option" value="update">

                    <h6 class="fw-semibold mb-3 text-primary">
                        <i class="mdi mdi-pencil-outline me-1"></i> Editar Objectivo
                    </h6>

                    <div class="row g-3">
                        <!-- Objective Field -->
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Descrição do Objectivo</label>
                            <textarea class="form-control" name="objectivo" rows="3" required>{{ $objectivo->objectivo }}</textarea>
                        </div>

                        <!-- Department Field -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Departamento</label>
                            <select class="form-select" name="departamento" required>
                                @if ($objectivo->departamento == 0)
                                    <option value="0" selected>Todos Departamentos</option>
                                @else
                                   
                                        <option value="{{ $departamentos->id }}" {{ $objectivo->departamento == $departamentos->id ? 'selected' : '' }}>
                                            {{ $departamentos->departamento }}
                                        </option>
                                   
                                @endif
                            </select>
                        </div>

                        <!-- Strategy Field -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Estratégia Associada</label>
                            <select class="form-select" name="estrategia" required>
                                @foreach($estrategias as $estrategia)
                                    <option value="{{ $estrategia->id }}" {{ $objectivo->estrategia == $estrategia->id ? 'selected' : '' }}>
                                        {{ $estrategia->estrategia }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Transfer Field -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Transferir para Trimestre</label>
                            <select class="form-select" name="transferir" required>
                                @foreach($trimestres as $trimestre)
                                    @if($trimestre->status != 'close')
                                    <option value="{{ $trimestre->id }}" {{ $objectivo->trimestre == $trimestre->id ? 'selected' : '' }}>
                                        {{ $trimestre->trimestre }}º trimestre ({{ $trimestre->ano }})
                                    </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between mt-4">
                        <form action="{{ route('update_objectivo_apoio') }}" method="POST" class="delete-form">
                            @csrf
                            <input type="hidden" name="obj" value="{{ $objectivo->id }}">
                            <input type="hidden" name="option" value="delete">
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="mdi mdi-delete-outline me-1"></i> Eliminar
                            </button>
                        </form>

                        <div>
                            <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                <i class="mdi mdi-close me-1"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save-outline me-1"></i> Actualizar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>