<?php $u = $_SESSION['usuario']; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Home — GGDS</title>
  <style>
    body {
      font-family: system-ui, Arial, sans-serif;
      background: #eef1f5;
      margin: 0;
      padding: 40px 20px;
    }

    .container {
      max-width: 780px;
      margin: 0 auto;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    h1 {
      color: #2c3e50;
      font-size: 22px;
      margin: 0;
    }

    .user {
      color: #555;
      font-size: 14px;
    }

    .user a {
      color: #d33;
      text-decoration: none;
      margin-left: 10px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 16px;
    }

    .btn {
      display: block;
      padding: 22px;
      background: #fff;
      border-top: 4px solid #2c3e50;
      border-radius: 10px;
      text-align: center;
      text-decoration: none;
      color: #2c3e50;
      font-weight: 600;
      font-size: 16px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
      transition: .15s;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, .12);
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="topbar">
      <h1>Painel GGDS</h1>
      <div class="user">
        Olá, <?= htmlspecialchars($u['nome']) ?>
        <a href="index.php?acao=logout">Sair</a>
      </div>
    </div>

    <div class="grid">
      <a class="btn" href="index.php?acao=cadastro_produto">Cadastrar Produto</a>
      <a class="btn" href="index.php?acao=listar_produto">Listar Produtos</a>
<!--      <a class="btn" href="index.php?acao=listar_usuario">Listar Usuários</a> -->
    </div>

  </div>
</body>

</html>