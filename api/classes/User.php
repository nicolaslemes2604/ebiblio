<?php

class User
{
  private string $arquivoJson;

  public function __construct()
  {
    $this->arquivoJson = __DIR__ . '/../../storage/usuarios.json';
  }

  public function listarTodos(): array
  {
    if (!file_exists($this->arquivoJson)) {
      return [];
    }
    return json_decode(file_get_contents($this->arquivoJson), true) ?? [];
  }

  public function buscarPorEmail(string $email): ?array
  {
    $email = mb_strtolower(trim($email));
    foreach ($this->listarTodos() as $usuario) {
      if (mb_strtolower($usuario['email']) === $email) {
        return $usuario;
      }
    }
    return null;
  }

  public function buscarPorId(int $id): ?array
  {
    foreach ($this->listarTodos() as $usuario) {
      if ($usuario['id'] === $id) {
        return $usuario;
      }
    }
    return null;
  }

  public function adicionar(string $nome, string $email, string $senha, string $tipo = 'comum'): array
  {

    if ($this->buscarPorEmail($email) !== null || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      return ['sucesso' => false, 'mensagem' => 'Formato de email inválido.'];
    }
    if (!strlen($senha) >= 8 || trim($senha) === '') {
      return ['sucesso' => false, 'mensagem' => 'Senha inválida. Senha deve conter mais de 8 caracteres.'];
    }

    $usuarios = $this->listarTodos();
    $ids = array_column($usuarios, 'id');
    $novoId = empty($ids) ? 1 : max($ids) + 1;

    $usuarios[] = [
      'id' => $novoId,
      'nome' => trim($nome),
      'email' => mb_strtolower(trim($email)),
      'senha' => password_hash($senha, PASSWORD_DEFAULT),
      'tipo' => $tipo
    ];

    $this->salvar($usuarios);
    return ['sucesso' => true, 'mensagem' => 'Usuário cadastrado com sucesso.'];
  }

  public function editar(int $id, string $nome, string $email, string $tipo, ?string $novaSenha = null): void
  {
    $usuarios = $this->listarTodos();

    foreach ($usuarios as &$usuario) {
      if ($usuario['id'] === $id) {
        $usuario['nome'] = trim($nome);
        $usuario['email'] = mb_strtolower(trim($email));
        $usuario['tipo'] = in_array($tipo, ['adm', 'comum'], true) ? $tipo : 'comum';

        if ($novaSenha !== null && trim($novaSenha) !== '') {
          $usuario['senha'] = password_hash($novaSenha, PASSWORD_DEFAULT);
        }
        break;
      }
    }

    $this->salvar($usuarios);
  }

  public function excluir(int $id): void
  {
    $usuarios = $this->listarTodos();
    $usuarios = array_values(array_filter($usuarios, fn($u) => $u['id'] !== $id));
    $this->salvar($usuarios);
  }

  public function autenticar(string $email, string $senha): bool
  {
    $usuario = $this->buscarPorEmail($email);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
      if (session_status() === PHP_SESSION_NONE) {
        session_start();
      }
      $_SESSION['usuario'] = [
        'id' => $usuario['id'],
        'nome' => $usuario['nome'],
        'email' => $usuario['email'],
        'tipo' => $usuario['tipo']
      ];
      return true;
    }

    return false;
  }

  public static function estaLogado(): bool
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    return isset($_SESSION['usuario']);
  }

  public static function ehAdmin(): bool
  {
    return self::estaLogado() && ($_SESSION['usuario']['tipo'] ?? '') === 'adm';
  }

  public static function logout(): void
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    unset($_SESSION['usuario']);
    session_destroy();
  }

  private function salvar(array $usuarios): void
  {
    file_put_contents(
      $this->arquivoJson,
      json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
  }
}