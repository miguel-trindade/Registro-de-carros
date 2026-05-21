<?php
session_start();
require 'db.connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}


$check = $pdo->prepare('SELECT id FROM veiculos WHERE id = :id LIMIT 1');
$check->execute([':id' => $id]);
if (!$check->fetch()) {
    $_SESSION['flash'] = 'Veiculo não encontrado para edição.';
    header('Location: index.php');
    exit;
}


$placa     = trim($_POST['placa']     ?? '');
$modelo = trim($_POST['modelo'] ?? '');
$ano   = trim($_POST['ano']      ?? '');

$errors = [];


if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['placa' => $placa, 'modelo' => $modelo, 'ano' => $ano];
    header("Location: veiculos.edit.view.php?id=$id");
    exit;
}


$stmt = $pdo->prepare('UPDATE veiculos SET placa = :placa, modelo = :modelo, ano = :ano WHERE id = :id');
$stmt->execute([
    ':placa'     => $placa,
    ':modelo' => $modelo,
    ':ano'      => $ano,
    ':id'         => $id,
]);

$_SESSION['flash'] = "Veiculo \"$modelo\" atualizado com sucesso!";
header('Location: index.php');
exit;