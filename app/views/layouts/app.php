<?php
$icons = [
    'my-tasks' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
    'team-tasks' => '<path d="M4 5h16v14H4zM8 9h8M8 13h5"/>',
    'members' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6"/>',
    'department' => '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h.01M15 10h.01M9 14h.01M15 14h.01"/>',
    'teams' => '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h.01M15 10h.01M9 14h.01M15 14h.01"/>',
    'roles' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z"/>',
];
$menus = [
    'admin' => ['teams' => 'Équipes', 'members' => 'Membres', 'roles' => 'Rôles et permissions'],
    'chef' => ['members' => 'Membres', 'department' => 'Mon département'],
    'membre' => ['members' => 'Membres', 'department' => 'Mon département'],
];
$links = $menus[$user['role']];
$userInitials = initials($user['name']);
$roleLabel = roleLabel($user['role']);
?>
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
  <link rel="stylesheet" href="<?= e($base) ?>/css/admin.css">
</head>
<body data-role="<?= e($user['role']) ?>">
  <a class="skip-link" href="#main">Aller au contenu</a>
  <div class="app-shell">
    <aside class="sidebar" id="sidebar" aria-label="Navigation principale">
      <div class="brand">
        <span class="brand-mark" aria-hidden="true">É</span>
        <span class="brand-name">Équipe<span class="brand-dot">.</span></span>
        <button class="icon-btn sidebar-collapse" id="collapse-sidebar" aria-label="Replier la barre latérale">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </button>
      </div>
      <div class="workspace-label">ESPACE DE TRAVAIL</div>
      <nav class="side-nav">
        <?php foreach ($links as $route => $label): ?>
          <a href="<?= e($base) ?>/<?= e($route) ?>" class="nav-link<?= $active === $route ? ' active' : '' ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><?= $icons[$route] ?></svg><span><?= e($label) ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
      <div class="sidebar-bottom">
        <a class="profile-mini" href="<?= e($base) ?>/profile">
          <span class="avatar avatar-sm"><?= e($userInitials) ?></span>
          <span class="profile-mini-copy"><strong><?= e($user['name']) ?></strong><small><?= e($roleLabel) ?></small></span>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </a>
      </div>
    </aside>

    <div class="mobile-topbar">
      <button class="icon-btn" id="open-menu" aria-label="Ouvrir le menu"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
      <span class="mobile-brand">Équipe<span class="brand-dot">.</span></span>
      <span class="avatar avatar-sm"><?= e($userInitials) ?></span>
    </div>
    <div class="sidebar-scrim" id="sidebar-scrim"></div>

    <main id="main" class="main-area" tabindex="-1">
      <header class="top-header">
        <div class="breadcrumb"><span>Entreprise</span><span class="crumb-separator">/</span><strong><?= e($title) ?></strong></div>
        <div class="header-actions">
          <span class="department-pill"><?= e($user['department_name'] ?? 'Administration') ?></span>
          <button class="icon-btn" id="logout-btn" title="Se déconnecter" aria-label="Se déconnecter">
            <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3M21 4v16"/></svg>
          </button>
        </div>
      </header>
      <div class="view-container" aria-live="polite">
        <?= $content ?>
      </div>
    </main>
  </div>
  <div id="modal-root"></div>
  <div id="toast-region" class="toast-region" aria-live="polite" aria-atomic="true"></div>
  <script src="<?= e($base) ?>/js/ui.js"></script>
  <script src="<?= e($base) ?>/js/api.js"></script>
  <script src="<?= e($base) ?>/js/shell.js"></script>
  <?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= e($base) ?>/js/<?= e($script) ?>"></script>
  <?php endforeach; ?>
</body>
</html>
