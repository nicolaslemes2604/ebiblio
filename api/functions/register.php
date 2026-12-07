<?php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../classes/User.php';
session_start();

$email = $_POST['email'] ?? '';
$senha = $_POST['psw'] ?? '';
$senha2 = $_POST['psw2'] ?? '';
$nome = $_POST['name'] ?? '';

if (!User::ehAdmin()) {
    http_response_code(403);

    echo json_encode([
        'mensagem' => 'Você não tem permissão para cadastrar usuários.'
    ]);

    exit;
}

if ($senha !== $senha2) {
    http_response_code(400);

    echo json_encode([
        'mensagem' => 'As senhas não coincidem.'
    ]);

    exit;
}

$user = new User();
$cadastro = $user->adicionar($nome, $email, $senha);

if (!$cadastro['sucesso']) {
    http_response_code(400);

    echo json_encode($cadastro);
    exit;
}

http_response_code(200);
echo json_encode($cadastro);


?>