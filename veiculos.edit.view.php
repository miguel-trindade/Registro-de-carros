<?php
session_start();
require 'db.connection.php';

// Valida id na URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare('SELECT * FROM veiculos WHERE :id = id');
$stmt->execute(['id' => $id]);
$automovel = $stmt->fetch();

if (!$automovel) {
    // id inexistente
    $_SESSION['flash'] = 'Veiculo não encontrado.';
    header('Location: index.php');
    exit;
}

// Erros e dados antigos do redirect anterior (se houver)
$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old']    ?? $automovel;   
unset($_SESSION['form_errors'], $_SESSION['form_old']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de veiculos — Editar veiculos</title>
  <form method="post" action="veiculos.edit.process.php">

      <!-- Campo oculto com o id -->
      <input type="hidden" name="id" value="<?= htmlspecialchars($automovel['id']) ?>">

      <div class="field">
        <label for="titulo">Placa</label>
        <input
          name="placa"
          value="<?= htmlspecialchars($automovel['placa']) ?>"
          class="<?= isset($errors['placa']) ? 'is-error' : '' ?>"
          autofocus
        >
        <?php if (isset($errors['placa'])): ?>
          <p class="error-msg">⚠ <?= htmlspecialchars($errors['placa']) ?></p>
        <?php endif; ?>
      </div>

      <div class="field">
        <label>Modelo</label>
        <input
          type="text"
          id="plataforma"
          name="modelo"
          maxlength="50"
          value="<?= htmlspecialchars($automovel['modelo']) ?>"
          class="<?= isset($errors['plataforma']) ? 'is-error' : '' ?>"
        >
        <?php if (isset($errors['plataforma'])): ?>
          <p class="error-msg">⚠ <?= htmlspecialchars($errors['plataforma']) ?></p>
        <?php endif; ?>
      </div>

      <div class="field">
        <label >Ano</label>
        <input
          name="ano"
          value="<?= htmlspecialchars($automovel['ano']) ?>"
          class="<?= isset($errors['ano']) ? 'is-error' : '' ?>"
        >
        
        <?php if (isset($errors['ano'])): ?>
          <p class="error-msg">⚠ <?= htmlspecialchars($errors['ano']) ?></p>
        <?php endif; ?>
      </div>

      <div class="actions">
        <button type="submit" class="btn btn-warning">Salvar Alterações</button>
        <a href="index.php" class="btn btn-ghost">Cancelar</a>
      </div>

    </form>