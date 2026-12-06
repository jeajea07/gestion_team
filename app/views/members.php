<div id="members-page" data-chef="<?= $user['role'] === 'chef' ? '1' : '0' ?>" data-me="<?= (int) $user['id'] ?>" data-positions="<?= e(json_encode($positions)) ?>">
  <div class="page-intro">
    <div>
      <div class="eyebrow">VOTRE COLLECTIF</div>
      <h1>Membres de l'équipe</h1>
      <p id="members-count">Chargement…</p>
    </div>
    <?php if ($user['role'] === 'chef'): ?>
      <div class="quick-actions">
        <button class="btn btn-primary" id="add-member" type="button">Ajouter un membre</button>
      </div>
    <?php endif; ?>
  </div>
  <div class="toolbar">
    <div class="search-wrap">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
      <input id="member-search" class="search-field" placeholder="Rechercher un membre…" aria-label="Rechercher un membre">
    </div>
  </div>
  <div class="member-grid" id="member-results"></div>
</div>
