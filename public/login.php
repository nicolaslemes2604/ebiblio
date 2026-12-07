<?php
require_once __DIR__ . '/../api/classes/User.php';

if (User::estaLogado()) {
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="./assets/css/login.css">

</head>

<body>
    <main>
        <form action="" id="form-login" class="form form--login" name="login" method="POST">
            <h2>Login</h2>
            <div>
                <label for="email">E-mail</label>
                <input type="text" name="email" placeholder="Nome de usuário" required>
            </div>
            <div>
                <label for="psw">Senha</label>
                <input type="password" name="psw" placeholder="Senha" required>
            </div>
            <button>Enviar</button>
            <p>Não tem uma conta ainda? <a href="./cadastro.php">Crie uma!</a></p>
        </form>
        <div id="resposta"></div>
    </main>

    <script src="./assets/js/login.js" async></script>
</body>

</html>