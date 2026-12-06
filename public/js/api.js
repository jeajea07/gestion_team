const Api = {
  base: document.querySelector('meta[name="base"]').content,

  async request(method, url, body) {
    let response;
    try {
      response = await fetch(Api.base + url, {
        method,
        headers: { "Content-Type": "application/json" },
        body: body ? JSON.stringify(body) : undefined,
      });
    } catch (error) {
      throw { message: "Connexion impossible. Vérifiez votre réseau.", errors: {} };
    }

    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      if (response.status === 401 && url !== "/api/auth/login") {
        location.href = Api.base + "/login";
      }
      throw { message: data.message || "Une erreur est survenue.", errors: data.errors || {} };
    }
    return data;
  },

  get: (url) => Api.request("GET", url),
  post: (url, body) => Api.request("POST", url, body || {}),
  put: (url, body) => Api.request("PUT", url, body || {}),
  delete: (url) => Api.request("DELETE", url),
};

const Forms = {
  clear(form) {
    form.querySelectorAll(".field-error").forEach((el) => el.remove());
    const box = form.querySelector(".form-error");
    if (box) {
      box.hidden = true;
      box.textContent = "";
    }
  },

  show(form, error) {
    Object.entries(error.errors || {}).forEach(([name, message]) => {
      const input = form.querySelector(`[name="${name}"]`);
      if (!input) return;
      const span = document.createElement("span");
      span.className = "field-error";
      span.textContent = message;
      input.closest(".field").append(span);
    });
    const box = form.querySelector(".form-error");
    if (box) {
      box.textContent = error.message;
      box.hidden = false;
    }
  },
};
