<?php
require 'config.php';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = limpar($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM utilizadores WHERE username = ? AND papel = 'admin'");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_nome'] = $admin['nome'];
        header('Location: admin.php');
        exit;
    }

    $erro = 'Utilizador ou palavra-passe incorretos.';
}
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Administrativo</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="container login-page">
  <form class="login-card" method="post">
    <a class="logo" href="index.php">🚁 AeroQuiz</a>
    <h1>Painel administrativo</h1>
    <?php if ($erro): ?><p class="error"><?= limpar($erro) ?></p><?php endif; ?>
    <label>Utilizador
      <input type="text" name="username" required>
    </label>
    <label>Palavra-passe
      <input type="password" name="password" required>
    </label>
    <button class="button" type="submit">Entrar</button>
  </form>
</main>
</body>
</html>
