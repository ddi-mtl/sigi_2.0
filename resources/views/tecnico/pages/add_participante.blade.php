
@extends('tecnico.layouts.tecnico')

<h4>Gerir Participantes - {{ $reuniao->titulo }}</h4>

<form action="{{ route('participante.update') }}" method="POST">
    @csrf
    <input type="hidden" name="reuniao_id" value="{{ $reuniao->id }}">

    @foreach($colaboradores as $c)
        <div class="form-check">
            <input class="form-check-input" type="checkbox" 
                   name="colaboradores[]" 
                   value="{{ $c->id }}"
                   {{ in_array($c->id, $idsSelecionados) ? 'checked' : '' }}>
            <label class="form-check-label">{{ $c->nome }}</label>
        </div>
    @endforeach

    <button type="submit" class="btn btn-primary mt-3">Salvar</button>
    <a href="{{ route('meeting', ['month' => date('m', strtotime($reuniao->data_inicio))]) }}" class="btn btn-secondary mt-3">Cancelar</a>
</form>

