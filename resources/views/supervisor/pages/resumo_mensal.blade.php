<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo Trimestral de Avaliação Desempenho</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            color: #355fdc;
            margin-bottom: 20px;
            border-bottom: 2px solid #355fdc;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }

        @page {
            margin: 50px 0; /* Adjust the top margin as needed */
        }

        .header {
            position: fixed;
            top: -50px;
            left: 0;
            right: 0;
            height: 50px;
            text-align: left;
        }

        .highlight {
            background-color: #d4edda;
        }

        .bom {
            background-color: #35dc5f;
        }

        .satisfatorio {
            background-color: #dc9935;
        }

        .negativo {
            background-color: #ff2600;
        }

        .info-table, .result-table, .employee-table {
            margin-top: 20px;
        }

        .info-table th, .result-table th, .employee-table th {
            background-color: #f2f2f2;
        }

        .objective {
            color: blue;
            font-weight: bold;
        }

    </style>
</head>
<body>

<div class="header">
    <span class="logo-sm">
        <img src="{{ asset('assets/images/m.png') }}" alt="Logo" width="250" height="85"> Resumo de Objectivos Avaliação de Desempenho
    </span>
</div>

<div class="info-table">
    <h2>Informação Pessoal</h2>
    <table>
        <thead>
            <tr>
                <th>Nome Completo</th>
                <th>Função/Cargo</th>
                <th>Departamento</th>
                <th>Direcção</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $colaborador->name }}</td>
                <td>{{ $colaborador->funcao }} / {{ $meu->funcao }}</td>
                @if($meu->departamento == 0)
                <td>...</td>
                @else
                <td>{{ $departamento->departamento }}</td>
                @endif
                <td>{{ $direccao->direccao }}</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="employee-table">
    <h2>Resumo dos Objectivos do {{ $position }}º Trimestre de {{ $trimestres->ano }}</h2>
    @foreach($objectivos as $objectivo)
    <p><strong>Objectivo: </strong><span class="objective">{{ $objectivo->objectivo }}</span></p>
    <table>
        <thead>
            <tr>
                <th>Tarefa</th>
                <th>Evidencias</th>
                <th>Execução</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tarefas as $tarefa)
            @if($tarefa->objectivo == $objectivo->id)
            <tr>
                <td>{{ $tarefa->tarefa }}</td>
                <td>{{ $evidencias->where('tarefa',$tarefa->id)->count() }}</td>
                <td>{{ $tarefa->execucao }}%</td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
    @endforeach
</div>

</body>
</html>
