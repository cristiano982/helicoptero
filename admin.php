<?php
require 'config.php';
exigirAdmin();

if (isset($_GET['sair'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'tipo') {
        $stmt = $pdo->prepare('INSERT INTO tipos_helicoptero (nome, descricao, funcao_principal) VALUES (?, ?, ?)');
        $stmt->execute([limpar($_POST['nome']), limpar($_POST['descricao']), limpar($_POST['funcao'])]);
    }

    if ($acao === 'apagar_tipo') {
        $stmt = $pdo->prepare('DELETE FROM tipos_helicoptero WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
    }

    if ($acao === 'pergunta') {
        $stmt = $pdo->prepare('INSERT INTO perguntas (texto, opcao_a, opcao_b, opcao_c, opcao_d, resposta_correta, tipo_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            limpar($_POST['texto']), limpar($_POST['a']), limpar($_POST['b']), limpar($_POST['c']), limpar($_POST['d']),
            limpar($_POST['correta']), (int)$_POST['tipo_id'] ?: null
        ]);
    }

    if ($acao === 'apagar_pergunta') {
        $stmt = $pdo->prepare('DELETE FROM perguntas WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
    }

    header('Location: admin.php');
    exit;
}

$tipos = $pdo->query('SELECT * FROM tipos_helicoptero')->fetchAll();
$perguntas = $pdo->query('SELECT p.*, t.nome AS tipo_nome FROM perguntas p LEFT JOIN tipos_helicoptero t ON t.id = p.tipo_id')->fetchAll();
$resultados = $pdo->query('SELECT * FROM resultados ORDER BY realizado_em DESC LIMIT 20')->fetchAll();
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Painel Administrativo</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="simple-header">
  <a class="logo" href="index.php">🚁 AeroQuiz Admin</a>
  <a href="admin.php?sair=1">Sair</a>
</header>
<main class="container admin-page">
  <h1>Painel Administrativo</h1>

  <section class="admin-grid">
    <article class="admin-card">
      <h2>Novo tipo de helicóptero</h2>
      <form method="post">
        <input type="hidden" name="acao" value="tipo">
        <input name="nome" placeholder="Nome" required>
        <textarea name="descricao" placeholder="Descrição" required></textarea>
        <input name="funcao" placeholder="Função principal" required>
        <button class="button" type="submit">Adicionar tipo</button>
      </form>
    </article>

    <article class="admin-card">
      <h2>Nova pergunta</h2>
      <form method="post">
        <input type="hidden" name="acao" value="pergunta">
        <input name="texto" placeholder="Pergunta" required>
        <input name="a" placeholder="Opção A" required>
        <input name="b" placeholder="Opção B" required>
        <input name="c" placeholder="Opção C" required>
        <input name="d" placeholder="Opção D" required>
        <select name="correta" required>
          <option value="A">Resposta correta: A</option><option value="B">Resposta correta: B</option>
          <option value="C">Resposta correta: C</option><option value="D">Resposta correta: D</option>
        </select>
        <select name="tipo_id"><option value="">Sem tipo associado</option>
          <?php foreach ($tipos as $tipo): ?><option value="<?= $tipo['id'] ?>"><?= limpar($tipo['nome']) ?></option><?php endforeach; ?>
        </select>
        <button class="button" type="submit">Adicionar pergunta</button>
      </form>
    </article>
  </section>

  <section class="admin-card">
    <h2>Tipos registados</h2>
    <table><thead><tr><th>Nome</th><th>Função</th><th>Ações</th></tr></thead><tbody>
    <?php foreach ($tipos as $tipo): ?><tr><td><?= limpar($tipo['nome']) ?></td><td><?= limpar($tipo['funcao_principal']) ?></td><td>
      <form method="post" onsubmit="return confirm('Apagar este tipo?')"><input type="hidden" name="acao" value="apagar_tipo"><input type="hidden" name="id" value="<?= $tipo['id'] ?>"><button class="danger">Apagar</button></form>
    </td></tr><?php endforeach; ?></tbody></table>
  </section>

  <section class="admin-card">
    <h2>Perguntas registadas</h2>
    <table><thead><tr><th>Pergunta</th><th>Tipo</th><th>Ações</th></tr></thead><tbody>
    <?php foreach ($perguntas as $pergunta): ?><tr><td><?= limpar($pergunta['texto']) ?></td><td><?= limpar($pergunta['tipo_nome'] ?? '—') ?></td><td>
      <form method="post" onsubmit="return confirm('Apagar esta pergunta?')"><input type="hidden" name="acao" value="apagar_pergunta"><input type="hidden" name="id" value="<?= $pergunta['id'] ?>"><button class="danger">Apagar</button></form>
    </td></tr><?php endforeach; ?></tbody></table>
  </section>

  <section class="admin-card">
    <h2>Últimos resultados</h2>
    <table><thead><tr><th>Pontuação</th><th>Total</th><th>Data</th></tr></thead><tbody>
    <?php foreach ($resultados as $resultado): ?><tr><td><?= $resultado['pontuacao'] ?></td><td><?= $resultado['total'] ?></td><td><?= $resultado['realizado_em'] ?></td></tr><?php endforeach; ?></tbody></table>
  </section>
</main>
</body>
</html>
