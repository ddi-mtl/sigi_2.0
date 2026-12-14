@extends('tecnico.layouts.tecnico')


@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
</div>
@endif


@section('content')
<div class="container">
    <h3>Editar Reunião</h3>

    <form action="{{ route('meeting.update') }}" method="POST">
        @csrf
        <input type="hidden" name="reuniao" value="{{ $reuniao->id }}">

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" value="{{ $reuniao->titulo }}" required>
        </div>

        <div class="mb-3">
            <label for="objectivo" class="form-label">Objetivo</label>
            <textarea class="form-control" id="objectivo" name="objectivo">{{ $reuniao->objectivo }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="inicio" class="form-label">Data Início</label>
                <input type="datetime-local" class="form-control" id="inicio" name="inicio"
                    value="{{ $reuniao->data_inicio }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="fim" class="form-label">Data Fim</label>
                <input type="datetime-local" class="form-control" id="fim" name="fim"
                    value="{{ $reuniao->data_fim }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="anfitreao" class="form-label">Organizador</label>
            <select class="form-control" name="anfitreao" id="anfitreao">
                @foreach($colaboradores as $colaborador)
                <option value="{{ $colaborador->id }}" {{ $colaborador->id == $reuniao->anfitreao ? 'selected' : '' }}>
                    {{ $colaborador->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="local" class="form-label">Sala</label>
            <select class="form-control" name="local" id="local">
                @foreach($salas as $sala)
                <option value="{{ $sala->descricao }}" {{ $sala->descricao == $reuniao->local ? 'selected' : '' }}>
                    {{ $sala->descricao }}
                </option>
                @endforeach
            </select>
        </div>

        <h5>Opções</h5>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="lista" id="lista" {{ $reuniao->lista == 'yes' ? 'checked' : '' }}>
            <label class="form-check-label" for="lista">Lista de Presença</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="convidado" id="convidado" {{ $reuniao->convidado == 'yes' ? 'checked' : '' }}>
            <label class="form-check-label" for="convidado">Convidados</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="relatorio" id="relatorio" {{ $reuniao->relatorio == 'yes' ? 'checked' : '' }}>
            <label class="form-check-label" for="relatorio">Relatório</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="acta" id="acta" {{ $reuniao->acta == 'yes' ? 'checked' : '' }}>
            <label class="form-check-label" for="acta">Acta</label>
        </div>

        <div class="d-flex justify-content">

        </div>

        <div class="d-flex justify-content-between mt-4">
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a href="{{ route('meeting', ['month' => date('m', strtotime($reuniao->data_inicio))]) }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>



    </form>
</div>
@endsection