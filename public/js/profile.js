(() => {
  const profileForm = document.querySelector("#profile-form");
  const passwordForm = document.querySelector("#password-form");
  if (!profileForm) return;

  function bind(form, url, onDone) {
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      Forms.clear(form);
      const button = form.querySelector("[type=submit]");
      button.disabled = true;

      try {
        const result = await Api.put(url, Object.fromEntries(new FormData(form)));
        UI.toast(result.message);
        onDone(result);
      } catch (error) {
        Forms.show(form, error);
      }
      button.disabled = false;
    });
  }

  bind(profileForm, "/api/profile", () => location.reload());
  bind(passwordForm, "/api/profile/password", () => passwordForm.reset());
})();
