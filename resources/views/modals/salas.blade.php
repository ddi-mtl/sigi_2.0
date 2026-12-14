@php
use Carbon\Carbon;
use Carbon\CarbonPeriod;
@endphp
<div class="modal fade" id="salasModal" tabindex="-1" aria-labelledby="salasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="salasModalLabel">Salas Disponíveis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Data</label>
                        <input type="date" class="form-control" id="dataConsulta" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hora</label>
                        <input type="time" class="form-control" id="horaConsulta" value="{{ date('H:i') }}">
                    </div>
                </div>
                
                <div class="d-grid gap-2 mb-3">
                    <button class="btn btn-primary" id="consultarSalas">Consultar Disponibilidade</button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Sala</th>
                                <th>Capacidade</th>
                                <th>Recursos</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="tabelaSalas">
                            @foreach($salas as $sala)
                            <!-- Modal Disponibilidade -->
    <div class="modal fade" id="disponibilidadeModal-{{ $sala->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Disponibilidade da Sala: {{ $sala->descricao }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            

                            $hoje = Carbon::today();
                            $dias = [];
                            $periodo = CarbonPeriod::create($hoje, $hoje->addDays(10));
                            foreach ($periodo as $dia) {
                                if ($dia->isWeekend()) continue;
                                $ocupada = $reuniaos->where('lugar', $sala->id)
                                    ->where('data', $dia->format('Y-m-d'))
                                    ->count() > 0;
                                $dias[] = [
                                    'data' => $dia->format('d/m/Y'),
                                    'status' => $ocupada ? 'Ocupada' : 'Disponível'
                                ];
                                if (count($dias) == 7) break;
                            }
                        @endphp

                        @foreach($dias as $dia)
                        <tr>
                            <td>{{ $dia['data'] }}</td>
                            <td>
                                <span class="badge {{ $dia['status'] == 'Disponível' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $dia['status'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
      </div>
    </div>
                            <tr>
                                <td>{{ $sala->descricao }}</td>
                                <td>{{ $sala->capacidade }} pessoas</td>
                                <td>
                                     @foreach($recursos as $recurso)
                                     @if($recurso->sala == $sala->id)
                                     <span class="badge bg-info me-1">{{ $recurso->recurso }}</span>
                                     @endif
                                      
                                     @endforeach
                                    
                                    
                                </td>
                                <td>
                                    <span class="badge bg-success" id="status-{{ $sala->id }}">Disponível</span>
                                </td>
                                <td>
                                    <a href="javascript:void(0)" 
                                    class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#disponibilidadeModal-{{ $sala->id }}">
                                        Ver Disponibilidade
                                    </a>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>