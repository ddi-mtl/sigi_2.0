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
            <h1>Pedido de Compra</h1>
            <p>Esta Solicitação requer muito a Sua Atenção!</p>
        </div>
         @foreach ($data as $item)

        <div class="message">
           
        <p>{{ htmlspecialchars($item) }}</p>
   
            </p>
          
        </div>
        @endforeach
        <p>
    OBS: Faça Login na plataforma para dar o devido tratamento aqui 
    <a href="http://192.168.100.25" target="_blank" style="display: inline-block; padding: 6px 12px; margin-bottom: 0; font-size: 14px; font-weight: 400; line-height: 1.42857143; text-align: center; white-space: nowrap; vertical-align: middle; touch-action: manipulation; cursor: pointer; user-select: none; background-image: none; border: 1px solid transparent; border-radius: 4px; color: #fff; background-color: #337ab7; border-color: #2e6da4; text-decoration: none;">
        SIGI
    </a>
</p>

        <div class="footer">
            <p>&copy; Plataforma SIGI .Todos Direitos Reservados à <a href="www.multitel.co.ao" target="_blank">Multitetl</a></p>
        </div>
    </div>
</body>
</html>
