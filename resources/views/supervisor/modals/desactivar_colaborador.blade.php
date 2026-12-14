 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="desactivar_colaborador{{ $colaborador->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Informação do colaborador</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              
                <div class="p-2">
                   
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-4" id="tooltip-container">
                                <h5>Nome completo</h5>
                                <a href="javascript:void(0);" data-bs-container="#tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top" title="Mat Helme" class="d-inline-block">
                                    <img src="{{asset('assets/images/users/' .$colaborador->avatar)}}" class="rounded-circle avatar-xs" alt="friend">
                                </a> {{ $colaborador->name }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Função</h5>
                                <p>{{ $colaborador->funcao }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <h5>Departamento</h5>
                                <p>Não definido</p>
                            </div>
                        </div>
                        

                       
                            
                     
                       
                    </div>
                    <!-- end row-->
                    <hr>
                   
                    <div class="tab-content">
                        <div class="tab-pane show active" id="home-b1">
                            @php
                                $eDirector    = $direccaos->contains('director', $colaborador->id);
                                $eCoordenador = !$eDirector && $departamentos->contains('coordenador', $colaborador->id);
                                $eChefe       = !$eDirector && $departamentos->contains('chefe', $colaborador->id);
                                $idsDirectores = $direccaos->pluck('director');
                            @endphp

                            <form method="POST" action="{{ route('desactivar.chefia') }}">
                                @csrf
                                <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">

                                @if ($eDirector)
                                    <div class="alert alert-warning">
                                        Este colaborador é <b>director</b>. É obrigatório indicar o substituto.
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        Este colaborador é {{ $eChefe ? 'chefe' : 'coordenador' }}. Pode indicar um substituto;
                                        se não indicar, a área ficará sem {{ $eChefe ? 'chefe' : 'coordenador' }}.
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label class="form-label">
                                        Substituto @if(!$eDirector)<small class="text-muted">(opcional)</small>@endif
                                    </label>
                                    <select class="form-select" name="sucessor" {{ $eDirector ? 'required' : '' }}>
                                        <option value="">{{ $eDirector ? 'Selecione o substituto' : 'Sem substituto (deixar a área vaga)' }}</option>
                                        @foreach ($colaboradores->where('estado', 'activo')
                                                    ->where('id', '!=', $colaborador->id)
                                                    ->whereNotIn('id', $idsDirectores) as $colaboradorActivo)
                                            <option value="{{ $colaboradorActivo->id }}">{{ $colaboradorActivo->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="mdi mdi-account-off"></i> Desativar
                                    </button>
                                </div>
                            </form>                      
                        </div>
                    </div>

                </div> <!-- .p-2 -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->