@extends('tecnico.layouts.tecnico')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Folha de Salário</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Dropdowns de Ano e Mês -->
    <div class="row align-items-center mb-4">
        <div class="col-lg-6">
            <h4 class="page-title text-primary">
                <i class="uil uil-file-alt"></i> Recibos de Salário
            </h4>
        </div>
        <div class="col-lg-6 text-lg-end">
            <div class="btn-group">
                <!-- Dropdown do Ano -->
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownMenuYear" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="uil uil-calendar-alt"></i> {{ $anoActual->ano }}
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuYear">
                    @foreach($todos as $ano)
                        <li>
                            <a class="dropdown-item" href="{{ route('processar.recibos', ['month' => $actual->mes, 'year' => $ano->id]) }}">
                                {{ $ano->ano }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <!-- Dropdown do Mês -->
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuMonth" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="uil uil-calendar"></i> {{ $actual->mes }}
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuMonth">
                    @foreach($meses as $mes)
                        <li>
                            <a class="dropdown-item {{ $mes->status == 'current' ? 'active' : '' }}" 
                               href="{{ route('processar.recibos', ['month' => $mes->mes, 'year' => $anoActual->id]) }}">
                                {{ $mes->mes }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Tabela de Colaboradores -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="uil uil-users-alt"></i> Lista de Colaboradores
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Colaborador</th>
                                    <th>Email</th>
                                    <th>Função</th>
                                    <th>Estado</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
    @foreach($colaboradores as $colaborador)
    @include('modals.add_recibo')
        @php
            $recibo = $recibos->firstWhere('colaborador', $colaborador->id);
           
          
        @endphp
        <tr>
            <td>{{ $colaborador->name }}</td>
            <td>{{ $colaborador->email }}</td>
            <td>{{ $colaborador->funcao }}</td>
            <td>
                @if($recibo)
                    <span class="badge bg-primary">Recibo enviado</span>
                @else
                    <span class="badge bg-warning">Sem recibo</span>
                @endif
            </td>
            <td class="text-center">
                @if($recibo)
                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewRecibo{{ $recibo->id }}">
                        <i class="mdi mdi-eye"></i>
                    </button>
                @endif
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#add_recibo{{ $colaborador->id }}">
                    <i class="mdi mdi-square-edit-outline"></i>
                </button>
            </td>
        </tr>
        @if($recibo)
            <!-- Modal for Viewing Recibo -->
            <div class="modal fade" id="viewRecibo{{ $recibo->id }}" tabindex="-1" role="dialog" aria-labelledby="viewReciboLabel{{ $recibo->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewReciboLabel{{ $recibo->id }}">Visualizar Recibo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <iframe src="{{ asset('assets/images/users/' . $recibo->recibo) }}" frameborder="0" width="100%" height="500px"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
