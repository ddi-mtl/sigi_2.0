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
                    </div>
                    <div class="invoice-head-middle-right text-center" style="text-align: right;">
    <p><spanf class="text-bold">À</spanf></p>
    <p><spanf class="text-bold">{{$guia->entidade}}</spanf></p>
    <p><spanf class="text-bold">{{$guia->localizacao}}</spanf></p>
</div>

                </div>
            </div>
            <div class="overflow-view">
                <div class="invoice-body">
                    <p class="text-bold text-center">Credencial</p> <!-- Center align the text -->
                    <br>
                    <p>{{$guia->credencial}}</p>
                    <br>
                    <p class="text-bold">{{$guia->solicitacao}}</p>
                    <br>
                    <p>{{$guia->localizacao}}, {{ \Carbon\Carbon::parse($guia->marcacao)->isoFormat('D [de] MMMM [de] YYYY', 'Do MMMM YYYY')}}</p>

                    <br><br>
                    <p class="text-bold text-center">____________________________</p> <!-- Center align the text -->
                    <p class="text-bold text-center">Kussi Bernardo</p> <!-- Center align the text -->
                    <p class="text-bold text-center">Director Geral</p> <!-- Center align the text -->
                    <br><br>
                    <p class="text-bold">Nº {{$guia->id}}</p>
                </div>
            </div>
            
            <div class="invoice-foot">
                
                <br><br><br><br><br><br><br> <!-- Add space between paragraphs -->
                <hr>
                <p>MULTITEL - Serviços de Telecomunicações, Lda
                    Rua Cristiano dos Santos Miramar nº 05 Sambizanga - Caixa Postal 5937 Luanda - Angola
                    Telef.: +244-2-33 67 78/ 39 13 69 Fax. + 244-2-33 71 37 Contribuinte n.º 0.115.717/00-5 Cap. Social USD 850.000
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
