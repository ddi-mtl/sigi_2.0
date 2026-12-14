@php
use Carbon\Carbon;
app()->setLocale('pt_BR');
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title></title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        ul {
            list-style-type: none;
        }

        ul li {
            margin: 2px 0;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-start {
            text-align: left;
        }

        .text-bold {
            font-weight: 700;
        }

        /* Set background color to white */
        body {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            background-color: white;
        }

        .invoice-wrapper {
            min-height: 100vh;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .invoice {
            max-width: 850px;
            margin-right: auto;
            margin-left: auto;
            padding: 20px; /* Decrease the top padding to move content up */
            border-radius: 5px;
            min-height: 920px;
        }

        .invoice-head-top-left img {
            width: 130px;
        }

        .invoice-head-top-right h3 {
            font-weight: 500;
            font-size: 27px;
        }

        .invoice-head-middle,
        .invoice-head-bottom {
            padding: 16px 0;
        }

       
        .invoice-body {
            width: 100%;
        }

        .invoice-foot {
            padding-top: 50px; /* Increase padding to move it further down */
            color: navy; /* Set the background color to navy */
            text-align: center; /* Center-align the text */
            font-size: 12px; /* Reduce the font size */
        }

        .invoice-btns {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        .invoice-btn {
            padding: 3px 9px;
            font-family: inherit;
            border: 1px solid rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        .invoice-head-top,
        .invoice-head-middle,
        .invoice-head-bottom {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            padding-bottom: 10px;
        }

        .overflow-view {
            overflow-x: scroll;
        }

        .invoice-body {
            min-width: 600px;
        }
    </style>
     <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            size: A4;
        }

        .container {
            width: 21cm;
            height: 29.7cm;
            margin: 50px auto; 
            padding: 20px;
            border: 1px solid #ccc;
        }

        .titulo-esquerda {
            text-align: left;
            float: left;
        }

        .titulo-direita {
            text-align: right;
            float: right;
        }

        .clear {
            clear: both;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        table caption{
            text-align: left;
        }

        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        .tabela2 th, .tabela2 td {
            text-align: center;
        }

        .tabela3 td {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="invoice-wrapper" id="print-area">
    <div class="invoice">
        <div class="invoice-container">
            <div class="invoice-head">
                <div class="invoice-head-top">
                    <div class="invoice-head-top-left text-start">
                    <img src="{{asset('assets/images/m.png')}}" alt="" width="300" height="auto">

                    </div>
                </div>
                <div class="hr"></div>
                <div class="invoice-head-middle">
                    <div class="invoice-head-middle-left text-start">
                        <p>Autorização – Pedido de Compra</p>
                    </div>
                    <div class="invoice-head-middle-right text-center" style="text-align: right;">
    <p>
        <spanf >Ref. ª Nº 
            
            {{$departamento->sigla}}
            - {{$merito->id}}/
            {{$anos->ano}}
           
            </spanf>
</p>
  
</div>

                </div>
            </div>
            <div class="overflow-view">
                <div class="invoice-body">
                <table class="tabela1">
        <div class="clear"></div>
        <tr>
            <th colspan="4">Grupo de compras</th>
            <th>Eq. Básico</th>
            <td></td>
            <th>Administrativo</th>
            <td></td>
            <th>Serviço</th>
            <td>x</td>
        </tr>
        <tr>
            <td>Rede Core</td>
            <td></td>
            <td>Eq. Informático</td>
            <td></td>
            <td>Eq. Networking</td>
            <td></td>
            <td>Sw/Aplicações</td>
            <td></td>
            <td>Meios</td>
            <td></td>
        </tr>
        <tr>
            <td>Rede Cliente</td>
            <td></td>
            <td>Eq. Teste & Medida</td>
            <td></td>
            <td>Publicidade e Marketing</td>
            <td></td>
            <td>Internet</td>
            <td></td>
            <td>Outros</td>
            <td></td>
        </tr>
    </table>
    <table class="tabela2">
        <caption>Designação do Pedido com descrição genérica dos equipamentos, materiais ou serviços</caption>
        <tr>
            <th>Empresa</th>
            <th>Descrição</th>
            <th>Quantidade</th>
            <th>Preço (KZ)</th>
        </tr>
        @php
        $total=0;
        @endphp
        @foreach($empresas as $empresa)
        <tr>
            <td>{{$empresa->fornecedor}}</td>
            <td>{{$empresa->designacao}}</td>
            <td>{{$empresa->quantidade}}</td>
            <td>{{$empresa->preco_unitario}}</td>
        </tr>
        @php
        $total += ($empresa->quantidade * $empresa->preco_unitario);
    @endphp
        @endforeach
        
        <tr>
            <th colspan="3"></th>
            <td><strong>Total:</strong> {{$total}}</td>
        </tr>
    </table>
    <table class="tabela3">
        <tr>
            <td>Tipo de Compra</td>
            <td>Compra Específica</td>
            @if($merito->tipo == 'especifica')
            <td>x</td>
            @else
            <td>x</td>
            @endif
            <td>Compra Geral</td>
            @if($merito->tipo == 'geral')
            <td>x</td>
            @else
            <td></td>
            @endif
            <td>Acordo Quadro</td>
            @if($merito->tipo != 'especifica' && $merito->tipo != 'geral')
            <td>x</td>
            @else
            <td></td>
            @endif
            
           
        </tr>
    </table>
    <table class="tabela4">
        <tr>
            <td>Solicitante</td>
            <td>Telef</td>
            <td>email</td>
            <td>Direção/Área adjudicante</td>
            <td>Responsável</td>
        </tr>
        <tr>
            @foreach($colaboradores as $colaborador)
            @if($colaborador->id == $merito->solicitante)
            <td>
                @php
                    $nameParts = explode(' ', $colaborador->name);
                    $firstName = $nameParts[0];
                    $lastName = end($nameParts);
                    $formattedName = $firstName . ' ' . $lastName;
                @endphp
                {{$formattedName}}
            </td>

            <td>....</td>
            <td>{{$colaborador->email}}</td>
            @endif
            @endforeach
          
            <td>{{$direccao->sigla}}/{{$departamento->sigla}}</td>
            @foreach($colaboradores as $colaborador)
                @if($colaborador->id == $departamento->coordenador)
                <td>
                @php
                    $nameParts = explode(' ', $colaborador->name);
                    $firstName = $nameParts[0];
                    $lastName = end($nameParts);
                    $formattedName = $firstName . ' ' . $lastName;
                @endphp
                {{$formattedName}}
            </td>

                @endif
            @endforeach
                
        </tr>
    </table>
    <table class="tabela6">
        <caption>Justificação/Observações:</caption>
        @foreach($empresas as $empresa)
        <tr>
            <td>{{$empresa->justificacao}}</td>
        </tr>
        @endforeach
        
    </table>
    <table>
        <caption>Escolha fundamentada do Fornecedor e pedido de Adjudicação</caption>
        @foreach($empresas as $empresa)
        <tr>
            <th >{{$empresa->fundamentacao}} ({{$empresa->fornecedor}}) 
            </th>
        </tr>
        @endforeach
    </table>
    <table>
        <caption>Autorização</caption>
        <tr>
            <td>Parecer Director</td>
            @if($merito->director != '')
           
           
            <td>
            @php
                    $nameParts = explode(' ', $director->name);
                    $firstName = $nameParts[0];
                    $lastName = end($nameParts);
                    $formattedName = $firstName . ' ' . $lastName;
                @endphp
                {{$formattedName}}
            </td>
           
            
            @else
            <td>Sem Parecer</td>
            @endif
            
            <td>Data:{{$merito->director}}</td>
        </tr>
        @if($merito->area == 'tecnica')
        <tr>
            <td>Parecer CTO</td>
            @if($merito->cto != '')
            @foreach($colaboradores as $colaborador)
            @if($colaborador->funcao == 'CTO')
            <td>
            @php
                    $nameParts = explode(' ', $colaborador->name);
                    $firstName = $nameParts[0];
                    $lastName = end($nameParts);
                    $formattedName = $firstName . ' ' . $lastName;
                @endphp
                {{$formattedName}}
            </td>
            @endif
            @endforeach
            @else
            <td>Sem Parecer</td>
            @endif
            
            <td>Data:{{$merito->cto}}</td>
        </tr>
        @endif
        @if($merito->area == 'tecnica')
        <tr>
            <td>Parecer CEO</td>
            @if($merito->ceo != '')
            @foreach($colaboradores as $colaborador)
            @if($colaborador->funcao == 'CEO')
            <td>
            @php
                    $nameParts = explode(' ', $colaborador->name);
                    $firstName = $nameParts[0];
                    $lastName = end($nameParts);
                    $formattedName = $firstName . ' ' . $lastName;
                @endphp
                {{$formattedName}}
            </td>
            @endif
            @endforeach
            @else
            <td>Sem Parecer</td>
            @endif
            
            <td>Data:{{$merito->ceo}}</td>
        </tr>
        @endif
        
        
    </table>
                </div>
            </div>
            
           
        </div>
    </div>
</div>
</body>
</html>
