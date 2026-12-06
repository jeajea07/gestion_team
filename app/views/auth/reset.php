<form class="login-form" data-api="/api/auth/reset" novalidate>
  <div class="eyebrow">SÉCURITÉ</div>
  <h2>Nouveau mot de passe</h2>
  <p class="muted">Choisissez un nouveau mot de passe pour votre compte.</p>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <div class="field">
    <label for="password">Nouveau mot de passe (8 caractères minimum)</label>
    <input id="password" name="password" type="password" autocomplete="new-password" required>
  </div>
  <div class="field">
    <label for="password_confirm">Confirmer le mot de passe</label>
    <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" required>
  </div>
  <p class="form-error" role="alert" hidden></p>
  <button class="btn btn-primary" type="submit">Enregistrer</button>
  <p class="login-note"><a href="<?= e($base) ?>/login">Retour à la connexion</a></p>
</form>
