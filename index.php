<?php
require 'db.connection.php';

$sql = "SELECT * FROM veiculos";
$stmt = $pdo->query($sql);
$veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Veículos</title>
</head>
<body>

<h1>Lista de Veículos</h1>

<a href="veiculos.create.view.php">Cadastrar Novo</a>

<table border="1">
<tr>
<th>ID</th>
<th>Placa</th>
<th>Modelo</th>
<th>Ano</th>
<th>Ações</th>
</tr>
</thead>
        <tbody>
          <?php foreach ($veiculos as $veiculo): ?>
          <tr>
            <td class="td-id">#<?= htmlspecialchars($veiculo['id']) ?></td>
            <td class="td-title"><?= htmlspecialchars($veiculo['placa']) ?></td>
            <td><span class="badge"><?= htmlspecialchars($veiculo['modelo']) ?></span></td>
            <td class="td-price"> <?= number_format($veiculo['ano']) ?></td>
            <td class="td-actions">
              <a href="veiculos.edit.view.php?id=<?= $veiculo['id'] ?>" class="btn btn-edit">Editar</a>
              <a href="veiculos.delete.process.php?id=<?= $veiculo['id'] ?>"
                 class="btn btn-danger"
                 onclick="return confirm('Excluir <?= htmlspecialchars(addslashes($veiculo['modelo'])) ?>? Esta ação não pode ser desfeita.')">
                Excluir
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
  </div>
</main>

</body>
</html>

