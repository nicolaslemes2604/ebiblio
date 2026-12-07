<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../classes/User.php';

if (User::estaLogado()) {
    http_response_code(200);
    User::logout();

    echo json_encode([
        'mensagem' => 'Logout concluído com sucesso.'
    ]);

    exit;
}

http_response_code(401);
echo json_encode([
    'mensagem' => 'Erro ao fazer logout.'
]);

?>