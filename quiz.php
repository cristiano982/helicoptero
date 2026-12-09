<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respostas = $_POST['resposta'] ?? [];
    if (!is_array($respostas)) {
        $respostas = [];
    }

    $perguntas = $pdo->query('SELECT id, resposta_correta FROM perguntas')->fetchAll();
    $pontuacao = 0;
    foreach ($perguntas as $pergunta) {
        $id = (string)$pergunta['id'];
        $resposta = isset($respostas[$id]) ? strtoupper(trim((string)$respostas[$id])) : '';
        if ($resposta === $pergunta['resposta_correta']) {
            $pontuacao++;
        }
    }

    $total = count($perguntas);
    $utilizadorId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $stmt = $pdo->prepare('INSERT INTO resultados (utilizador_id, pontuacao, total) VALUES (?, ?, ?)');
    $stmt->execute([$utilizadorId, $pontuacao, $total]);
    header('Location: resultado.php?pontuacao=' . urlencode((string)$pontuacao) . '&total=' . urlencode((string)$total));
    exit;
}

$perguntas = $pdo->query('SELECT * FROM perguntas ORDER BY id')->fetchAll();
?>
<!doctype html>
<html lang="pt">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Quiz dos Helicópteros</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="simple-header"><a class="logo" href="index.php">🚁 AeroQuiz</a><a href="index.php">Voltar ao início</a></header>
<main class="container quiz-page"><p class="eyebrow" style="text-align:center">Desafio aéreo</p><h1>Quiz dos Helicópteros</h1>
<?php if (!$perguntas): ?><p>Não existem perguntas disponíveis.</p><a class="button" href="index.php">Voltar</a>
<?php else: ?><form method="post">
<?php foreach ($perguntas as $indice => $pergunta): ?><fieldset class="question"><legend><?= $indice + 1 ?>. <?= limpar($pergunta['texto']) ?></legend>
<?php foreach (['A','B','C','D'] as $letra): $campo = 'opcao_' . strtolower($letra); ?><label><input type="radio" name="resposta[<?= (int)$pergunta['id'] ?>]" value="<?= $letra ?>" required> <?= $letra ?>) <?= limpar($pergunta[$campo]) ?></label><?php endforeach; ?>
</fieldset><?php endforeach; ?><button class="button" type="submit">Ver resultado</button></form><?php endif; ?>
</main></body></html>
