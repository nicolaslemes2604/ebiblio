# E-Biblio — Instruções para acessar o sistema

## 1. Acesso e Fluxo de Sessão

O sistema pode ser acessado pelo seguinte endereço:

`http://localhost/biblioteca/public/index` *(ou `index.php`)*

### Comportamento de redirecionamento
- **Página Inicial (`/index`):** Caso exista uma sessão ativa, o usuário acessa o painel normalmente; caso contrário, é redirecionado para `http://localhost/biblioteca/public/login`.
- **Tela de Login (`/login`):** Caso o usuário já possua uma sessão ativa, é redirecionado automaticamente para `http://localhost/biblioteca/public/index`.
- **Cadastro de Usuários (`/cadastro`):** Restrito a administradores. Se não houver sessão ativa ou se o usuário logado não for administrador, ocorre o redirecionamento para `/login` (e, caso seja um leitor já logado, segue para `/index`).

---

## 2. Usuários de acesso

Foram disponibilizados dois perfis padrão para testar o sistema (as senhas geradas no sistema são armazenadas utilizando **hash**):

### Administrador
- **E-mail:** `admin@ebiblio.com`
- **Senha:** `1234`

#### Cadastro de usuários
Para cadastrar novos usuários é necessário estar logado como administrador. O formulário pode ser acessado pelo botão **Cadastrar Usuário** na tela inicial ou diretamente pelos endereços:
- `http://localhost/biblioteca/public/cadastro`
- `http://localhost/biblioteca/public/cadastro.php`

### Usuário comum (Leitor)
- **E-mail:** `leitor@ebiblio.com`
- **Senha:** `1234`

---

## 3. Funcionamentos gerais e específicos

### Administrador
- **Gestão de Acervo:** Pode cadastrar novos livros e excluí-los pelo ID.
- **Gestão de Usuários:** Pode cadastrar novos usuários com senha criptografada (hash).
- **Edição de Livros:** Ainda não implementada na interface; alterações em livros já cadastrados precisam ser feitas diretamente nos arquivos `.json` da pasta `storage/` (utilizados como banco de dados da aplicação).

### Usuário comum
- **Acervo e Empréstimos:** Pode visualizar todo o acervo disponível e consultar os livros emprestados em seu nome.
- **Ações de Empréstimo:** As funções de reservar livros e prorrogar/renovar a entrega ainda não foram implementadas.

### Ambos os perfis
- **Autenticação completa:** Login, controle de sessão no back-end e função de **logout** implementados.
- **Busca no acervo:** Barra de pesquisa funcional para filtrar e localizar livros no acervo.
- **Tema Claro / Escuro (Cookies):** Alternância de tema persistida via **cookie**, mantendo a preferência visual mesmo entre diferentes sessões.
- **Perfil:** Página de perfil de usuário ainda não implementada.

---

## 4. Por implementar
- Edição de informações dos livros diretamente pela interface.
- Reserva de livros e renovação/prorrogação de entrega pelo usuário comum.
- Página de perfil do usuário.
- Validação para impedir o cadastro de livros duplicados.

---

## 5. Problemas identificados
- Ausência de verificação de duplicidade na classe **`Livro.php`**, possibilitando cadastrar livros com informações repetidas (inclusive ao reenviar o formulário ou atualizar a página).

---

## 6. Códigos HTTP

![alt text](image.png)