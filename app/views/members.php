<?php
$isAdmin = $user['role'] === 'admin';
$canCreate = in_array('member.create', $permissions, true);
$canUpdate = in_array('member.update', $permissions, true);
$canDelete = in_array('member.delete', $permissions, true);
?>
<div id="members-page"
     data-admin="<?= $isAdmin ? '1' : '0' ?>"
     data-can-update="<?= $canUpdate ? '1' : '0' ?>"
     data-can-delete="<?= $canDelete ? '1' : '0' ?>"
     data-me="<?= (int) $user['id'] ?>"
     data-positions="<?= e(json_encode($positions)) ?>"
     data-teams="<?= e(json_encode($teams)) ?>">
  <div class="page-intro">
    <div>
      <div class="eyebrow">VOTRE COLLECTIF</div>
      <h1>Membres de l'équipe</h1>
      <p id="members-count">Chargement…</p>
    </div>
    <?php if ($canCreate): ?>
      <div class="quick-actions">
        <button class="btn btn-primary" id="add-member" type="button">Ajouter un membre</button>
      </div>
    <?php endif; ?>
  </div>
  <div class="toolbar">
    <?php if ($isAdmin): ?>
      <select id="team-filter" class="team-select" aria-label="Filtrer par équipe">
        <option value="0">Toutes les équipes</option>
        <?php foreach ($teams as $team): ?>
          <option value="<?= (int) $team['id'] ?>"><?= e($team['name']) ?></option>
        <?php endforeach; ?>
      </select>
    <?php endif; ?>
    <select id="member-sort" class="team-select" aria-label="Trier la liste">
      <option value="team">Par équipe et rôle</option>
      <option value="name">Par nom</option>
      <option value="position">Par poste</option>
    </select>
    <div class="search-wrap">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
      <input id="member-search" class="search-field" placeholder="Rechercher un membre…" aria-label="Rechercher un membre">
    </div>
  </div>
  <div class="member-grid" id="member-results"></div>
  <div class="pager" id="member-pager"></div>
</div>
