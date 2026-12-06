<div class="page-intro">
  <div>
    <div class="eyebrow">MON COMPTE</div>
    <h1>Profil et paramètres</h1>
    <p>Gérez vos informations personnelles et votre mot de passe.</p>
  </div>
</div>

<div class="profile-grid">
  <section class="card profile-card">
    <h2>Informations personnelles</h2>
    <form id="profile-form" novalidate>
      <div class="form-grid">
        <div class="field">
          <label for="first_name">Prénom</label>
          <input id="first_name" name="first_name" required maxlength="100" value="<?= e($user['first_name']) ?>">
        </div>
        <div class="field">
          <label for="last_name">Nom</label>
          <input id="last_name" name="last_name" required maxlength="100" value="<?= e($user['last_name']) ?>">
        </div>
      </div>
      <p class="form-error" role="alert" hidden></p>
      <div class="panel-actions"><button class="btn btn-primary" type="submit">Enregistrer</button></div>
    </form>
    <dl class="readonly-list">
      <div><dt>Adresse e-mail</dt><dd><?= e($user['email']) ?></dd></div>
      <div><dt>Équipe</dt><dd><?= e($user['department_name'] ?? 'Administration') ?></dd></div>
      <div><dt>Poste</dt><dd><?= e($user['position'] ?? 'Administrateur') ?></dd></div>
      <div><dt>Rôle</dt><dd><?= e(roleLabel($user['role'])) ?></dd></div>
    </dl>
  </section>

  <section class="card profile-card">
    <h2>Mot de passe</h2>
    <form id="password-form" novalidate>
      <div class="field">
        <label for="current_password">Mot de passe actuel</label>
        <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
      </div>
      <div class="field">
        <label for="password">Nouveau mot de passe (8 caractères minimum)</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>
      </div>
      <div class="field">
        <label for="password_confirm">Confirmer le nouveau mot de passe</label>
        <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" required>
      </div>
      <p class="form-error" role="alert" hidden></p>
      <div class="panel-actions"><button class="btn btn-primary" type="submit">Changer le mot de passe</button></div>
    </form>
  </section>
</div>
