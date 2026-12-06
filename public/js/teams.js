(() => {
  const page = document.querySelector("#teams-page");
  if (!page) return;

  const results = document.querySelector("#team-results");
  const count = document.querySelector("#teams-count");
  let teams = [];

  const card = (t) => `
    <article class="card member-card">
      <div class="member-top">
        <span class="avatar avatar-lg">${UI.initials(t.name)}</span>
        <div>
          <div class="member-name">${UI.escape(t.name)}</div>
          <div class="member-position">${UI.escape(t.location || "Localisation non renseignée")}</div>
        </div>
      </div>
      <div class="member-email">${UI.escape(t.description || "Aucune description")}</div>
      <div class="member-email">Chef : ${UI.escape(t.chef_name || "Non défini")} · ${t.members_count} membre(s)</div>
      <div class="member-foot">
        <a href="${Api.base}/members?team=${t.id}">Voir les membres</a>
        <span class="member-actions">
          <button class="icon-btn" data-edit="${t.id}" aria-label="Modifier ${UI.escape(t.name)}">${UI.icon("edit")}</button>
          <button class="icon-btn" data-delete="${t.id}" aria-label="Supprimer ${UI.escape(t.name)}">${UI.icon("trash")}</button>
        </span>
      </div>
    </article>`;

  async function load() {
    results.innerHTML = '<p class="muted" role="status">Chargement…</p>';
    try {
      const data = await Api.get("/api/teams");
      teams = data.teams;
      count.textContent = teams.length + " équipe(s)";
      results.innerHTML = teams.length
        ? teams.map(card).join("")
        : '<div class="empty-state"><h3>Aucune équipe</h3><p>Créez la première équipe.</p></div>';
    } catch (error) {
      count.textContent = "Chargement impossible";
      results.innerHTML = Notify.panel(error.message);
    }
  }

  function confirmDelete(team) {
    const body = `
      <p>Voulez-vous vraiment supprimer l'équipe ${UI.escape(team.name)} ? Cette action est irréversible.</p>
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
          await Api.delete("/api/teams/" + team.id);
          close();
          await load();
          UI.toast("Équipe supprimée.");
        } catch (error) {
          Forms.show(dialog, error);
          event.target.disabled = false;
        }
      };
    });
  }

  results.addEventListener("click", (event) => {
    const edit = event.target.closest("[data-edit]");
    const remove = event.target.closest("[data-delete]");
    if (edit) TeamForm.open(teams.find((t) => t.id == edit.dataset.edit), load);
    if (remove) confirmDelete(teams.find((t) => t.id == remove.dataset.delete));
    if (event.target.closest("[data-retry]")) load();
  });

  document.querySelector("#add-team").addEventListener("click", () => TeamForm.open(null, load));

  load();
})();
