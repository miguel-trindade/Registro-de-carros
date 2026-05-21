<?php
session_start();
require 'db.connection.php';
require 'veiculos.create.view.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$placa     = trim($_POST['placa']    ?? '');
$modelo = trim($_POST['modelo'] ?? '');
$ano   = trim($_POST['ano']     ?? '');

$errors = [];



if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['placa' => $placa, 'modelo' => $modelo, 'ano' => $ano];
    header('Location: veiculos.create.view.php');
    exit;
}


$stmt = $pdo->prepare('INSERT INTO veiculos (placa, modelo, ano) VALUES (:placa, :modelo, :ano)');
$stmt->execute([
    ':placa'     => $placa,
    ':modelo' => $modelo,
    ':ano'      => $ano,
]);

$_SESSION['flash'] = "Veiculo \"$modelo\" cadastrado com sucesso!";
header('Location: index.php');
exit;