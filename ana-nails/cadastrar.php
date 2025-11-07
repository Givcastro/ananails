<?php
// ===================== CONFIGURAÇÃO DO BANCO =====================
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "ananails";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
  die("Falha na conexão: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Variável para exibir mensagens no HTML
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nome     = trim($_POST['nome'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $telefone = trim($_POST['telefone'] ?? '');
  $endereco = trim($_POST['endereco'] ?? '');

  // ===================== VALIDAÇÃO =====================
  $errors = [];
  if ($nome === '') $errors[] = "⚠️ Nome é obrigatório.";
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "⚠️ E-mail inválido.";
  if ($telefone === '') $errors[] = "⚠️ Telefone é obrigatório.";
  if ($endereco === '') $errors[] = "⚠️ Endereço é obrigatório.";

  if (empty($errors)) {
    $senha_padrao = "123456";
    $senha_hash = password_hash($senha_padrao, PASSWORD_DEFAULT);

    // Inserir usuário
    $stmtUser = $conn->prepare("INSERT INTO USUARIO (Nome_usuario, Email, Senha, Tipo_usuario) VALUES (?, ?, ?, 'Cliente')");
    $stmtUser->bind_param("sss", $nome, $email, $senha_hash);

    if ($stmtUser->execute()) {
      $cod_usuario = $stmtUser->insert_id;
      $stmtUser->close();

      // Inserir cliente
      $stmtCli = $conn->prepare("INSERT INTO CLIENTE (Cod_usuario, Telefone, Endereco) VALUES (?, ?, ?)");
      $stmtCli->bind_param("iss", $cod_usuario, $telefone, $endereco);

      if ($stmtCli->execute()) {
        $mensagem = "<p class='sucesso'>🎉 Cliente cadastrado com sucesso!</p>";
      } else {
        $mensagem = "<p class='erro'>Erro ao cadastrar cliente: " . $stmtCli->error . "</p>";
      }
      $stmtCli->close();
    } else {
      $mensagem = "<p class='erro'>Erro ao cadastrar usuário: " . $stmtUser->error . "</p>";
    }
  } else {
    // Monta lista de erros
    $mensagem = "<ul class='erro'><li>" . implode("</li><li>", $errors) . "</li></ul>";
  }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ana Nails - Cadastro de Cliente</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Estilos extras para mensagens */
    .sucesso {
      color: #28a745;
      font-weight: bold;
      text-align: center;
      margin-bottom: 15px;
      background: #e6ffed;
      border: 1px solid #28a745;
      padding: 10px;
      border-radius: 8px;
    }
    .erro {
      color: #dc3545;
      font-weight: bold;
      text-align: left;
      margin-bottom: 15px;
      background: #ffe6e6;
      border: 1px solid #dc3545;
      padding: 10px;
      border-radius: 8px;
      list-style: none;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">💅 ANA<br>NAILS</div>

    <div class="search-bar">
      <input type="text" placeholder="Olá, o que está procurando hoje?">
      <button>🔍</button>
    </div>

    <div class="menu">
      <a href="central.html" class="menu-item">❓ CENTRAL DE ATENDIMENTO</a>
      <div class="menu-item">👤 OLÁ, BEM VINDO(A)</div>
    </div>
  </header>

  <main>
    <section class="cadastro-container">
      <h1>Cadastro de Cliente</h1>

      <!-- Exibe mensagem de sucesso ou erro -->
      <?= $mensagem ?>

      <form action="cadastrar.php" method="POST">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" placeholder="Seu nome" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="Seu e-mail" required>

        <label for="telefone">Telefone</label>
        <input type="tel" id="telefone" name="telefone" placeholder="Seu telefone" required>

        <label for="endereco">Endereço</label>
        <input type="text" id="endereco" name="endereco" placeholder="Seu endereço" required>

        <button type="submit" class="btn-cadastrar">CADASTRAR</button>
      </form>
    </section>
  </main>
</body>
</html>
