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
        <img src="{{ asset('assets/images/m.png') }}" alt="" width="250" height="85"> Relatório de Avaliação de Desempenho
    </span>
</div>

<div class="info-table">
    <h2>Informação Geral das Direcções</h2>
    @php 
        $totals = 0;
        $positives = 0;
        $negatives = 0;
        $results = 0;
        $medias = 0;
        $todos = 0;
    @endphp 

    @foreach($direccaos as $direccao)
        @php 
            $result = 0;
            $positive = 0;
            $negative = 0;
            $total = 0;
            $media = 0;
        @endphp 
        @if($direccao->sigla != 'CTO')
            <p>Direcção: <strong>{{$direccao->direccao}} ({{$direccao->sigla}})</strong></p>
            <table class="info-table">
                <thead>
                    <tr>
                        <th>Total</th>
                        <th>Avaliados(%)</th>
                        <th>Apr. Positivo(%)</th>
                        <th>Apr. Negativo(%)</th>
                        <th>Média Trimestral</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            {{$meus->where('direccao', $direccao->id)->count()}}
                            @php 
                            $todos=$todos+$meus->where('direccao', $direccao->id)->count();
                            @endphp
                        </td>
                        <td>
                            @php
                                $result = $resultados->whereIn('colaborador', $meus->where('direccao', $direccao->id)->pluck('colaborador'))->count();
                                $total = $total + $resultados->whereIn('colaborador', $meus->where('direccao', $direccao->id)->pluck('colaborador'))->sum('media');
                                $results = $results + $result;
                                echo $result;
                            @endphp
                            ( {{ round(($result * 100)/$meus->where('direccao', $direccao->id)->count(),1)  }}%)
                          
                        </td>
                        <td>
                            @php
                                $positive = $resultados->whereIn('colaborador', $meus->where('direccao', $direccao->id)->pluck('colaborador'))->where('media', '>=', 50)->count();
                                $positives = $positives + $positive; 
                                echo $positive;
                            @endphp
                            ( {{ round(($positive * 100)/$meus->where('direccao', $direccao->id)->count(),1)  }}%)
                        </td>
                        <td>
                            @php
                                $negative = $resultados->whereIn('colaborador', $meus->where('direccao', $direccao->id)->pluck('colaborador'))->where('media', '<', 50)->count();
                                $negatives = $negatives + $negative;
                                echo $negative;
                            @endphp
                             ( {{ round(($negative * 100)/$meus->where('direccao', $direccao->id)->count(),1)  }}%)
                        </td>
                        <td>
                            @php
                                if($result > 0) {
                                    $media = round($total / $result, 1);
                                    $medias = $medias + $media;
                                }
                                echo $media.'%';
                            @endphp
                           
                        </td>
                    </tr>
                </tbody>
            </table>
            
        @endif
    @endforeach
</div>

<hr>

<div class="result-table">
    <h2>Informação Geral Trimestral</h2>
    <table class="result-table">
        <thead>
            <tr>
                <th>Total</th>
                <th>Avaliados</th>
                <th>Apr. Positivo</th>
                <th>Apr. Negativo</th>
                <th>Média Trimestral</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $todos }}</td>
                <td>{{ $results }}
                    ( {{ round(($results * 100)/$todos,1)  }}%)
                </td>
                <td>{{ $positives }}
                    ( {{ round(($positives * 100)/$todos,1)  }}%)
                </td>
                <td>{{ $negatives }}
                    ( {{ round(($negatives * 100)/$todos,1)  }}%)
                </td>
                <td>{{ round($medias/$direccaos->where('sigla','!=','CTO')->count(),1) }}%</td>
            </tr>
        </tbody>
    </table>
</div>
Nota: o total de colaboradores de {{ $todos }} ,é devido que os prestadores também foram contabilizados no processo de avaliação
<hr>

<div class="employee-table">
    <h2>Resultado de Avaliações dos Colaboradores</h2>
    @foreach($direccaos as $direccao)
        @if($direccao->sigla != 'CTO')
            <p>Direcção: <strong>{{$direccao->direccao}} ({{$direccao->sigla}})</strong></p>
            <table class="employee-table">
                <thead>
                    <tr>
                        <th>Colaborador</th>
                        <th>Departamento</th>
                        <th>Objectivo</th>
                        <th>Asp Comportamental</th>
                        <th>Media</th>
                        <th>Obs</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meus as $meu)
                        @if($meu->direccao == $direccao->id)
                            @php
                                $colaborador = $colaboradoress->where('id', $meu->colaborador)->first();
                                $departamento = $departamentos->where('id', $meu->departamento)->first();
                                $resultado = $resultados->where('colaborador', $meu->colaborador)->first();
                            @endphp
                            @if($colaborador && $departamento && $resultado)
                                <tr>
                                    <td>
                                        @php
                                            $nameParts = explode(" ", $colaborador->name);
                                            // Display only the first and last part of the name
                                            echo $nameParts[0] . " " . end($nameParts);
                                        @endphp
                                    </td>
                                    
                                    <td>{{$departamento->sigla}}</td>
                                    <td>{{$resultado->objectivos}}%</td>
                                    <td>{{$resultado->comportamento}}%</td>
                                    <td>{{$resultado->media}}%</td>
                                    <td class="{{ $resultado->media < 50 ? 'negativo' : ($resultado->media < 90 ? 'satisfatorio' : 'bom') }}">
                                        @if($resultado->media < 50)
                                        <span style="color:white">Insatisfatório</span>
                                            
                                        @elseif($resultado->media < 90)
                                            
                                            <span style="color:white">Satisfatório</span>
                                        @else
                                           
                                            <span style="color:white"> Bom</span>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach
</div>

</body>
</html>
