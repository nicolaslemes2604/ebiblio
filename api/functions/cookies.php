<?php
header('Content-Type: application/json; charset=utf-8');

$tema = $_POST['tema'] ?? null;

if ($tema) {
    http_response_code(200);
    if (in_array($tema, ['claro', 'escuro'])) {
        $tema = $tema === 'escuro' ? 'claro' : 'escuro';
        setcookie('tema', $tema, time() + (86400 * 30), '/');
    }
    echo json_encode([
        'sucesso' => true,
        'mensagem' => $tema
    ]);
    exit;
}

http_response_code(404);

echo json_encode([
    'sucesso' => false,
    'mensagem' => 'Nenhum tema recebido'
]);
?>