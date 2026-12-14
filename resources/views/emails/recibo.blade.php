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
            <h1>Disponibilidade do Recibo de Salário</h1>
            <p>Esta Solicitação requer sua atenção!</p>
        </div>
         @foreach ($data as $item)

        <div class="message">
           
        <p>{{ htmlspecialchars($item) }}</p>
   
            </p>
            <p>Para acessar o seu recibo de salário, por favor, clique no link abaixo: <br><a href="192.168.100.25" target="_blank">sigi.multitel.co.ao</a></p>

            <p>Agradecemos a sua atenção e, caso necessite de qualquer esclarecimento adicional, não hesite em entrar em contato com o nosso departamento de Recursos Humanos.
              <br>Atenciosamente,</p>
            
            
        </div>
        @endforeach

        <div class="footer">
            <p>&copy; 2024 Plataforma SIGI .Todos Direitos Reservados à <a href="www.multitel.co.ao" target="_blank">Multitel</a></p>
        </div>
    </div>
</body>
</html>
