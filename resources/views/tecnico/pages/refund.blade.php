@php
use Carbon\Carbon; 
@endphp
@extends('tecnico.layouts.tecnico')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Reembolso</li>
                    </ol>
                </div>
                <h4 class="page-title">Reembolso</h4>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted font-14">
                        Nota.: Os Pedidos mais recentes encontram-se sempre acima
                    </p>

                    <ul class="nav nav-tabs nav-bordered mb-3">
                        @foreach($meses as $mes)
                            <li class="nav-item">
                                @if($mes->status == 'current')
                                    <a href="#table-head-{{$mes->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                @else
                                    <a href="#table-head-{{$mes->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                @endif
                                {{$mes->mes}}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        @include('modals.refund')
                        <a href="" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#refund">Nova Despesa</a>
                        <br><br>
                        @foreach($meses as $mes)
                            @if($mes->status == 'current')
                                <div class="tab-pane show active" id="table-head-{{$mes->id}}">
                            @else
                                <div class="tab-pane" id="table-head-{{$mes->id}}">
                            @endif

                            <div class="table-responsive-sm">
                                <table class="table table-centered mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Nº</th>
                                            <th>Data de Partida</th>
                                            <th>Data de Regresso</th>
                                            <th>Etinerários</th>
                                            <th>Passageiros</th>
                                            <th>Motorista</th>
                                            <th>Veiculo</th>
                                            <th>Status</th>
                                            <th></th>
                                          
                                        </tr>
                                    </thead>

                                    <tbody>
                                   <tr>
                                    <td>asdasd</td>
                                    <td>csdcssdcsdc</td>
                                    <td>csdcsdcsdcsdcsd</td>
                                    <td>csdcsdcsdcs</td>
                                   </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endforeach
                       
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection


