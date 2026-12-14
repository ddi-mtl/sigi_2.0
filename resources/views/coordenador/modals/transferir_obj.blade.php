<div class="modal fade" id="transferir_objectivo{{$trimestre->id}}" tabindex="-1" aria-labelledby="transferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="transferModalLabel">
                    <i class="mdi mdi-swap-horizontal me-2"></i>Transferir Objectivos
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form method="POST" action="{{ route('transferir_objectivo_apoio') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="trimestre" value="{{$trimestre->id}}">
               
                
                <div class="modal-body p-4">
                    <!-- Objectives Selection -->
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3 text-muted">
                            <i class="mdi mdi-checkbox-marked-outline me-1"></i> Objectivos Disponíveis
                        </h6>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            @foreach ($objectivos as $objectivo)
                                @if ($objectivo->trimestre == $trimestre->id)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="objectivos[]" 
                                           id="obj_{{ $objectivo->id }}" value="{{ $objectivo->id }}">
                                    <label class="form-check-label d-flex align-items-center" for="obj_{{ $objectivo->id }}">
                                        <span class="text-truncate" style="max-width: 90%">{{ $objectivo->objectivo }}</span>
                                    </label>
                                </div>
                                @endif
                            @endforeach
                            
                            @if($objectivos->where('trimestre', $trimestre->id)->count() == 0)
                            <div class="text-center text-muted py-3">
                                <i class="mdi mdi-information-outline me-1"></i> Nenhum objectivo disponível
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Target Quarter Selection -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="mdi mdi-calendar-arrow-right me-1"></i> Transferir para:
                        </label>
                        <select class="form-select" name="target_trimestre" required>
                            <option value="" disabled selected>Selecione o trimestre destino</option>
                            @foreach ($trimestres as $target)
                                @if ($target->status != 'close' && $target->id != $trimestre->id)
                                <option value="{{ $target->id }}">
                                    {{ $target->trimestre }}º trimestre ({{ $target->ano }})
                                    @if($target->status == 'open')
                                    <span class="text-success">• Activo</span>
                                    @endif
                                </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="mdi mdi-close me-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="mdi mdi-swap-horizontal me-1"></i> Transferir Objectivos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>