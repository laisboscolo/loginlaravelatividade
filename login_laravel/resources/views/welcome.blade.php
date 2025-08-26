<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap ícones -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <title>Login laravel</title>

            <style>
        body {
            background-image: url('https://i.pinimg.com/1200x/b4/1e/4d/b41e4d49ad6e9073dfc7fbb89ec0dc4e.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 50px;
        }

        h1 {
            font-size: 80px;
            font-weight: bold;
            text-transform: uppercase;
            color: #fff;
            text-shadow: 
                0 0 5px #fff,
                0 0 10px #ea4b27ff,
                0 0 20px #E95B3C,
                0 0 40px #E95B3C;
}

        p {
            color: #ffffffff;
            margin-bottom: 20px;
            margin-top: 20px;
            font-size: 15px;
        }
        .custom-button {
            background-color: #792f1fff;
            text-shadow: 
                0 0 5px #fff,
                0 0 10px #ea4b27ff,
                0 0 20px #E95B3C,
                0 0 40px #E95B3C;
              border: none;
            padding: 10px 20px;
            font-size: 1.2rem;
            transition: 0.3s;
        }
        .custom-button:hover {
            background-color: #E95B3C;
        }

        .container {
        display: flex;
        flex-direction: column; 
        align-items: center;    
        justify-content: center;
        min-height: 100vh;      
}                .btn-lala {
            background-color: #792f1fff;
            border: none;
            font-weight: bold;
            transition: 0.3s;
        }

    </style>

    </head>
    
    <body>
        <div class="container">        
        <h1>Conheça a Moana</h1>
        <a href=" {{ route('user.create') }}" class="btn btn-lala custom-button mt-3">Cadastrar</a>
        <a href=" {{ route('user.login') }}" class="btn btn-lala custom-button mt-3">Entrar</a>
         </div>
    </body>
</html>