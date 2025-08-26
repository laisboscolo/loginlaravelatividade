<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Área Logada</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>

body {
    background-image: url('https://i.pinimg.com/1200x/80/96/29/809629433ed29aea240446bc51f81b4f.jpg');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    font-family: Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding: 50px 20px;
    color: #fff;
    text-align: center;
    background-attachment: fixed;
}

/* Sombra leve para melhorar legibilidade */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.4);
    z-index: -1;
}


h1 {
    font-size: 2.5rem;
    font-weight: bold;
    text-transform: uppercase;
    text-shadow: 0 0 5px #fff, 0 0 15px #E95B3C, 0 0 30px #E95B3C;
    margin-bottom: 30px;
}


.container {
    background-color: rgba(0,0,0,0.5);
    border-radius: 15px;
    padding: 30px;
    max-width: 800px;
    box-shadow: 0 0 20px #E95B3C;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}


.container img {
    max-width: 200px;
    border-radius: 50%;
    border: 3px solid #E95B3C;
    box-shadow: 0 0 15px #E95B3C;
}


p {
    font-size: 1rem;
    line-height: 1.6;
    color: #fff;
    text-align: justify;
}


label {
    font-size: 0.9rem;
    font-weight: bold;
    text-transform: uppercase;
    text-shadow: 0 0 5px #fff, 0 0 20px #E95B3C, 0 0 30px #E95B3C;
}


.custom-button, .btn-logout {
    background-color: #792f1fff;
    color: #fff;
    font-weight: bold;
    border: none;
    padding: 10px 25px;
    font-size: 1.1rem;
    border-radius: 10px;
    transition: all 0.3s;
    cursor: pointer;
    box-shadow: 0 0 10px #E95B3C;
}

.custom-button:hover, .btn-logout:hover {
    background-color: #E95B3C;
    color: #fff;
    box-shadow: 0 0 20px #E95B3C;
}


form {
    margin-top: 30px;
}


@media(max-width: 600px) {
    h1 { font-size: 2rem; }
    .container { padding: 20px; }
    .container img { max-width: 150px; }
}
</style>
</head>
<body>
</head>
<body>
    <h1>Parabéns! Você está logado, {{ auth()->user()->name }}!</h1>
<div class="container">
    <p>Moana é a personagem principal do filme da Disney lançado em 2016. Ela é filha do chefe de uma ilha na Polinésia e sempre sentiu vontade de explore o mar. Quando sua ilha começa a ter problemas, Moana decide enfrentar o oceano para devolver o coração da deusa Te Fiti e salvar seu povo.
Ela é corajosa, determinada e mostra que pode ser líder, inspirando as pessoas a acreditarem em si mesmas e respeitarem a natureza.</p>
</div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-logout">Sair</button>
    </form>


    <script>
        const logoutForm = document.querySelector('form');
        logoutForm.addEventListener('submit', function() {
            logoutForm.querySelector('button').disabled = true;
        });
    </script>
</body>
</html>