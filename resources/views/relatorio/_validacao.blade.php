@php
    $cls = ['rascunho' => 'neutral', 'submetido' => 'warn', 'validado' => 'ok', 'devolvido' => 'bad',
            'Rascunho' => 'neutral', 'Por validar' => 'warn', 'Validado' => 'ok', 'Devolvido' => 'bad', 'Sem dados' => 'neutral'][$estado] ?? 'neutral';
    $txt = \App\Models\RelatorioRegisto::ESTADOS[$estado] ?? $estado;
@endphp
<span class="r-pill {{ $cls }}">{{ $txt }}</span>
