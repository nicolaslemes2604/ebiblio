<?php

class Livro
{
  private string $arquivoJson;

  public function __construct()
  {
    $this->arquivoJson = __DIR__ . '/../../storage/livros.json';
  }

  public function listarTodos(): array
  {
    if (!file_exists($this->arquivoJson)) {
      return [];
    }
    return json_decode(file_get_contents($this->arquivoJson), true) ?? [];
  }

  public function adicionar(string $titulo, string $autor, string $categoria): bool
  {
    if ($this->buscarLivro($titulo, $autor)) {
      return false;
    }

    $livros = $this->listarTodos();
    $ids = array_column($livros, 'id');
    $novoId = empty($ids) ? 1 : max($ids) + 1;

    $livros[] = [
      'id' => $novoId,
      'titulo' => trim($titulo),
      'autor' => trim($autor),
      'categoria' => trim($categoria)
    ];

    $this->salvar($livros);

    return true;
  }

  public function buscarLivro(string $titulo, string $autor): bool
  {
    $titulo = mb_strtolower(trim($titulo));
    $autor = mb_strtolower(trim($autor));

    $livros = $this->listarTodos();
    foreach ($livros as $livro) {
      if (
        mb_strtolower(trim($livro['titulo'])) === $titulo &&
        mb_strtolower(trim($livro['autor'])) === $autor
      ) {
        return true;
      }
    }
    return false;
  }

  public function editar(int $id, string $titulo, string $autor, string $categoria): void
  {
    $livros = $this->listarTodos();

    foreach ($livros as &$livro) {
      if ($livro['id'] === $id) {
        $livro['titulo'] = trim($titulo);
        $livro['autor'] = trim($autor);
        $livro['categoria'] = trim($categoria);
        break;
      }
    }

    $this->salvar($livros);
  }

  public function excluir(int $id): void
  {
    $livros = $this->listarTodos();
    $livros = array_values(array_filter($livros, fn($livro) => $livro['id'] !== $id));
    $this->salvar($livros);
  }

  public function buscar(string $termo): array
  {
    $livros = $this->listarTodos();
    $termo = mb_strtolower(trim($termo));

    if ($termo === '') {
      return $livros;
    }


    return array_values(array_filter($livros, function ($livro) use ($termo) {
      return str_contains(mb_strtolower($livro['titulo']), $termo) ||
        str_contains(mb_strtolower($livro['autor']), $termo) ||
        str_contains(mb_strtolower($livro['categoria']), $termo) ||
        (string) $livro['id'] === $termo;
    }));
  }
  public function buscarPorId(int $id): ?array
  {
    $livros = $this->listarTodos();

    foreach ($livros as $livro) {
      if ($livro['id'] === $id) {
        return $livro;
      }
    }

    return null;
  }

  private function salvar(array $livros): void
  {
    file_put_contents(
      $this->arquivoJson,
      json_encode($livros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
  }
}