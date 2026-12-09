<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login — GGDS</title>
<style>
  * { box-sizing: border-box; }
  body { font-family: system-ui, Arial, sans-serif; background: #eef1f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
  .card { background: #fff; padding: 32px 36px; border-radius: 10px; box-shadow: 0 4px 18px rgba(0,0,0,.08); width: 340px; }
  h2 { text-align: center; color: #2c3e50; margin: 0 0 20px; }
  label { display: block; margin-top: 12px; color: #555; font-size: 14px; }
  input { width: 100%; padding: 9px 10px; margin-top: 4px; border: 1px solid #ccd2da; border-radius: 5px; font-size: 14px; }
  button { width: 100%; padding: 11px; margin-top: 20px; background: #4a90e2; color: #fff; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; }
  button:hover { background: #357ab8; }
  .erro    { color: #d33; text-align: center; font-size: 14px; margin-top: 8px; }
  .sucesso { color: #2a8a3e; text-align: center; font-size: 14px; margin-top: 8px; }
  .link { text-align: center; margin-top: 14px; font-size: 14px; }
  a { color: #4a90e2; text-decoration: none; }
</style>
</head>
<body>
  <div class="card">
    <h2>Entrar</h2>

    <?php if (!empty($erro)): ?>
      <div class="erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if (($_GET['cadastro'] ?? '') === 'ok'): ?>
      <div class="sucesso">Cadastro realizado. Faça login!</div>
    <?php endif; ?>

    <form method="POST" action="index.php?acao=login">
      <input type="hidden" name="acao" value="login">
      <label>Email</label>
      <input type="email" name="email" required autofocus>
      <label>Senha</label>
      <input type="password" name="senha" required>
      <button type="submit">Entrar</button>
    </form>

    <div class="link"><a href="index.php?acao=cadastro_usuario">Criar conta</a></div>
  </div>
</body>
</html>