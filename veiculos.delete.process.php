<?php
session_start();
require 'db.connection.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}


$check = $pdo->prepare('DELETE FROM veiculos WHERE id = :id');
$check->execute(['id' => $id]);
$carro = $check->fetch();

if (!$carro) {
    $_SESSION['flash'] = 'Veiculo não encontrado para exclusão.';
    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare('DELETE FROM veiculos WHERE id = :id');
$stmt->execute([':id' => $id]);

$_SESSION['flash'] = "Veiculo \"{$modelo['modelo']}\" excluído com sucesso.";
header('Location: index.php');
exit;