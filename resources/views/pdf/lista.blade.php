<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Presença</title>
</head>

<body style=" width: 700px;
height: 930px;
margin: auto;
font-size: 10px;">
    <div>
        <table style="width: 90%; border-collapse: collapse; margin: 0 auto; margin-top: 30px;">
            <tr>
                <td rowspan="1" style="text-align: center; border: 1px solid black; padding: 8px; width: 30%; ">
                    <img src="{{ asset('assets/images/m.png') }}" alt="" style="width: 80%;" alt="MULTITEL Logo" class="logo">

                </td>
                <td colspan="12" style="text-align: center; border: 1px solid black; padding: 8px;">
                    <h3>LISTA DE PRESENÇA</h3>
                </td>
            </tr>

            <tr>
                <th colspan="6" style="border: 1px solid #000;text-align: right; padding:4px; ">Processo de Qualidade, Riscos e Sustentabilidade</th>
                <th colspan="2" style="text-align: right; border: 1px solid black; padding: 8px;">Codigo:</th>
                <td colspan="3" style="text-align: right; border: 1px solid black; padding: 8px;">MOD.QRS.03.02</td>
                <th colspan="1" style="text-align: right; border: 1px solid black; padding: 8px;">Revisão:</th>
                <td colspan="1" style="text-align: right; border: 1px solid black; padding: 8px;">01</td>
            </tr>
        </table>
        <h4 style="text-indent: 10%; margin-top: 30px; margin-bottom: 0px;">DETALHES DO ENCONTRO</h4>
        <table style="width: 90%; border-collapse: collapse; margin: 20px auto; margin-top: 0; border: 1px solid #000;">
            <tr style="height: 120px;">
                <th style="border: 1px solid #000; padding: 10px; text-align: center; background-color: #9da1a43c; color: #000; width: 20%;">Objectivo do Encontro</th>
                <td style="border: 1px solid #000; padding: 10px; text-align: left;" colspan="6">{{ $reuniao->objectivo }}</td>
            </tr>
            <tr style="height: 15px;">
                <th style="border: 1px solid #000; padding: 10px; text-align: right; background-color: #9da1a43c; color: #000; width: 20%;">Local:</th>
                <td style="border: 1px solid #000; padding: 10px; text-align: left;" colspan="3">{{ $reuniao->local }}</td>
                <th style="border: 1px solid #000; padding: 10px; text-align: right; background-color: #9da1a43c; color: #000; width: 100px;">Data:</th>
                <td style="border: 1px solid #000; padding: 10px; text-align: left;" colspan="2">{{ \Carbon\Carbon::parse($reuniao->inicio)->format('d-m-Y') }} / {{ \Carbon\Carbon::parse($reuniao->fim)->format('d-m-Y') }}</td>
            </tr>
            <tr style="height: 15px;">
                <th style="border: 1px solid #000; padding: 10px; text-align: right; background-color: #9da1a43c; color: #000; width: 20%;">Período:</th>
                <td style="border: 1px solid #000; padding: 10px; text-align: left;" colspan="3">
                    @php
                    $inicio = \Carbon\Carbon::parse($reuniao->inicio);
                    $fim = \Carbon\Carbon::parse($reuniao->fim);

                    $periodo = $inicio->format('A') == 'AM' ? 'Manhã' : 'Tarde';

                    echo $periodo;
                    @endphp
                </td>
                <th style="border: 1px solid #000; padding: 10px; text-align: right; background-color: #9da1a43c; color: #000; width: 100px;">Hora:</th>
                <td style="border: 1px solid #000; padding: 10px; text-align: left;" colspan="2">{{ $inicio->format('H:i') }} / {{ $fim->format('H:i') }}</td>
            </tr>
            <tr style="height: 15px;">
                <th style="border: 1px solid #000; padding: 10px; text-align: right; background-color: #9da1a43c; color: #000; width: 20%;">Responsável:</th>
                <td style="border: 1px solid #000; padding: 10px; text-align: left;" colspan="3">

                    {{ $anfitreao->name }}
                </td>
                <th style="border: 1px solid #000; padding: 10px; text-align: right; background-color: #9da1a43c; color: #000; width: 100px;">Nº:</th>
                <td style="border: 1px solid #000; padding: 10px; text-align: left;" colspan="2"></td>
            </tr>
        </table>

        <div style="padding: 10px; margin-bottom: 20px; text-align: center; margin-top: 0;">
            <table style="width: 90%; border-collapse: collapse; margin: 0 auto;">
                <tr>
                    <th style="border: 1px solid #000; padding: 10px; text-align: left; background-color: #0076c0; color: #fff; width: 25%;">NOME</th>
                    <th style="border: 1px solid #000; padding: 10px; text-align: left; background-color: #0076c0; color: #fff; width: 25%;">FUNÇÃO</th>
                    <th style="border: 1px solid #000; padding: 10px; text-align: left; background-color: #0076c0; color: #fff; width: 25%;">DEPARTAMENTO</th>
                    <th style="border: 1px solid #000; padding: 10px; text-align: left; background-color: #0076c0; color: #fff; width: 25%;">ASSINATURA</th>
                </tr>
                <tr>



                </tr>
                <!-- Repeat rows as needed -->

                @foreach($colaboradores as $colaborador)
                <tr>

                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">{{$colaborador->name}}</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">{{$colaborador->funcao}}</td>


                    @foreach($meus as $meu)
                    @if($meu->colaborador == $colaborador->id)
                    @if($meu->funcao == 'tecnico' || $meu->funcao == 'coordenador')
                    @foreach($departamentos as $departamento)
                    @if($meu->departamento == $departamento->id)

                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">{{$departamento->sigla}}</td>
                    @endif
                    @endforeach
                    @else

                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">########</td>
                    @endif
                    @endif
                    @endforeach
                    @foreach($participantes as $participante)
                    @if($participante->participante == $colaborador->id)

                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">{{$participante->status}}</td>
                    @endif
                    @endforeach


                </tr>
                @endforeach
                @foreach($convidados as $convidado)
                <tr>

                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">{{$convidado->nome}}</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">{{$convidado->funcao}}</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">{{$convidado->area}}</td>
                    <td style="border: 1px solid #000; padding: 10px; text-align: left;">Presente</td>





                </tr>
                @endforeach

            </table>
        </div>
        <div style="text-align: center;">
            <p style="margin: 0; padding: 0; color: #0076c0;">MOD.QRS.03.02 - Lista de Presença</p>
            <p style="margin: 0; padding: 0; color: #0076c0;">Rua Cristiano dos Santos, nº 5, Bairro Miramar, Distrito Urbano do Sambizanga, Luanda - Angola</p>
        </div>
    </div>
</body>

</html>