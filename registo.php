<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$erro = '';
$nome = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmacao = $_POST['confirmacao'] ?? '';

    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
        $erro = 'O nome deve ter entre 2 e 100 caracteres.';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
        $erro = 'O utilizador deve ter 3 a 50 caracteres: letras, números, ponto, hífen ou underscore.';
    } elseif (strlen($password) < 6) {
        $erro = 'A palavra-passe deve ter pelo menos 6 caracteres.';
    } elseif ($password !== $confirmacao) {
        $erro = 'As palavras-passe não coincidem.';
    } else {
        $existe = $pdo->prepare('SELECT id FROM utilizadores WHERE username = ? LIMIT 1');
        $existe->execute([$username]);
        if ($existe->fetch()) {
            $erro = 'Esse nome de utilizador já está a ser usado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilizadores (nome, username, password_hash, papel) VALUES (?, ?, ?, 'aluno')");
            $stmt->execute([$nome, $username, $hash]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['user_name'] = $nome;
            $_SESSION['user_role'] = 'aluno';
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Criar conta — AeroQuiz</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-background">
<header class="simple-header"><a class="logo" href="index.php">🚁 AeroQuiz</a><a href="index.php">Início</a></header>
<main class="container login-page">
  <form class="login-card" method="post">
    <span class="eyebrow">Junta-te à tripulação</span>
    <h1>Criar conta</h1>
    <p>A conta guarda o teu nome nos resultados do quiz.</p>
    <?php if ($erro !== ''): ?><p class="error" role="alert"><?= limpar($erro) ?></p><?php endif; ?>
    <label>Nome
      <input type="text" name="nome" value="<?= limpar($nome) ?>" maxlength="100" autocomplete="name" required>
    </label>
    <label>Nome de utilizador
      <input type="text" name="username" value="<?= limpar($username) ?>" minlength="3" maxlength="50" autocomplete="username" required>
    </label>
    <label>Palavra-passe (mínimo 6 caracteres)
      <input type="password" name="password" minlength="6" autocomplete="new-password" required>
    </label>
    <label>Confirmar palavra-passe
      <input type="password" name="confirmacao" minlength="6" autocomplete="new-password" required>
    </label>
    <button class="button" type="submit">Criar conta</button>
    <p class="auth-note">Já tens conta? <a href="login.php">Iniciar sessão</a></p>
  </form>
</main>
</body>
</html>
