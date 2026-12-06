(() => {
  const page = document.querySelector("#members-page");
  if (!page) return;

  const isChef = page.dataset.chef === "1";
  const myId = Number(page.dataset.me);
  const positions = JSON.parse(page.dataset.positions);
  const results = document.querySelector("#member-results");
  const search = document.querySelector("#member-search");
  const count = document.querySelector("#members-count");
  let members = [];
  let timer;

  const actions = (m) => `
    <span class="member-actions">
      <button class="icon-btn" data-edit="${m.id}" aria-label="Modifier ${UI.escape(m.name)}">${UI.icon("edit")}</button>
      ${Number(m.id) !== myId ? `<button class="icon-btn" data-delete="${m.id}" aria-label="Supprimer ${UI.escape(m.name)}">${UI.icon("trash")}</button>` : ""}
    </span>`;

  const card = (m) => `
    <article class="card member-card">
      <div class="member-top">
        <span class="avatar avatar-lg">${UI.initials(m.name)}</span>
        <div>
          <div class="member-name">${UI.escape(m.name)}</div>
          <div class="member-position">${UI.escape(m.position)}</div>
        </div>
      </div>
      <div class="member-email">${UI.escape(m.email)}</div>
      <div class="member-foot">
        <span>${m.role === "chef" ? "Chef de département" : "Membre"}</span>
        ${isChef ? actions(m) : ""}
      </div>
    </article>`;

  async function load() {
    try {
      const data = await Api.get("/api/users?q=" + encodeURIComponent(search.value.trim()));
      members = data.users;
      count.textContent = members.length + " collaborateur(s)";
      results.innerHTML = members.length
        ? members.map(card).join("")
        : '<div class="empty-state"><h3>Aucun membre trouvé</h3><p>Modifiez votre recherche.</p></div>';
    } catch (error) {
      UI.toast(error.message);
    }
  }

  function showPassword(email, password) {
    const body = `
      <p>Transmettez ce mot de passe temporaire à ${UI.escape(email)} :</p>
      <strong class="temp-password">${UI.escape(password)}</strong>
      <p class="muted">Il ne sera plus affiché.</p>
      <div class="modal-footer"><button class="btn btn-primary" data-done>Terminé</button></div>`;
    UI.modal("Membre ajouté", body, (dialog, close) => {
      dialog.querySelector("[data-done]").onclick = close;
    });
  }

  function memberForm(member) {
    const body = `
      <form class="modal-form" novalidate>
        <div class="form-grid">
          <div class="field"><label>Prénom *</label><input name="first_name" required value="${UI.escape(member?.first_name || "")}"></div>
          <div class="field"><label>Nom *</label><input name="last_name" required value="${UI.escape(member?.last_name || "")}"></div>
        </div>
        <div class="field"><label>Adresse e-mail *</label><input name="email" type="email" required value="${UI.escape(member?.email || "")}"></div>
        <div class="field">
          <label>Poste *</label>
          <select name="position_id" required>
            <option value="">Choisir un poste</option>
            ${positions.map((p) => `<option value="${p.id}" ${String(p.id) === String(member?.position_id) ? "selected" : ""}>${UI.escape(p.name)}</option>`).join("")}
          </select>
        </div>
        <p class="form-error" role="alert" hidden></p>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-cancel>Annuler</button>
          <button type="submit" class="btn btn-primary">${member ? "Enregistrer" : "Ajouter le membre"}</button>
        </div>
      </form>`;

    UI.modal(member ? "Modifier le membre" : "Ajouter un membre", body, (dialog, close) => {
      const form = dialog.querySelector("form");
      dialog.querySelector("[data-cancel]").onclick = close;

      form.onsubmit = async (event) => {
        event.preventDefault();
        Forms.clear(form);
        const button = form.querySelector("[type=submit]");
        button.disabled = true;

        try {
          const data = Object.fromEntries(new FormData(form));
          const result = member
            ? await Api.put("/api/users/" + member.id, data)
            : await Api.post("/api/users", data);
          close();
          await load();
          if (result.temporaryPassword) {
            showPassword(result.user.email, result.temporaryPassword);
          } else {
            UI.toast("Membre modifié.");
          }
        } catch (error) {
          Forms.show(form, error);
          button.disabled = false;
        }
      };
    });
  }

  function confirmDelete(member) {
    const body = `
      <p>Voulez-vous vraiment supprimer ${UI.escape(member.name)} ? Cette action est irréversible.</p>
      <p class="form-error" role="alert" hidden></p>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-cancel>Annuler</button>
        <button class="btn btn-danger" data-confirm>Supprimer</button>
      </div>`;

    UI.modal("Confirmer la suppression", body, (dialog, close) => {
      dialog.querySelector("[data-cancel]").onclick = close;
      dialog.querySelector("[data-confirm]").onclick = async (event) => {
        event.target.disabled = true;
        try {
          await Api.delete("/api/users/" + member.id);
          close();
          await load();
          UI.toast("Membre supprimé.");
        } catch (error) {
          Forms.show(dialog, error);
          event.target.disabled = false;
        }
      };
    });
  }

  search.addEventListener("input", () => {
    clearTimeout(timer);
    timer = setTimeout(load, 300);
  });

  results.addEventListener("click", (event) => {
    const edit = event.target.closest("[data-edit]");
    const remove = event.target.closest("[data-delete]");
    if (edit) memberForm(members.find((m) => m.id == edit.dataset.edit));
    if (remove) confirmDelete(members.find((m) => m.id == remove.dataset.delete));
  });

  document.querySelector("#add-member")?.addEventListener("click", () => memberForm());

  load();
})();
