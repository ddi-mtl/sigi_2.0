<!-- Modal Agenda -->
<div class="modal fade" id="agendaModal{{ $sala->id }}" tabindex="-1" aria-labelledby="agendaLabel{{ $sala->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="agendaLabel{{ $sala->id }}">
          Agenda da Sala - {{ $sala->descricao }}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">

        @php
            $eventosSala = $eventos->where('sala', $sala->id);
        @endphp

        @if($eventosSala->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Organizador</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($eventosSala as $evento)
                        @php
                            $reuniao = $reunioes->where('id', $evento->reuniao)->first();
                            $colaborador = $colaboradores->where('id', $reuniao->anfitreao)->first();
                        @endphp
                        <tr>
                            <td>{{ $evento->evento }} ({{ $reuniao->titulo }})</td>
                            <td>{{ \Carbon\Carbon::parse($evento->data_inicio)->format('d/m/Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($evento->data_fim)->format('d/m/Y H:i') }}</td>
                            <td>{{ $colaborador->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">Nenhuma reunião agendada para esta sala.</p>
        @endif

      </div>
    </div>
  </div>
</div>
