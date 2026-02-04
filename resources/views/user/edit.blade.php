<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EDITAR USUÁRIO</title>
</head>
<body>
<form action="{{ route('users.update', $user->id) }}" method="post">
    @csrf
    @method('PUT')

    <input type="text" name="name" id="name" placeholder="Nome:">
    <input type="email" name="email" placeholder="Email:" id="email">
    <button type="submit">ATUALIZAR</button>
</form>

<a href="{{ route('users.index') }}">
    <button>VOLTAR</button>
</a>
</body>
</html>
