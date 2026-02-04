<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRIAR USUARIO</title>
</head>
<body>
    <form action="{{ route('users.store') }}" method="post">
        @csrf
        <input type="text" name="name" id="name" placeholder="Nome:">
        <input type="email" name="email" placeholder="Email:" id="email">
        <input type="password" name="password" placeholder="Senha:" id="password">
        <button type="submit">CRIAR</button>
    </form>

    <a href="{{ route('users.index') }}">
        <button>VOLTAR</button>
    </a>
</body>
</html>
