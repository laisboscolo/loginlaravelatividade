<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        h2 {
            font-size: 40px;
            font-weight: bold;
            text-transform: uppercase;
            color: #fff;
            text-shadow: 
                0 0 5px #fff,
                0 0 10px #ea4b27ff,
                0 0 20px #E95B3C,
                0 0 40px #E95B3C;
}

        a {
            font-size: 15px;
            font-weight: bold;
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
        
        label{
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            color: #fff;
            text-shadow: 
                0 0 5px #fff,
                0 0 30px #ea4b27ff,
                0 0 20px #E95B3C,
                0 0 40px #E95B3C;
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
<body class="container py-5">
    <h2>Login</h2>

    <form action="{{ route('user.authenticate') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email">Insira seu email:</label>
            <input type="email" name="email" class="form-control " placeholder="Digite seu email" required>
        </div>

        <div class="mb-3">
            <label for="password">Insira sua senha:</label>
            <input type="password" name="password" class="form-control " placeholder="Digite sua senha" required>
        </div>
       <a href="{{ route('users.editPassword') }}" class="text-decoration-none mt-2 d-block">Esqueceu a senha?</a>

        <button type="submit" class="btn btn-lala custom-button mt-3">Entrar</button>
    </form>

    
    @if ($errors->any())
        <div class="alert alert-danger mt-3 w-50 mx-auto">
            {{ $errors->first() }}
        </div>
    @endif

</body>
</html>