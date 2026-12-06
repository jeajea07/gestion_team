(() => {
  const page = document.querySelector("#members-page");
  if (!page) return;

  const isAdmin = page.dataset.admin === "1";
  const canUpdate = page.dataset.canUpdate === "1";
  const canDelete = page.dataset.canDelete === "1";
  const myId = Number(page.dataset.me);
  const positions = JSON.parse(page.dataset.positions);
  const teams = JSON.parse(page.dataset.teams);
  const teamFilter = document.querySelector("#team-filter");
  const sortSelect = document.querySelector("#member-sort");
  const results = document.querySelector("#member-results");
  const search = document.querySelector("#member-search");
  const count = document.querySelector("#members-count");
  const pager = document.querySelector("#member-pager");
  const state = { page: 1 };
  let members = [];
  let timer;

  const actions = (m) => `
    <span class="member-actions">
      ${canUpdate ? `<button class="icon-btn" data-edit="${m.id}" aria-label="Modifier ${UI.escape(m.name)}">${UI.icon("edit")}</button>` : ""}
      ${canDelete && Number(m.id) !== myId ? `<button class="icon-btn" data-delete="${m.id}" aria-label="Supprimer ${UI.escape(m.name)}">${UI.icon("trash")}</button>` : ""}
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
        <span>${m.role === "chef" ? "Chef de département" : "Membre"}${isAdmin ? " · " + UI.escape(m.department_name) : ""}</span>
        ${canUpdate || canDelete ? actions(m) : ""}
      </div>
    </article>`;

  function readUrl() {
    const params = new URLSearchParams(location.search);
    search.value = params.get("q") || "";
    sortSelect.value = params.get("sort") || "team";
    if (!sortSelect.value) sortSelect.value = "team";
    if (teamFilter && params.get("team")) teamFilter.value = params.get("team");
    state.page = Number(params.get("page")) || 1;
  }

  function writeUrl() {
    const params = new URLSearchParams();
    if (search.value.trim()) params.set("q", search.value.trim());
    if (teamFilter && teamFilter.value !== "0") params.set("team", teamFilter.value);
    if (sortSelect.value !== "team") params.set("sort", sortSelect.value);
    if (state.page > 1) params.set("page", state.page);
    const query = params.toString();
    history.replaceState(null, "", location.pathname + (query ? "?" + query : ""));
  }

  async function load() {
    results.setAttribute("aria-busy", "true");
    results.innerHTML = '<p class="muted" role="status">Chargement…</p>';
    const query = new URLSearchParams({
      q: search.value.trim(),
      team: teamFilter ? teamFilter.value : 0,
      sort: sortSelect.value,
      page: state.page,
    });

    try {
      const data = await Api.get("/api/users?" + query);
      members = data.users;
      state.page = data.page;
      writeUrl();
      count.textContent = data.total + " collaborateur(s)";
      results.innerHTML = members.length
        ? members.map(card).join("")
        : `<div class="empty-state"><h3>${search.value.trim() ? "Aucun résultat" : "Aucun membre"}</h3><p>${search.value.trim() ? "Modifiez votre recherche." : "Cette équipe n'a pas encore de membre."}</p></div>`;
      Pager.render(pager, data.page, data.pages, (next) => {
        state.page = next;
        load();
      });
    } catch (error) {
      count.textContent = "Chargement impossible";
      results.innerHTML = Notify.panel(error.message);
      pager.innerHTML = "";
    }
    results.removeAttribute("aria-busy");
  }

  function showPassword(email, password) {
    const body = `
      <p>Transmettez ce mot de passe temporaire à ${UI.escape(email)} :</p>
      <strong class="temp-password">${UI.escape(password)}</strong>
      <p class="muted">Il ne sera plus affiché. La personne pourra le changer depuis son profil.</p>
      <div class="modal-footer"><button class="btn btn-primary" data-done>Terminé</button></div>`;
    UI.modal("Membre ajouté", body, (dialog, close) => {
      dialog.querySelector("[data-done]").onclick = close;
    });
  }

  function memberForm(member) {
    const body = `
      <form class="modal-form" novalidate>
        ${isAdmin && !member ? `
        <div class="field">
          <label>Équipe *</label>
          <select name="department_id" required>
            <option value="">Choisir une équipe</option>
            ${teams.map((t) => `<option value="${t.id}" ${teamFilter && String(t.id) === teamFilter.value ? "selected" : ""}>${UI.escape(t.name)}</option>`).join("")}
          </select>
        </div>` : ""}
        <div class="form-grid">
          <div class="field"><label>Prénom *</label><input name="first_name" required maxlength="100" value="${UI.escape(member?.first_name || "")}"></div>
          <div class="field"><label>Nom *</label><input name="last_name" required maxlength="100" value="${UI.escape(member?.last_name || "")}"></div>
        </div>
        <div class="field"><label>Adresse e-mail *</label><input name="email" type="email" required maxlength="150" value="${UI.escape(member?.email || "")}"></div>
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

  function reload() {
    state.page = 1;
    load();
  }

  search.addEventListener("input", () => {
    clearTimeout(timer);
    timer = setTimeout(reload, 300);
  });
  sortSelect.addEventListener("change", reload);
  if (teamFilter) teamFilter.addEventListener("change", reload);

  results.addEventListener("click", (event) => {
    const edit = event.target.closest("[data-edit]");
    const remove = event.target.closest("[data-delete]");
    if (edit) memberForm(members.find((m) => m.id == edit.dataset.edit));
    if (remove) confirmDelete(members.find((m) => m.id == remove.dataset.delete));
    if (event.target.closest("[data-retry]")) load();
  });

  document.querySelector("#add-member")?.addEventListener("click", () => memberForm());

  readUrl();
  load();
})();
