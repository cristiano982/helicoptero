<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respostas = $_POST['resposta'] ?? [];
    $perguntas = $pdo->query('SELECT id, resposta_correta FROM perguntas')->fetchAll();
    $pontuacao = 0;

    foreach ($perguntas as $pergunta) {
        $id = (string)$pergunta['id'];
        if (($respostas[$id] ?? '') === $pergunta['resposta_correta']) {
            $pontuacao++;
        }
    }

    $stmt = $pdo->prepare('INSERT INTO resultados (pontuacao, total) VALUES (?, ?)');
    $stmt->execute([$pontuacao, count($perguntas)]);

    header('Location: resultado.php?pontuacao=' . $pontuacao . '&total=' . count($perguntas));
    exit;
}

$perguntas = $pdo->query('SELECT * FROM perguntas')->fetchAll();
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quiz dos Helicópteros</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="simple-header">
  <a class="logo" href="index.php">🚁 AeroQuiz</a>
  <a href="index.php">Voltar ao início</a>
</header>
<main class="container quiz-page">
  <h1>Quiz dos Helicópteros</h1>
  <form method="post">
    <?php foreach ($perguntas as $indice => $pergunta): ?>
      <fieldset class="question">
        <legend><?= $indice + 1 ?>. <?= limpar($pergunta['texto']) ?></legend>
        <?php foreach (['A', 'B', 'C', 'D'] as $letra): ?>
          <?php $campo = 'opcao_' . strtolower($letra); ?>
          <label>
            <input type="radio" name="resposta[<?= (int)$pergunta['id'] ?>]" value="<?= $letra ?>" required>
            <?= $letra ?>) <?= limpar($pergunta[$campo]) ?>
          </label>
        <?php endforeach; ?>
      </fieldset>
    <?php endforeach; ?>
    <button class="button" type="submit">Ver resultado</button>
  </form>
</main>
</body>
</html>
