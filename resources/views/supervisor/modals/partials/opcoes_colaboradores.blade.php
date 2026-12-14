{{-- Opções de <select> com colaboradores. Recebe $lista; mostra o departamento atual ou "director de ..." --}}
@foreach ($lista as $c)
    @php
        $depId   = optional($meus->firstWhere('colaborador', $c->id))->departamento;
        $depNome = $depId ? optional($departamentos->firstWhere('id', $depId))->departamento : null;
        $dirDe   = $direccaos->firstWhere('director', $c->id);
    @endphp
    <option value="{{ $c->id }}" data-direccao="{{ optional($dirDe)->id }}">{{ $c->name }}@if ($dirDe) — director de {{ $dirDe->sigla }}@elseif ($depNome) — {{ $depNome }}@endif</option>
@endforeach
