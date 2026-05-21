<?php
session_start();

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old']    ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
  </head>
<body>
<header>
  <a href="index.php" class="back-link">← Voltar à listagem</a> <br>
  <a href="index.php" class="logo">Registro<span>Veículos</span></a> 
</header>

<main>
  <div class="form-header">
    <h1>
      Novo veículo
    </h1>
  </div>

  <div class="card">
    <form method="post" action="veiculos.create.process.php">

      <div class="field">
        <label for="titulo">Placa</label>
        <input name="placa"
          value="<?= htmlspecialchars($old['placa'] ?? '') ?>"
          class="<?= isset($errors['placa']) ? 'is-error' : '' ?>"
          autofocus
        >
        <?php if (isset($errors['placa'])): ?>
          <p class="error-msg">⚠ <?= htmlspecialchars($errors['placa']) ?></p>
        <?php endif; ?>
      </div>

      <div class="field">
        <label for="modelo">Modelo</label>
        <input name="modelo"
          value="<?= htmlspecialchars($old['modelo'] ?? '') ?>"
          class="<?= isset($errors['modelo']) ? 'is-error' : '' ?>"
        >
        <?php if (isset($errors['modelo'])): ?>
          <p class="error-msg">⚠ <?= htmlspecialchars($errors['modelo']) ?></p>
        <?php endif; ?>
      </div>

      <div class="field">
        <label for="ano">Ano</label>
        <input name="ano"
          value="<?= htmlspecialchars($old['ano'] ?? '') ?>"
          class="<?= isset($errors['ano']) ? 'is-error' : '' ?>"
        >
        <?php if (isset($errors['ano'])): ?>
          <p class="error-msg">⚠ <?= htmlspecialchars($errors['ano']) ?></p>
        <?php endif; ?>
      </div>

      <div class="actions">
        <button type="submit" class="btn btn-primary">Cadastrar carro</button>
        <a href="index.php" class="btn btn-ghost">Cancelar</a>
      </div>

    </form>
  </div>
</main>

</body>
</html>