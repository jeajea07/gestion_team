const TeamForm = {
  open(team, onSaved) {
    const body = `
      <form class="modal-form" novalidate>
        <div class="field"><label>Nom de l'équipe *</label><input name="name" required maxlength="100" value="${UI.escape(team?.name || "")}"></div>
        <div class="field"><label>Localisation</label><input name="location" maxlength="100" value="${UI.escape(team?.location || "")}"></div>
        <div class="field"><label>Description</label><textarea name="description">${UI.escape(team?.description || "")}</textarea></div>
        <p class="form-error" role="alert" hidden></p>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-cancel>Annuler</button>
          <button type="submit" class="btn btn-primary">${team ? "Enregistrer" : "Créer l'équipe"}</button>
        </div>
      </form>`;

    UI.modal(team ? "Modifier l'équipe" : "Créer une équipe", body, (dialog, close) => {
      const form = dialog.querySelector("form");
      dialog.querySelector("[data-cancel]").onclick = close;

      form.onsubmit = async (event) => {
        event.preventDefault();
        Forms.clear(form);
        const button = form.querySelector("[type=submit]");
        button.disabled = true;

        try {
          const data = Object.fromEntries(new FormData(form));
          const result = team
            ? await Api.put("/api/teams/" + team.id, data)
            : await Api.post("/api/teams", data);
          close();
          UI.toast(team ? "Équipe mise à jour." : "Équipe créée.");
          onSaved(result.team);
        } catch (error) {
          Forms.show(form, error);
          button.disabled = false;
        }
      };
    });
  },
};
