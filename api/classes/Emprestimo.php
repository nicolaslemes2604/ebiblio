
<?php

class Emprestimo {

    private string $arquivo = __DIR__ . '/../../storage/emprestimos.json';

    public function listarTodos(): array {
        if (!file_exists($this->arquivo)) {
            return [];
        }

        $dados = file_get_contents($this->arquivo);
        return json_decode($dados, true) ?? [];
    }

    public function buscarPorId(int $id): ?array {
        foreach ($this->listarTodos() as $emprestimo) {
            if ($emprestimo['id'] === $id) {
                return $emprestimo;
            }
        }

        return null;
    }

    public function buscarPorUsuario(int $idUsuario): array {
        return array_values(array_filter(
            $this->listarTodos(),
            fn($emprestimo) => $emprestimo['id_usuario'] === $idUsuario
        ));
    }

    public function adicionar(int $idUsuario, int $idLivro, string $dataPrevista): bool {
        $emprestimos = $this->listarTodos();

        foreach ($emprestimos as $emprestimo) {
            if (
                $emprestimo['id_livro'] === $idLivro &&
                $emprestimo['status'] === 'ativo'
            ) {
                return false;
            }
        }

        $ids = array_column($emprestimos, 'id');

        $novoEmprestimo = [
            'id' => empty($ids) ? 1 : max($ids) + 1,
            'id_usuario' => $idUsuario,
            'id_livro' => $idLivro,
            'data_emprestimo' => date('Y-m-d'),
            'data_prevista_devolucao' => $dataPrevista,
            'data_devolucao' => null,
            'status' => 'ativo'
        ];

        $emprestimos[] = $novoEmprestimo;

        return $this->salvar($emprestimos);
    }

    public function devolver(int $id): bool {
        $emprestimos = $this->listarTodos();

        foreach ($emprestimos as &$emprestimo) {
            if ($emprestimo['id'] === $id && $emprestimo['status'] === 'ativo') {
                $emprestimo['data_devolucao'] = date('Y-m-d');
                $emprestimo['status'] = 'devolvido';

                unset($emprestimo);
                return $this->salvar($emprestimos);
            }
        }

        unset($emprestimo);
        return false;
    }

    private function salvar(array $dados): bool {
        return file_put_contents(
            $this->arquivo,
            json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        ) !== false;
    }
}

?>
