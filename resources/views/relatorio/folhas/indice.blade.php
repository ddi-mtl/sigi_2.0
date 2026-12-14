@extends('relatorio.layout')
@section('titulo', 'Folhas por área')

@section('conteudo')
<div class="mb-3">
    <h1 class="r-title">Folhas por área</h1>
    <p class="r-sub">Os mapas operacionais do ficheiro SIMCG. Cada área regista aqui os seus dados de detalhe; as colunas calculadas são feitas pelo sistema.</p>
</div>

<div class="row g-3">
    @foreach($folhas as $f)
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('relatorio.folhas.ver', $f['slug']) }}" class="r-card d-block h-100 text-reset text-decoration-none">
                <div class="r-card-b">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="r-code">{{ str_pad($f['ordem'], 2, '0', STR_PAD_LEFT) }} · área {{ $f['area'] }}</div>
                            <div class="fw-bold fs-5 mt-1">{{ $f['curto'] }}</div>
                            <div class="r-help">{{ $f['titulo'] }}</div>
                        </div>
                        <span class="r-pill {{ $f['total'] ? 'info' : 'neutral' }}">{{ $f['total'] }} {{ $f['total'] === 1 ? 'linha' : 'linhas' }}</span>
                    </div>
                    <div class="r-help mt-3">
                        @if($f['ultima']) Última alteração {{ $f['ultima']->format('d/m/Y H:i') }} @else Ainda sem dados @endif
                        @unless($f['pode_editar']) · só consulta @endunless
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
@endsection
