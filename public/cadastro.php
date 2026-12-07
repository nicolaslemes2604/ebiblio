<?php
require_once __DIR__ . '/../api/classes/User.php';

if (!User::estaLogado() || !User::ehAdmin()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="./assets/css/login.css">
</head>

<body>
    <main>
        <form action="" id="form_cadastro" class="form form--cadastro" name="regis" method="POST">
            <h2>Cadastro</h2>
            <div>
                <label for="name">Nome de usuário</label>
                <input type="text" name="name" placeholder="Crie um nome de usuário">
            </div>
            <div>
                <label for="email">E-mail</label>
                <input type="text" name="email" placeholder="Endereço de E-mail" required>
            </div>
            <div>
                <label for="psw">Crie uma senha</label>
                <input type="password" name="psw" placeholder="Senha" required>
            </div>
            <div>
                <label for="psw2">Confirmar senha</label>
                <input type="password" name="psw2" placeholder="Senha" required>
            </div>
            <button>Cadastrar</button>

            <p>Deseja fazer login? <a href="./login.php">Clique aqui!</a></p>

        </form>
        <div id="resposta"></div>
    </main>

    <script src="./assets/js/register.js" async></script>

</body>

</html>