@extends('relatorio.layout')
@section('titulo', 'Alterações')

@php
    use App\Support\RelatorioFolhas as Folhas;
    $nomes = ['criar' => 'Criou', 'editar' => 'Editou', 'apagar' => 'Apagou', 'importar' => 'Importou do Excel'];
@endphp

@section('conteudo')
<div class="mb-3">
    <a href="{{ route('relatorio.folhas.ver', $folha['slug']) }}" class="r-help"><i class="uil-arrow-left"></i> {{ $folha['curto'] }}</a>
    <h1 class="r-title mt-1">Alterações da linha #{{ $linha->id }}</h1>
    <p class="r-sub">{{ $folha['titulo'] }} @if($linha->trashed()) · <span class="r-pill bad">Apagada</span>@endif</p>
</div>

<div class="r-card">
    <div class="table-responsive">
        <table class="r-table">
            <thead><tr><th>Quando</th><th>Quem</th><th>Acção</th><th>O que mudou</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ optional($log->user)->name ?? 'Sistema' }}</td>
                    <td><span class="r-pill info">{{ $nomes[$log->accao] ?? $log->accao }}</span></td>
                    <td class="small">
                        @foreach($folha['colunas'] as $col)
                            @php
                                $a = Folhas::mostrar($col, $log->antes[$col['chave']] ?? null);
                                $d = Folhas::mostrar($col, $log->depois[$col['chave']] ?? null);
                            @endphp
                            @if($a !== $d)
                                <div><strong>{{ $col['rotulo'] }}:</strong>
                                    @if($log->antes)<span class="text-muted text-decoration-line-through">{{ $a !== '' ? $a : 'vazio' }}</span> →@endif
                                    {{ $d !== '' ? $d : 'vazio' }}</div>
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
