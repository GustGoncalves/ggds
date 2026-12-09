<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Usuários — GGDS</title>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <style>
    body {
      font-family: system-ui, Arial, sans-serif;
      background: #eef1f5;
      margin: 0;
      padding: 40px 20px;
    }

    .card {
      background: #fff;
      max-width: 860px;
      margin: 0 auto;
      padding: 28px 32px;
      border-radius: 10px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
    }

    h2 {
      color: #2c3e50;
      margin: 0 0 18px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th,
    td {
      padding: 10px;
      border-bottom: 1px solid #e5e9ef;
      text-align: left;
      font-size: 14px;
    }

    th {
      background: #f6f8fb;
      color: #34495e;
    }

    .voltar {
      display: inline-block;
      margin-top: 18px;
      font-size: 14px;
      color: #4a90e2;
      text-decoration: none;
    }
  </style>
</head>

<body>
  <div class="card">
    <h2>Usuários Cadastrados</h2>

    <table id="tabelaUsuarios">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <a class="voltar" href="index.php?acao=home">← Voltar para Home</a>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script>
    $(function() {
      $('#tabelaUsuarios').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        },
        columnDefs: [{
          targets: 0,
          visible: false,
          searchable: false
        }],
      });
    });
  </script>
</body>

</html>