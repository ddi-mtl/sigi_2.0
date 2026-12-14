@extends('tecnico.layouts.tecnico')

@section('content')


@php
use Carbon\Carbon;
date_default_timezone_set('Africa/Luanda');

$now = Carbon::now('Africa/Luanda');

// 🔹 Todas as reuniões dessa sala (via eventos)
$eventosSala = $eventosSala ?? collect(); // garante que existe
$reunioesSala = collect();

foreach ($eventosSala as $evento) {
    $reuniao = $reunioes->where('id', $evento->reuniao)->first();
    if ($reuniao) {
        $reunioesSala->push($reuniao);
    }
}

// 🔹 Reunião atual (a decorrer agora)
$reuniaoAtual = $reunioesSala->first(function ($r) use ($now) {
    $inicio = Carbon::parse($r->data_inicio);
    $fim = Carbon::parse($r->data_fim);
    return $now->betweenIncluded($inicio, $fim);
});

// 🔹 Próxima reunião
$proximaReuniao = $reunioesSala
    ->filter(fn($r) => Carbon::parse($r->data_inicio)->greaterThan($now))
    ->sortBy('data_inicio')
    ->first();
@endphp


<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title fw-bold text-primary">
            <i class="mdi mdi-door-open"></i> Detalhes da Sala
        </h4>
    </div>

    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="row g-0">
            <!-- QR Code -->
            <div class="col-md-4 text-center bg-dark text-white d-flex flex-column justify-content-center">
                <div id="qrcode" class="mx-auto my-3"></div>
                <p>Digitalize para reservar esta sala</p>
            </div>

            <!-- Info Sala -->
            <div class="col-md-8 p-4">
                <h3 class="mb-2 fw-bold text-dark">{{ $sala->descricao }}</h3>
                <p class="mb-1"><i class="mdi mdi-seat text-primary"></i> <strong>Capacidade:</strong> {{ $sala->capacidade }}</p>
                <p><i class="mdi mdi-map-marker text-danger"></i> <strong>Local:</strong> {{ $sala->localizacao }}</p>

                <!-- Status -->
                <div class="my-4">
                    <div class="status-bar position-relative rounded-pill overflow-hidden mx-auto"
                        style="height:35px; width:500px; background:#ecf3f1;">
                        <div id="statusIndicator"
                            class="status-indicator rounded-pill {{ $reuniaoAtual ? 'bg-danger' : 'bg-success' }}"
                            style="width:100%; height:100%;">
                        </div>
                        <span id="statusText"
                            class="position-absolute top-50 start-50 translate-middle fw-bold text-white"
                            style="font-size:1.2rem;">
                            {{ $reuniaoAtual ? 'Ocupada' : 'Livre' }}
                        </span>
                    </div>
                </div>

                <!-- Reservas -->
                <div class="row g-3">
                    <!-- Reserva atual -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 shadow-sm h-100" style="background:#e3f2fd;">
                            <h6 class="fw-bold text-dark"><i class="mdi mdi-calendar-check"></i> Reserva Atual</h6>
                            <hr>
                            @if($reuniaoAtual)
                                <p class="mb-0">
                                    <strong>{{ $reuniaoAtual->evento }}</strong><br>
                                    {{ Carbon::parse($reuniaoAtual->data_inicio)->format('H:i') }} -
                                    {{ Carbon::parse($reuniaoAtual->data_fim)->format('H:i') }}
                                </p>
                            @else
                                <p class="text-muted"><em>Nenhuma reserva no momento</em></p>
                            @endif
                        </div>
                    </div>

                    <!-- Próxima reserva (última reunião agendada) -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 shadow-sm h-100" style="background:#fff3e0;">
                            <h6 class="fw-bold text-dark"><i class="mdi mdi-calendar-clock"></i> Próxima Reserva</h6>
                            <hr>
                            @if($proximaReuniao)
                                <p class="mb-0">
                                    <strong>{{ $proximaReuniao->evento }}</strong><br>
                                    {{ Carbon::parse($proximaReuniao->data_inicio)->format('d/m/Y H:i') }} -
                                    {{ Carbon::parse($proximaReuniao->data_fim)->format('H:i') }}
                                </p>
                            @else
                                <p class="text-muted"><em>Sem reservas futuras</em></p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Botão voltar -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('salas.dashboard') }}" class="btn btn-outline-primary">
                        <i class="mdi mdi-arrow-left"></i> Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- QRCode Script -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.1/build/qrcode.min.js"></script>
<script>
    const qrElement = document.getElementById('qrcode');
    QRCode.toCanvas(qrElement, '{{ url("/reservar/sala/".$sala->id) }}', {
        width: 160,
        margin: 1,
        color: {
            dark: '#000000',
            light: '#FFFFFF'
        }
    });

    // Atualização automática do status a cada 30 segundos
    setInterval(() => {
        const agora = new Date();
        const inicio = new Date("{{ $reuniaoAtual ? \Carbon\Carbon::parse($reuniaoAtual->data_inicio)->toIso8601String() : '' }}");
        const fim = new Date("{{ $reuniaoAtual ? \Carbon\Carbon::parse($reuniaoAtual->data_fim)->toIso8601String() : '' }}");

        const indicator = document.getElementById('statusIndicator');
        const text = document.getElementById('statusText');

        if (!isNaN(inicio) && !isNaN(fim) && agora >= inicio && agora <= fim) {
            indicator.classList.remove('bg-success');
            indicator.classList.add('bg-danger');
            text.textContent = 'Ocupada';
        } else {
            indicator.classList.remove('bg-danger');
            indicator.classList.add('bg-success');
            text.textContent = 'Livre';
        }
    }, 30000);
</script>

@endsection
