<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastrar Usuário</title>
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
    <h2>Cadastrar Usuário</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
    <ul>
    @foreach($errors->all() as $erro)
    <li>{{ $erro }}</li>
    @endforeach
    </ul>
    </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
    @csrf
    <div class="mb-3">
    <label>Nome:</label>
    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Digite seu nome" required>
    </div>
    <div class="mb-3">
    <label>E-mail:</label>
    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Digite seu email" required>
    </div>
    <div class="mb-3">
    <label>Senha:</label>
            <input type="password" name="password" class="form-control" placeholder="Digite sua senha" required>
        </div>
    <div class="mb-3">
                <label class="form-label">Confirme a Senha:</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirme sua senha" required>
            </div>
    <button type="submit" class="btn btn-lala custom-button">Cadastrar</button>
        <a href="{{ route('user.login') }}" class="btn btn-lala custom-button">Login</a>
    </form>
    </body>
    </html>