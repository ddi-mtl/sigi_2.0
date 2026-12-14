<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Trimestral de Avaliação Desempenho</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            color: #355fdc;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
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

        .bom {
            background-color: #35dc5f;
        }

        .satisfatorio {
            background-color: #dc9935;
        }

        .negativo {
            background-color: rgb(255, 38, 0);
        }

        .info-table {
            margin-top: 20px;
        }

        .info-table th {
            background-color: #f2f2f2;
        }

        .result-table {
            margin-top: 20px;
        }

        .result-table th {
            background-color: #f2f2f2;
        }

        .employee-table {
            margin-top: 20px;
        }

        .employee-table th {
            background-color: #f2f2f2;
        }

    </style>
</head>
<body>

<div class="header">
    <span class="logo-sm">
        <img src="{{ asset('assets/images/m.png') }}" alt="" width="250" height="85">Objectivos Gerais Avaliação de Desempenho
    </span>
</div>

<hr>

<div class="result-table">
    <table class="result-table">
        <thead>
            <tr>
                <th>Direcção</th>
                <th>Departamento</th>
                <th>Colaboradores</th>
            </tr>
        </thead>
        <tbody>
            @foreach($direccaos as $direccao)
            <tr>
                <td>{{ $direccao->direccao }}</td>
                <td>{{ $departamentos->where('direccao', $direccao->id)->count() }}</td>
                <td>{{ $meus->where('direccao', $direccao->id)->count() }}</td>
            </tr>
            <tr>
                <td colspan="3">
                    <table class="result-table">
                        <thead>
                            <tr>
                                <th>Departamento</th>
                                <th>Colaboradores</th>
                                <th>...</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($departamentos as $departamento)
                            @if($departamento->direccao == $direccao->id)
                            <tr>
                                <td>{{ $departamento->departamento }}</td>
                                <td>{{ $meus->where('departamento', $departamento->id)->count() }}</td>
                                <td>....</td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <table class="result-table">
                                        <thead>
                                            <tr>
                                                <th>Colaborador</th>
                                                <th>Função/Cargo</th>
                                                <th>Objectivos</th>
                                                <th>Tarefas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($meus as $meu)
                                            @if($meu->departamento == $departamento->id)
                                            <tr>
                                                <td>{{ $meu->colaborador }}</td>
                                                <td>{{ $meu->funcao }}</td>
                                                <td>2ew</td>
                                                <td>098</td>
                                            </tr>
                                            @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>



</body>
</html>
