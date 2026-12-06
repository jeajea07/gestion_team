<?php $canEdit = in_array('team.update', $permissions, true); ?>
<section class="department-hero">
  <div class="eyebrow">VOTRE ÉQUIPE</div>
  <h1><?= e($team['name']) ?></h1>
  <p><?= e($team['description'] ?: 'Aucune description pour le moment.') ?></p>
  <?php if ($canEdit): ?>
    <button class="btn btn-secondary" id="edit-team" type="button" data-team="<?= e(json_encode($team)) ?>">Modifier l'équipe</button>
  <?php endif; ?>
</section>

<div class="info-grid">
  <article class="card info-card"><small>Responsable</small><strong><?= e($team['chef_name'] ?: 'Non défini') ?></strong></article>
  <article class="card info-card"><small>Localisation</small><strong><?= e($team['location'] ?: 'Non renseignée') ?></strong></article>
  <article class="card info-card"><small>Membres</small><strong><?= (int) $team['members_count'] ?></strong></article>
</div>

<div class="section-heading">
  <h2>Organisation de l'équipe</h2>
  <span class="section-count"><?= count($members) ?> membres</span>
</div>
<div class="team-list">
  <?php foreach ($members as $member): ?>
    <div class="team-person">
      <span class="avatar"><?= e(initials($member['name'])) ?></span>
      <div class="person-info">
        <strong><?= e($member['name']) ?></strong>
        <small><?= e($member['position']) ?></small>
      </div>
      <?php if ($member['role'] === 'chef'): ?><span class="priority medium">Chef</span><?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
