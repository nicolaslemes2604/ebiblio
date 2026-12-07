<?php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../classes/User.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['psw'] ?? '';

$user = new User();

$autenticar = $user->autenticar($email, $senha);

if ($autenticar) {
    http_response_code(200);

    echo json_encode([
        'mensagem' => 'Sucesso!',
        'tipo' => $_SESSION['usuario']['tipo']
    ]);

    exit;
}

http_response_code(401);

echo json_encode([
    'codigo' => 'LOGIN_INVALIDO',
    'mensagem' => 'Usuário não encontrado.'
]);

?>