@extends('tecnico.layouts.tecnico')
@section('content')
<!-- Start Content-->
<div class="container-fluid">

    @php
        // true apenas se o técnico já submeteu a SUA auto-avaliação neste trimestre
        $submetida = $provas->count() > 0;
    @endphp

    <div class="row">
        <div class="col-12">
            <!-- start page title -->
            <div class="page-title-box">
                <div class="page-title-right">
                    <div class="app-search">
                        @if ($submetida)
                            <button class="input-group-text btn-success" type="button" disabled>
                                <i class='dripicons-thumbs-up'> Avaliação Submetida</i>
                            </button>
                            <small class="text-secondary">Aguarde o resultado final...</small>
                        @else
                            <form method="POST" class="needs-validation" name="event-form" id="form-enviar-prova" novalidate=""
                                  action="{{ route('enviar_prova') }}"
                                  onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                                @csrf
                                <input type="hidden" name="colaborador" value="{{ Auth::user()->id }}">
                                <div class="input-group">
                                    <button class="input-group-text btn-primary" type="submit">
                                        <i class='dripicons-rocket'> Submeter Avaliação</i>
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
                <h4 class="page-title">Minhas Tarefas</h4>
            </div>
            <!-- end page title -->

            <div class="row">

                @foreach($objectos as $objecto)
                    @php
                        $objectivoNome = optional($objectivos->firstWhere('id', $objecto->objectivo))->objectivo;
                        $tarefasObjecto = $tarefas->where('objectivo', $objecto->objectivo)
                                                  ->where('colaborador', Auth::user()->id);
                    @endphp

                    <div class="col-12">
                        <!-- tasks panel -->
                        <div class="mt-2">
                            <h5 class="m-0 pb-2">
                                <a class="text-dark" data-bs-toggle="collapse" href="#task{{ $objecto->id }}" role="button" aria-expanded="false" aria-controls="task{{ $objecto->id }}">
                                    <i class='uil uil-angle-down font-18'></i>
                                    {{ $objectivoNome }}
                                    <span class="text-muted">({{ $tarefasObjecto->count() }})</span>
                                </a>

                                @if($submetida)
                                    <div class="progress" style="width: 300px">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                             aria-valuenow="{{ $objecto->nota }}" aria-valuemin="0" aria-valuemax="100"
                                             style="width: {{ $objecto->nota }}%">{{ $objecto->nota }} %</div>
                                    </div>
                                @else
                                    <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#add_tarefa{{ $objecto->objectivo }}">Nova tarefa</a>
                                    @include('tecnico.modals.add_tarefa')
                                @endif
                            </h5>

                            <div class="collapse show" id="task{{ $objecto->id }}">
                                <div class="card mb-0">
                                    <div class="card-body">
                                        <table class="table table-centered mb-0">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Tarefa</th>
                                                    <th>Evidencias</th>
                                                    <th>status</th>
                                                    <th>...</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($tarefasObjecto as $tarefa)
                                                    @php
                                                        $numEvidencias = $evidencias->where('tarefa', $tarefa->id)->count();
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            @if ($submetida)
                                                                <span class="text-secondary" style="font-size:1.2em">{{ $tarefa->tarefa }}</span>
                                                            @else
                                                                <a class="text-primary" style="font-size:1.2em" href="#" data-bs-toggle="modal" data-bs-target="#update_task{{ $tarefa->id }}">{{ $tarefa->tarefa }}</a>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            @if ($numEvidencias > 0)
                                                                <span style="cursor:pointer" class="text-primary" data-bs-toggle="modal" data-bs-target="#update_avatar{{ $tarefa->id }}">{{ $numEvidencias }}</span>
                                                            @else
                                                                <span class="text-warning">Sem Evidencias</span>
                                                            @endif
                                                        </td>

                                                        <td><span class="badge badge-success-lighten p-1">{{ $tarefa->execucao }} %</span></td>

                                                        <td>
                                                            @if (!$submetida)
                                                                <form method="POST" class="needs-validation" name="event-form" novalidate="" action="{{ route('delete_tarefa') }}">
                                                                    @csrf
                                                                    <input type="hidden" name="tarefa" value="{{ $tarefa->id }}">
                                                                    <button type="submit" class="btn btn-link"><i class="dripicons-trash text-danger"></i></button>
                                                                </form>
                                                            @endif

                                                            {{-- Modais da tarefa (fora do fluxo da tabela visualmente) --}}
                                                            @include('tecnico.modals.update_avatar')
                                                            @include('tecnico.modals.update_task')
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-muted text-center">Sem tarefas registadas para este objectivo.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div> <!-- end card-body-->
                                </div> <!-- end card -->
                            </div> <!-- end .collapse-->
                        </div> <!-- end .mt-2-->
                    </div>

                @endforeach
            </div>

        </div> <!-- end col -->
    </div>
    <!-- end row-->

</div> <!-- container -->
@endsection