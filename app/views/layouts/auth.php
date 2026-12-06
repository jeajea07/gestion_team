<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="base" content="<?= e($base) ?>">
  <title><?= e($title) ?> — Équipe</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e($base) ?>/css/variables.css">
  <link rel="stylesheet" href="<?= e($base) ?>/css/base.css">
  <link rel="stylesheet" href="<?= e($base) ?>/css/layout.css">
  <link rel="stylesheet" href="<?= e($base) ?>/css/components.css">
  <link rel="stylesheet" href="<?= e($base) ?>/css/views.css">
  <link rel="stylesheet" href="<?= e($base) ?>/css/auth.css">
</head>
<body>
  <div class="login-screen">
    <section class="login-brand-panel">
      <div>
        <span class="brand-mark">É</span>
        <h1>Le travail d'équipe, en toute clarté.</h1>
        <p>Un espace simple pour organiser les missions, collaborer et faire avancer chaque département.</p>
      </div>
      <small>PLATEFORME DE GESTION INTERNE</small>
    </section>
    <section class="login-form-panel">
      <?= $content ?>
    </section>
  </div>
  <div id="toast-region" class="toast-region" aria-live="polite" aria-atomic="true"></div>
  <script src="<?= e($base) ?>/js/ui.js"></script>
  <script src="<?= e($base) ?>/js/api.js"></script>
  <script src="<?= e($base) ?>/js/auth.js"></script>
</body>
</html>
