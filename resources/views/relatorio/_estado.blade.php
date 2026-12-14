@php $cls = ['Na meta' => 'ok', 'Desvio' => 'bad', 'Sem meta' => 'info', 'Sem dados' => 'neutral'][$estado] ?? 'neutral'; @endphp
<span class="r-pill {{ $cls }}">{{ $estado }}</span>
