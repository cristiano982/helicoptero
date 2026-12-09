<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . (($_SESSION['user_role'] ?? '') === 'admin' ? 'admin.php' : 'index.php'));
    exit;
}

$erro = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, nome, username, password_hash, papel FROM utilizadores WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $utilizador = $stmt->fetch();

    // Compatibilidade com o marcador da conta admin criado pelo database.sql.
    $passwordValida = $utilizador && (
        password_verify($password, $utilizador['password_hash']) ||
        ($utilizador['papel'] === 'admin' && $utilizador['password_hash'] === 'SETUP_REQUIRED' && $password === 'admin123')
    );

    if ($passwordValida) {
        if ($utilizador['password_hash'] === 'SETUP_REQUIRED') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE utilizadores SET password_hash = ? WHERE id = ?');
            $update->execute([$hash, $utilizador['id']]);
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$utilizador['id'];
        $_SESSION['user_name'] = $utilizador['nome'];
        $_SESSION['user_role'] = $utilizador['papel'];
        if ($utilizador['papel'] === 'admin') {
            $_SESSION['admin'] = true;
            $_SESSION['admin_nome'] = $utilizador['nome'];
            $_SESSION['admin_id'] = (int)$utilizador['id'];
            header('Location: admin.php');
        } else {
            header('Location: index.php');
        }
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
  <title>Entrar — AeroQuiz</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-background">
<header class="simple-header"><a class="logo" href="index.php">🚁 AeroQuiz</a><a href="index.php">Início</a></header>
<main class="container login-page">
  <form class="login-card" method="post">
    <span class="eyebrow">Bem-vindo a bordo</span>
    <h1>Iniciar sessão</h1>
    <p>Entra para jogar o quiz e guardar os teus resultados.</p>
    <?php if ($erro !== ''): ?><p class="error" role="alert"><?= limpar($erro) ?></p><?php endif; ?>
    <label>Utilizador
      <input type="text" name="username" value="<?= limpar($username) ?>" autocomplete="username" required>
    </label>
    <label>Palavra-passe
      <input type="password" name="password" autocomplete="current-password" required>
    </label>
    <button class="button" type="submit">Entrar</button>
    <p class="auth-note">Ainda não tens conta? <a href="registo.php">Criar conta gratuita</a></p>
    <p class="auth-note small">Administrador inicial: <strong>admin</strong> / <strong>admin123</strong></p>
  </form>
</main>
</body>
</html>
