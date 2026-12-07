<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../classes/Livro.php';

$livro = new Livro();
$acao = $_GET['acao'] ?? '';

if ($acao === 'adicionar') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');

    if ($titulo && $autor && $categoria) {
        $cadastro = $livro->adicionar($titulo, $autor, $categoria);
        if ($cadastro) {
            http_response_code(200);

            echo json_encode([
                'codigo' => 'LIVRO_CADASTRADOS',
                'mensagem' => 'Livro cadastrado com sucesso.'
            ]);
            exit;
        }
    }
} elseif ($acao === 'deletar') {
    $id = trim($_POST['id'] ?? '');
    if ($id) {
        $livro->excluir($id);
        http_response_code(200);

        echo json_encode([
            'codigo' => 'LIVRO_DELETADO',
            'mensagem' => 'Livro deletado com sucesso.'
        ]);
        exit;
    }
}

http_response_code(401);

echo json_encode([
    'codigo' => 'ERRO',
    'mensagem' => 'Erro ao cadastrar livro.'
]);
exit;

?>