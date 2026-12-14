<div class="modal fade" id="eventoModal" tabindex="-1" aria-labelledby="eventoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="eventoModalLabel">Agendar Novo Evento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('meeting.add') }}" id="eventoForm">
          @csrf

          <!-- Step 1: Tipo e Título -->
          <div class="step" id="step1">
            <div class="mb-3">
              <label class="form-label">Título do Evento</label>
              <input type="text" class="form-control" name="titulo" required>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Tipo de Evento</label>
                <select class="form-select" name="evento" required>
                  <option value="">Selecione</option>
                  <option value="reuniao">Reunião</option>
                  <option value="brainstorming">Brainstorming</option>
                  <option value="apresentacao">Apresentação</option>
                  <option value="entrevista">Entrevista</option>
                  <option value="outro">Outro</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nível do Evento</label>
                <select class="form-select" name="nivel" required>
                  <option value="">Selecione</option>
                  <option value="operacional">Operacional</option>
                  <option value="estrategico">Estratégico</option>
                  <option value="outro">Outro</option>
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Objetivo</label>
              <textarea class="form-control" name="objectivo" rows="4"></textarea>
            </div>
            <button type="button" class="btn btn-primary next-step">Próximo</button>
          </div>

          <!-- Step 2: Sala e Datas -->
          <div class="step" id="step2" style="display:none;">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Início</label>
                <input type="datetime-local" class="form-control" name="inicio" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Fim</label>
                <input type="datetime-local" class="form-control" name="fim" required>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Sala</label>
                <select class="form-select" name="local" id="selectSala" required>
                  <option value="">Selecione</option>
                  @foreach($salas as $sala)
                  <option value="{{ $sala->descricao }}" data-capacidade="{{ $sala->capacidade }}">
                    {{ $sala->descricao }} ({{ $sala->capacidade }} lugares)
                  </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Organizador</label>
                <select class="form-select" name="organizador_id" required>
                  @foreach($colaboradores as $colaborador)
                  <option value="{{ $colaborador->id }}">{{ $colaborador->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <button type="button" class="btn btn-secondary prev-step">Anterior</button>
            <button type="button" class="btn btn-primary next-step">Próximo</button>
          </div>

          <!-- Step 3: Seleção de Participantes -->
          <div class="step" id="step3" style="display:none;">
            <h6>Selecione os Participantes</h6>
            <div class="col-12 col-md-6 d-flex justify-content mt-2">
              <button type="button" id="selectAllBtn" class="btn btn-primary btn-sm">
                Selecionar Todos
              </button>
              <button type="button" id="deselectAllBtn" class="btn btn-outline-secondary btn-sm ms-2">
                Desmarcar Todos
              </button>
            </div>
            <input type="text" id="searchParticipantes" class="form-control mb-3" placeholder="Pesquisar participante...">

            <div class="table-responsive" style="max-height:300px; overflow-y:auto;">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>Selecionar</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Presença</th>
                  </tr>
                </thead>
                <tbody id="participantesTable">
                  <!-- Approach alternativa mais simples -->
                  @foreach($colaboradores as $colaborador)
                  <tr>
                    <td>
                      <input type="checkbox" class="form-check-input participante-checkbox"
                        name="participantes_ids[]" value="{{ $colaborador->id }}">
                    </td>
                    <td>{{ $colaborador->name }}</td>
                    <td>{{ $colaborador->email }}</td>
                    <td>
                      <select name="tipo_presenca[{{ $colaborador->id }}]" class="form-select" disabled>
                        <option value="presencial">Presencial</option>
                        <option value="remoto">Remoto</option>
                      </select>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <button type="button" class="btn btn-secondary prev-step">Anterior</button>
            <button type="submit" class="btn btn-success">Confirmar e Agendar</button>
          </div>

          <!-- Step 4: Confirmação -->


        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const steps = document.querySelectorAll('.step');
    let currentStep = 0;

    function showStep(i) {
      steps.forEach((s, idx) => s.style.display = idx === i ? 'block' : 'none');
    }
    showStep(currentStep);

    document.querySelectorAll('.next-step').forEach(btn => {
      btn.addEventListener('click', function() {
        if (currentStep === 2) { // indo para step4
          atualizarListaFinal();
        }
        currentStep++;
        if (currentStep >= steps.length) currentStep = steps.length - 1;
        showStep(currentStep);
      });
    });

    document.querySelectorAll('.prev-step').forEach(btn => {
      btn.addEventListener('click', function() {
        currentStep--;
        if (currentStep < 0) currentStep = 0;
        showStep(currentStep);
      });
    });

    // habilitar selects apenas quando checkbox é marcado
    document.querySelectorAll('.participante-checkbox').forEach(cb => {
      cb.addEventListener('change', function() {
        const select = this.closest('tr').querySelector('select');
        select.disabled = !this.checked;

        // Se não estiver selecionado, definir um valor padrão
        if (!this.checked) {
          select.value = 'presencial';
        }
      });
    });

    document.querySelectorAll('#participantesTable select').forEach(select => {
      select.disabled = true;
    });

    // pesquisa de participantes
    const searchInput = document.getElementById('searchParticipantes');
    searchInput.addEventListener('keyup', function() {
      const filtro = this.value.toLowerCase();
      document.querySelectorAll('#participantesTable tr').forEach(row => {
        const nome = row.cells[1].textContent.toLowerCase();
        const email = row.cells[2].textContent.toLowerCase();
        row.style.display = (nome.includes(filtro) || email.includes(filtro)) ? '' : 'none';
      });
    });

    // função para atualizar lista final (step4)

  });
</script>

<script>
  (function() {
    const selectAllBtn = document.getElementById("selectAllBtn");
    const deselectAllBtn = document.getElementById("deselectAllBtn");

    if (selectAllBtn) {
      selectAllBtn.addEventListener("click", function() {
        document.querySelectorAll(".form-check-input").forEach(chk => {
          if (!chk.disabled) {
            chk.checked = true;
          }
        });
      });
    }

    if (deselectAllBtn) {
      deselectAllBtn.addEventListener("click", function() {
        document.querySelectorAll(".form-check-input").forEach(chk => {
          if (!chk.disabled) {
            chk.checked = false;
          }
        });
      });
    }
  })();
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const eventoForm = document.getElementById('eventoForm');

    eventoForm.addEventListener('submit', function(e) {
      // conta quantos checkboxes estão selecionados
      const selecionados = document.querySelectorAll('.participante-checkbox:checked').length;

      if (selecionados < 2) {
        e.preventDefault(); // bloqueia envio do form
        alert("⚠️ É necessário selecionar pelo menos 2 participantes para agendar a reunião.");
      }
    });
  });
</script>