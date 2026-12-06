document.querySelectorAll("form[data-api]").forEach((form) => {
  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    Forms.clear(form);

    const button = form.querySelector("[type=submit]");
    button.disabled = true;
    let redirecting = false;

    try {
      const result = await Api.post(form.dataset.api, Object.fromEntries(new FormData(form)));
      if (result.message) UI.toast(result.message);
      if (result.redirect) {
        redirecting = true;
        setTimeout(() => {
          location.href = Api.base + result.redirect;
        }, result.message ? 1200 : 0);
      } else {
        form.reset();
      }
    } catch (error) {
      Forms.show(form, error);
    }

    if (!redirecting) button.disabled = false;
  });
});
