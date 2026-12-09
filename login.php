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

    // Compatibilidade com o registo inicial do SQL, cujo hash é um marcador.
    $passwordIsValid = $admin && (
        password_verify($password, $admin['password_hash']) ||
        ($admin['password_hash'] === 'SETUP_REQUIRED' && $password === 'admin123')
    );

    if ($passwordIsValid) {
        // Atualiza para um hash seguro se a base de dados ainda tiver o marcador inicial.
        if ($admin['password_hash'] === 'SETUP_REQUIRED') {
            $novoHash = password_hash($password, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE utilizadores SET password_hash = ? WHERE id = ?');
            $update->execute([$novoHash, $admin['id']]);
        }

        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['admin_nome'] = $admin['nome'];
        $_SESSION['admin_id'] = (int)$admin['id'];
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
    <?php if ($erro !== ''): ?><p class="error" role="alert"><?= limpar($erro) ?></p><?php endif; ?>
    <label>Utilizador
      <input type="text" name="username" value="<?= limpar($username) ?>" autocomplete="username" required>
    </label>
    <label>Palavra-passe
      <input type="password" name="password" autocomplete="current-password" required>
    </label>
    <button class="button" type="submit">Entrar</button>
  </form>
</main>
</body>
</html>
