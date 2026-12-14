<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Beautiful Email</title>
    <style>
        /* Reset some default styles */
        body, p {
            margin: 0;
            padding: 0;
        }

        /* Add your own styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0px 3px 5px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .message {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .btn {
           background-color: #444;
           width: 7rem;
           height: 3rem;
           border: none;
           border-radius: 3rem;
           color: #FFF;
           text-transform: uppercase;
           cursor: pointer;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #888;
        }
       
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h3>Justificação de Faltas-Solicitação de Ausência</h3>
            <p>Esta Solicitação requer sua atenção!</p>
        </div>
         @foreach ($data as $item)

        <div class="message">
           
        <p>{{ htmlspecialchars($item) }}</p>
   
            </p>
            <p>click no link para acessar a aplicação e dar tratamento Caso necessário : <a href="192.168.100.25" target="_blank">avaliacaodesempenho.co.ao</a></p>
            
            
        </div>
        @endforeach

        <div class="footer">
            <p>&copy; 2023 Plataforma SAD .Todos Direitos Reservados à <a href="www.multitel.co.ao" target="_blank">Multitetl</a></p>
        </div>
    </div>
</body>
</html>
