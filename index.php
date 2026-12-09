<?php
require 'config.php';
$tipos = $pdo->query('SELECT * FROM tipos_helicoptero ORDER BY id')->fetchAll();
$nomeSessao = $_SESSION['user_name'] ?? null;
?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Aprende sobre helicópteros e testa os teus conhecimentos no AeroQuiz.">
  <title>AeroQuiz — Explora o mundo dos helicópteros</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="hero">
  <nav class="nav">
    <a class="logo" href="index.php">🚁 AeroQuiz</a>
    <div class="nav-links">
      <a href="#tipos">Aeronaves</a><a href="quiz.php">Quiz</a>
      <?php if ($nomeSessao): ?>
        <span class="welcome">Olá, <?= limpar($nomeSessao) ?></span>
        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?><a href="admin.php">Painel</a><?php endif; ?>
        <a class="nav-login" href="logout.php">Sair</a>
      <?php else: ?>
        <a href="login.php">Entrar</a><a class="nav-login" href="registo.php">Criar conta</a>
      <?php endif; ?>
    </div>
  </nav>
  <div class="hero-content">
    <p class="eyebrow">Conhecimento em altitude</p>
    <h1>O céu não é o limite.</h1>
    <p>Explora diferentes helicópteros, descobre para que servem e põe os teus conhecimentos à prova.</p>
    <div class="hero-actions"><a class="button" href="quiz.php">Fazer o quiz <span aria-hidden="true">→</span></a><a class="text-link" href="#tipos">Explorar aeronaves ↓</a></div>
  </div>
  <div class="hero-caption"><span class="caption-dot"></span> Conhece as máquinas que fazem do céu uma estrada</div>
</header>
<main>
  <section class="intro container">
    <div><p class="eyebrow">Asas rotativas</p><h2>Uma aeronave, muitas missões.</h2></div>
    <p>Os helicópteros conseguem levantar voo e aterrar na vertical. Essa capacidade torna-os essenciais em missões onde outros meios não conseguem chegar.</p>
  </section>
  <section class="fleet-section" id="tipos">
    <div class="container">
      <div class="section-heading"><div><p class="eyebrow">A frota</p><h2>Conhece os helicópteros</h2></div><a href="quiz.php" class="text-link dark-link">Testa o que aprendeste →</a></div>
      <div class="cards">
        <?php
        $imagens = [
          'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=900&q=85',
          'https://images.unsplash.com/photo-1540962351504-03099e0a754b?auto=format&fit=crop&w=900&q=85',
          'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=900&q=85',
          'https://images.unsplash.com/photo-1474302770737-173ee21bab63?auto=format&fit=crop&w=900&q=85',
          'https://images.unsplash.com/photo-1506947411487-a56738267384?auto=format&fit=crop&w=900&q=85'
        ];
        foreach ($tipos as $indice => $tipo): ?>
          <article class="card">
            <div class="card-image"><img src="<?= limpar($imagens[$indice % count($imagens)]) ?>" alt="Helicóptero — <?= limpar($tipo['nome']) ?>" loading="lazy"><span class="card-number">0<?= $indice + 1 ?></span></div>
            <div class="card-body"><p class="card-kicker">Tipo de aeronave</p><h3><?= limpar($tipo['nome']) ?></h3><p><?= limpar($tipo['descricao']) ?></p><div class="mission"><span>MISSÃO PRINCIPAL</span><strong><?= limpar($tipo['funcao_principal']) ?></strong></div></div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <section class="quiz-banner container">
    <div class="banner-copy"><p class="eyebrow">Pronto para descolar?</p><h2>Quantas perguntas consegues acertar?</h2><p>Faz o quiz e descobre se és um verdadeiro especialista em helicópteros.</p><a class="button" href="quiz.php">Começar desafio <span aria-hidden="true">→</span></a></div>
    <div class="banner-art" role="img" aria-label="Helicóptero em voo sobre as montanhas"><span>🚁</span></div>
  </section>
</main>
<footer><a class="logo" href="index.php">🚁 AeroQuiz</a><span>Projeto escolar de multimédia · HTML, CSS, PHP e SQL</span><a href="login.php">Acesso administrador</a></footer>
</body>
</html>
