<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Helicópteros — Quiz</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php require 'config.php'; ?>
<header class="hero">
  <nav class="nav">
    <a class="logo" href="index.php">🚁 AeroQuiz</a>
    <div>
      <a href="index.php">Início</a>
      <a href="quiz.php">Quiz</a>
      <a href="login.php">Admin</a>
    </div>
  </nav>
  <div class="hero-content">
    <p class="eyebrow">Aprende a voar no conhecimento</p>
    <h1>Descobre o mundo dos helicópteros</h1>
    <p>Tipos, funções e missões importantes organizadas numa base de dados.</p>
    <a class="button" href="quiz.php">Começar o quiz</a>
  </div>
</header>
<main class="container">
  <h2>Tipos de helicóptero</h2>
  <section class="cards">
    <?php foreach ($pdo->query('SELECT * FROM tipos_helicoptero') as $tipo): ?>
      <article class="card">
        <div class="card-icon">🚁</div>
        <h3><?= limpar($tipo['nome']) ?></h3>
        <p><?= limpar($tipo['descricao']) ?></p>
        <strong><?= limpar($tipo['funcao_principal']) ?></strong>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<footer>Projeto de HTML, CSS, PHP e SQL — Helicópteros</footer>
</body>
</html>
