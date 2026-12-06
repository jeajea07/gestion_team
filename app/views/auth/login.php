<form class="login-form" data-api="/api/auth/login" novalidate>
  <div class="eyebrow">BIENVENUE</div>
  <h2>Connectez-vous</h2>
  <p class="muted">Accédez à votre espace de travail.</p>
  <div class="field">
    <label for="email">Adresse e-mail</label>
    <input id="email" name="email" type="email" autocomplete="username" required>
  </div>
  <div class="field">
    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
  </div>
  <p class="form-error" role="alert" hidden></p>
  <button class="btn btn-primary" type="submit">Se connecter</button>
  <p class="login-note">
    <a href="<?= e($base) ?>/forgot-password">Mot de passe oublié ?</a>
    <?php if ($registration): ?>
      · <a href="<?= e($base) ?>/register">Créer un compte</a>
    <?php endif; ?>
  </p>
</form>
