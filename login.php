<?php
require 'config.php';

if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: admin.php');
    exit;
}

$erro = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nome, password_hash FROM utilizadores WHERE username = ? AND papel = 'admin' LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    $passwordIsValid = $admin && password_verify($password, $admin['password_hash']);

    // Corrige automaticamente o hash placeholder/defeituoso da conta inicial do projeto.
    // Só a conta seed 