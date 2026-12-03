<?php
require 'config.php';
$pontuacao = max(0, (int)($_GET['pontuacao'] ?? 0));
$total = max(1, (int)($_GET['total'] ?? 1));
$percentagem = round(($pontuacao / $total) * 100);
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Resultado</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="container result-page">
  <div class="result-card">
    <div class="result-icon">🚁</div>
    <h1>Resultado do quiz</h1>
    <p class="score"><?= $pontuacao ?> / <?= $total ?></p>
    <p>Acertaste em <?= $percentagem ?>% das perguntas.</p>
    <a class="button" href="quiz.php">Tentar novamente</a>
    <a class="link-button" href="index.php">Voltar ao início</a>
  </div>
</main>
</body>
</html>
