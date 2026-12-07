<?php
require_once __DIR__ . '/../api/classes/Livro.php';
require_once __DIR__ . '/../api/classes/User.php';
require_once __DIR__ . '/../api/classes/Emprestimo.php';

$livrosModel = new Livro();
$emprestimo = new Emprestimo();

$tema = $_COOKIE['tema'] ?? 'escuro';

if (!User::estaLogado()) {
    header('Location: login.php');
    exit;
}

$eh_admin = User::ehAdmin();
$id_usuario = $_SESSION['usuario']['id'];

$emprestimos = $emprestimo->buscarPorUsuario($id_usuario);
$livros_emprestados = [];

foreach ($emprestimos as $registro) {

    $livro = $livrosModel->buscarPorId($registro['id_livro']);

    if ($livro !== null) {
        $livros_emprestados[] = $livro;
    }
}

$busca = trim($_GET['q'] ?? '');

$livros = $busca !== ''
    ? $livrosModel->buscar($busca)
    : $livrosModel->listarTodos();
?>

<!DOCTYPE html>
<html lang="pt-br" data-theme="<?= htmlspecialchars($tema); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/home.css">
    <link rel="stylesheet" href="./assets/css/header.css">
    <link rel="stylesheet" href="./assets/css/footer.css">
    <title>Página Inicial</title>
</head>

<body>

    <?php
    require_once __DIR__ . '/../views/header.php';
    ?>

    <main>
        <div id="overlay" style="display: none;">

        </div>
        <?php if ($eh_admin): ?>
            <a id="cadastro" href="./cadastro">
                <i data-lucide="user-plus" width="22" height="22"></i>
                <span>Cadastrar Usuário</span>
            </a>
            <form id="form_editar" method="POST">
                <button id="close" class="btn btn--close" type="button">
                    <i data-lucide="x" width="22" height="22"></i>
                </button>
                <h2>Editar Livro</h2>
                <input type="hidden" name="id">
                <label for="titulo">
                    Título:
                    <input name="titulo" disabled>
                </label>
                <label for="autor">
                    Autor:
                    <input name="autor" disabled>
                </label>
                <label for="categoria">
                    Categoria
                    <input name="categoria" disabled>
                </label>
                <button type="submit">Salvar</button>
            </form>
            <section>
                <h2>Gerenciar Acervo</h2>
            </section>

            <form id="form_adicionar" action="" method="POST">
                <input type="hidden" name="acao" value="adicionar">
                <input type="text" name="titulo" placeholder="Título do livro" required>
                <input type="text" name="autor" placeholder="Autor" required>
                <input type="text" name="categoria" placeholder="Categoria" required>
                <button type="submit">Adicionar Livro</button>
            </form>
        <?php else: ?>

            <div id="opcoes">
                <button type="button" class="btn btn--lista selected" value="acervo">Acervo</button>
                <button type="button" class="btn btn--lista" value="emprestimos">Empréstimos</button>
            </div>

        <?php endif ?>

        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoria</th>
                    <th>Ação</th>
                </tr>
            </thead>

            <?php foreach (['lista-acervo' => $livros, 'lista-emprestimos' => $livros_emprestados] as $id_lista => $lista): ?>

                <tbody id="<?= $id_lista; ?>">
                    <?php if (empty($lista)): ?>
                        <tr>
                            <td colspan="4">Nenhum livro encontrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($lista as $l): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($l['titulo']) ?>
                                </td>
                                <td><?= htmlspecialchars($l['autor']) ?></td>
                                <td><?= htmlspecialchars($l['categoria']) ?></td>
                                <td class="acoes">
                                    <?php if (!$eh_admin): ?>
                                        <?php if ($id_lista === 'lista-acervo'): ?>
                                            <form class="form_reservar" method="POST">
                                                <input type="hidden" name="acao" value="reservar">
                                                <input type="hidden" name="id" value="<?= $l['id'] ?>">
                                                <button type="submit">Reservar</button>
                                            </form>
                                        <?php else: ?>
                                            <form class="form_renovar" method="POST" class="acao">
                                                <input type="hidden" name="acao" value="renovar">
                                                <input type="hidden" name="id" value="<?= $l['id'] ?>">
                                                <button type="submit">Renovar</button>
                                            </form>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <form class="form_deletar" method="POST">
                                            <input type="hidden" name="id" value="<?= $l['id'] ?>">
                                            <button type="submit">Excluir</button>
                                        </form>

                                        <form class="form--editar" method="POST">
                                            <input type="hidden" name="titulo" value="<?= $l['titulo'] ?>">
                                            <input type="hidden" name="autor" value="<?= $l['autor'] ?>">
                                            <input type="hidden" name="categoria" value="<?= $l['categoria'] ?>">
                                            <input type="hidden" name="id" value="<?= $l['id'] ?>">
                                            <button type="submit">Editar</button>
                                        </form>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            <?php endforeach; ?>
        </table>
    </main>

    <?php require_once __DIR__ . '/../views/footer.php'; ?>

    <?php if (!$eh_admin): ?>
        <script src="./assets/js/script.js" defer></script>
    <?php else: ?>
        <script src="./assets/js/livros.js" defer></script>
    <?php endif; ?>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="./assets/js/header.js" defer></script>
</body>

</html>