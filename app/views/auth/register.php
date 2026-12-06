<form class="login-form" data-api="/api/auth/register" novalidate>
  <div class="eyebrow">NOUVEAU COMPTE</div>
  <h2>Créer un compte</h2>
  <p class="muted">Vous serez le chef de votre département et pourrez ajouter vos membres.</p>
  <div class="form-grid">
    <div class="field">
      <label for="first_name">Prénom</label>
      <input id="first_name" name="first_name" autocomplete="given-name" required maxlength="100">
    </div>
    <div class="field">
      <label for="last_name">Nom</label>
      <input id="last_name" name="last_name" autocomplete="family-name" required maxlength="100">
    </div>
  </div>
  <div class="field">
    <label for="department_id">Département</label>
    <select id="department_id" name="department_id" required>
      <option value="">Choisir un département</option>
      <?php foreach ($departments as $department): ?>
        <option value="<?= (int) $department['id'] ?>"><?= e($department['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (!$departments): ?>
      <span class="field-error">Tous les départements ont déjà un chef.</span>
    <?php endif; ?>
  </div>
  <div class="field">
    <label for="position_id">Poste</label>
    <select id="position_id" name="position_id" required>
      <option value="">Choisir un poste</option>
      <?php foreach ($positions as $position): ?>
        <option value="<?= (int) $position['id'] ?>"><?= e($position['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="field">
    <label for="email">Adresse e-mail</label>
    <input id="email" name="email" type="email" autocomplete="username" required>
  </div>
  <div class="field">
    <label for="password">Mot de passe (8 caractères minimum)</label>
    <input id="password" name="password" type="password" autocomplete="new-password" required>
  </div>
  <div class="field">
    <label for="password_confirm">Confirmer le mot de passe</label>
    <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" required>
  </div>
  <p class="form-error" role="alert" hidden></p>
  <button class="btn btn-primary" type="submit"<?= $departments ? '' : ' disabled' ?>>Créer mon compte</button>
  <p class="login-note"><a href="<?= e($base) ?>/login">J'ai déjà un compte</a></p>
</form>
