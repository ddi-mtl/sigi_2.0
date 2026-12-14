<div class="modal fade" id="add_objectivo{{$trimestre->id}}" tabindex="-1" aria-labelledby="addObjectiveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addObjectiveModalLabel">
                    <i class="mdi mdi-plus-circle-outline me-2"></i>Novo Objectivo Operacional
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                <form method="POST" action="{{ route('add_objectivo_apoio') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="trimestre" value="{{$trimestre->id}}">
                    <input type="hidden" name="departamento" value="{{$departamentos->id}}">

                    <!-- Basic Information Section -->
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3 text-primary">
                            <i class="mdi mdi-information-outline me-1"></i> Informação Básica
                        </h6>
                        
                        <div class="row g-3">
                            <!-- Strategic Alignment -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Alinhamento Estratégico</label>
                                <select class="form-select" name="estrategia" required>
                                    <option value="" selected disabled>Selecione uma estratégia</option>
                                    @foreach ($estrategias as $estrategia)
                                    <option value="{{ $estrategia->id }}">{{ $estrategia->estrategia }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Selecione uma estratégia</div>
                            </div>

                            <!-- Department -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Departamento Responsável</label>
                                <select class="form-select" name="departamento" required>
                                    <option value="0">Todos Departamentos</option>
                                    
                                    <option value="{{ $departamentos->id }}">{{ $departamentos->departamento }}</option>
                                   
                                </select>
                                <div class="invalid-feedback">Selecione um departamento</div>
                            </div>

                            <!-- Objective Description -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Descrição do Objectivo</label>
                                <textarea class="form-control" name="objectivo" rows="3" placeholder="Descreva o objectivo operacional..." required></textarea>
                                <div class="invalid-feedback">Insira a descrição do objectivo</div>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Metrics Section -->
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3 text-primary">
                            <i class="mdi mdi-chart-line me-1"></i> Métricas de Desempenho
                        </h6>
                        
                        <div class="row g-3">
                            <!-- Performance Standard -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Padrão de Desempenho</label>
                                <textarea class="form-control" name="padrao" rows="2" placeholder="O que pretende atingir?" required></textarea>
                                <div class="invalid-feedback">Defina o padrão de desempenho</div>
                            </div>

                            <!-- Execution Deadline -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Prazo de Execução</label>
                                <textarea class="form-control" name="prazo" rows="2" placeholder="Prazo estimado (dias/semanas)" required></textarea>
                                <div class="invalid-feedback">Indique o prazo de execução</div>
                            </div>

                            <!-- Performance Indicator -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Indicador de Desempenho</label>
                                <textarea class="form-control" name="indicador" rows="2" placeholder="Como será medido o sucesso?" required></textarea>
                                <div class="invalid-feedback">Defina o indicador de desempenho</div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="mdi mdi-close me-1"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save-outline me-1"></i> Adicionar Objectivo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>