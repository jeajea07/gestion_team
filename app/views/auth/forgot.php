<form class="login-form" data-api="/api/auth/forgot" novalidate>
  <div class="eyebrow">ASSISTANCE</div>
  <h2>Mot de passe oublié</h2>
  <p class="muted">Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>
  <div class="field">
    <label for="email">Adresse e-mail</label>
    <input id="email" name="email" type="email" autocomplete="username" required>
  </div>
  <p class="form-error" role="alert" hidden></p>
  <button class="btn btn-primary" type="submit">Envoyer le lien</button>
  <p class="login-note"><a href="<?= e($base) ?>/login">Retour à la connexion</a></p>
</form>
