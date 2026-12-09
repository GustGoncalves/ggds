<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Novo Produto — GGDS</title>
<style>
  body { font-family: system-ui, Arial, sans-serif; background: #eef1f5; margin: 0; padding: 40px 20px; }
  .card { background: #fff; max-width: 520px; margin: 0 auto; padding: 30px 36px; border-radius: 10px; box-shadow: 0 4px 18px rgba(0,0,0,.08); }
  h2 { color: #2c3e50; margin: 0 0 20px; }
  label { display: block; margin-top: 12px; color: #555; font-size: 14px; }
  input, textarea { width: 100%; padding: 9px 10px; margin-top: 4px; border: 1px solid #ccd2da; border-radius: 5px; font-size: 14px; font-family: inherit; }
  textarea { resize: vertical; min-height: 70px; }
  .linha { display: flex; gap: 12px; }
  .linha > div { flex: 1; }
  button { width: 100%; padding: 11px; margin-top: 22px; background: #4a90e2; color: #fff; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; }
  button:hover { background: #357ab8; }
  .sucesso { background: #e6f7ea; color: #2a8a3e; padding: 10px; border-radius: 5px; font-size: 14px; margin-bottom: 10px; }
  .voltar { display: block; text-align: center; margin-top: 16px; font-size: 14px; color: #4a90e2; text-decoration: none; }
</style>
</head>
<body>
  <div class="card">
    <h2>Cadastrar Produto</h2>

    <?php if (!empty($sucesso)): ?>
      <div class="sucesso"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?acao=cadastro_produto">
      <input type="hidden" name="acao" value="cadastro_produto">
      <label>Nome</label>
      <input type="text" name="nome" required>

      <div class="linha">
        <div>
          <label>Preço (R$)</label>
          <input type="number" name="preco" step="0.01" min="0" required>
        </div>
        <div>
          <label>Quantidade</label>
          <input type="number" name="quantidade" min="0" required>
        </div>
      </div>

      <label>Descrição</label>
      <textarea name="descricao"></textarea>

      <button type="submit">Salvar Produto</button>
    </form>

    <a class="voltar" href="index.php?acao=home">← Voltar para Home</a>
  </div>
</body>
</html>