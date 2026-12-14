@extends('relatorio.layout')
@section('titulo', 'Alterações')

@section('conteudo')
@php
    $ind = $registo->indicador;
    $nomes = ['criar' => 'Criou', 'editar' => 'Editou', 'submeter' => 'Submeteu', 'validar' => 'Validou', 'devolver' => 'Devolveu'];
    $campos = ['meta' => 'Meta', 'realizado' => 'Realizado', 'fonte' => 'Fonte', 'nota' => 'Nota', 'evidencia' => 'Evidência', 'estado' => 'Validação', 'comentario_validacao' => 'Comentário GGA'];
@endphp
<div class="mb-3">
    <a href="{{ url()->previous() }}" class="r-help"><i class="uil-arrow-left"></i> Voltar</a>
    <h1 class="r-title mt-1">Alterações · {{ $ind->codigo }} {{ $ind->indicador }}</h1>
    <p class="r-sub">{{ optional($ind->area)->codigo }} · {{ $registo->data->format('d/m/Y') }} · estado actual: @include('relatorio._validacao', ['estado' => $registo->estado])</p>
</div>

<div class="r-card">
    <div class="table-responsive">
        <table class="r-table">
            <thead><tr><th>Quando</th><th>Quem</th><th>Acção</th><th>O que mudou</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ optional($log->user)->name ?? '—' }}</td>
                    <td><span class="r-pill info">{{ $nomes[$log->accao] ?? $log->accao }}</span></td>
                    <td class="small">
                        @foreach($campos as $k => $rotulo)
                            @php $a = $log->antes[$k] ?? null; $d = $log->depois[$k] ?? null; @endphp
                            @if($a != $d)
                                @php
                                    if ($k === 'estado') { $a = $a ? (\App\Models\RelatorioRegisto::ESTADOS[$a] ?? $a) : null; $d = $d ? (\App\Models\RelatorioRegisto::ESTADOS[$d] ?? $d) : null; }
                                @endphp
                                <div><strong>{{ $rotulo }}:</strong>
                                    @if($log->antes)<span class="text-muted text-decoration-line-through">{{ $a ?? 'vazio' }}</span> →@endif
                                    {{ $d ?? 'vazio' }}</div>
                            @endif
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="r-help p-4 text-center">Sem alterações registadas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
