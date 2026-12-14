<!-- Compose Modal -->
<div id="justificativos_apply{{$falta->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Dar Tratamento a Justificação</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                    <div class="text-end">
                       
                        @if($agendas->where('colaborador',$falta->colaborador)->count() > 0)
                        @foreach($agendas as $agenda)
                        @if($agenda->colaborador == $falta->colaborador)
                        @if($agenda->dias == 0)
                        <span class="text-warning">{{$agenda->dias}} dias e {{$agenda->horas}} horas de férias restantes</span>
                        @else
                        <span class="text-primary">{{$agenda->dias}} dias e {{$agenda->horas}} horas de férias restantes</span>
                        @endif
                        @else
                        @endif
                        @endforeach
                        @else
                        <span class="text-danger">Deve colocar o total de Férias do Colaborador</span>
                        @endif
                    </div>
                    
                    <label for="efeito" class="form-label">Efeito nas Férias:</label>
                    <p> 
                        @if($falta->efeito== 'falta')
                        <i>Sem Efeito Nas Férias (Falta Justificada)</i>
                        @else
                        <i>Descontar Ausência Nas Minhas Férias</i>
                        @endif
                       
                    </p>
                
               <hr>
               <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('justifica.capital') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                        @csrf
                        <input type="hidden" name="falta" value="{{$falta->id}}">
                        @foreach($agendas as $agenda)
                        @if($agenda->colaborador == $falta->colaborador)
                        <input type="hidden" name="agenda" value="{{$agenda->id}}">
                        <input type="hidden" name="dias" value="{{$agenda->dias}}">
                        <input type="hidden" name="horas" value="{{$agenda->horas}}">
                        @endif

                        @endforeach

               <div class="mb-3">
                            <label for="efeito" class="form-label">Confirmar Efeito nas Férias</label>
                            <select name="efeito" id="efeito" class="form-control" required>
                                <option value="">Escolha uma opção</option>
                                <option value="ferias">Descontar Ausência Nas Férias</option>
                                <option value="falta">Sem Efeito Nas Férias (Falta Justificada)</option>
                            </select>
                        </div>
                
               <br>
                <div class="text-end">
                       <button class="btn btn-primary btn-sm">confirmar <i class="mdi mdi-send me-1"></i></button>
                    </div>
               </form>



             
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->




