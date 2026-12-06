(() => {
  const page = document.querySelector("#roles-page");
  if (!page) return;

  const matrix = document.querySelector("#permission-matrix");
  const usersTable = document.querySelector("#role-users");
  const pager = document.querySelector("#role-pager");
  const saveButton = document.querySelector("#save-permissions");
  const state = { page: 1 };

  async function loadPermissions() {
    try {
      const data = await Api.get("/api/permissions");
      matrix.innerHTML = `
        <thead>
          <tr>
            <th>Permission</th>
            <th class="center">Chef de département</th>
            <th class="center">Membre</th>
          </tr>
        </thead>
        <tbody>
          ${data.catalog.map((p) => `
            <tr>
              <th scope="row">${UI.escape(p.label)}</th>
              ${["chef", "membre"].map((role) => `
                <td class="center">
                  <input type="checkbox" data-role="${role}" value="${p.code}"
                    aria-label="${UI.escape(p.label)} pour ${role}"
                    ${data.roles[role].includes(p.code) ? "checked" : ""}>
                </td>`).join("")}
            </tr>`).join("")}
        </tbody>`;
    } catch (error) {
      matrix.innerHTML = `<tbody><tr><td>${Notify.panel(error.message)}</td></tr></tbody>`;
    }
  }

  async function savePermissions() {
    saveButton.disabled = true;
    try {
      for (const role of ["chef", "membre"]) {
        const checked = [...matrix.querySelectorAll(`input[data-role="${role}"]:checked`)].map((i) => i.value);
        await Api.put("/api/permissions/" + role, { permissions: checked });
      }
      UI.toast("Permissions enregistrées.");
    } catch (error) {
      Notify.error(error.message);
    }
    saveButton.disabled = false;
  }

  async function loadUsers() {
    usersTable.innerHTML = '<tbody><tr><td class="muted">Chargement…</td></tr></tbody>';
    try {
      const data = await Api.get("/api/users?per_page=10&sort=team&page=" + state.page);
      state.page = data.page;
      usersTable.innerHTML = data.users.length
        ? `
        <thead>
          <tr><th>Nom</th><th>Équipe</th><th>Poste</th><th>Rôle</th></tr>
        </thead>
        <tbody>
          ${data.users.map((u) => `
            <tr>
              <td>${UI.escape(u.name)}</td>
              <td>${UI.escape(u.department_name)}</td>
              <td>${UI.escape(u.position)}</td>
              <td>
                <select data-user="${u.id}" aria-label="Rôle de ${UI.escape(u.name)}">
                  <option value="membre" ${u.role === "membre" ? "selected" : ""}>Membre</option>
                  <option value="chef" ${u.role === "chef" ? "selected" : ""}>Chef de département</option>
                </select>
              </td>
            </tr>`).join("")}
        </tbody>`
        : '<tbody><tr><td class="muted">Aucun utilisateur pour le moment.</td></tr></tbody>';
      Pager.render(pager, data.page, data.pages, (next) => {
        state.page = next;
        loadUsers();
      });
    } catch (error) {
      usersTable.innerHTML = `<tbody><tr><td>${Notify.panel(error.message)}</td></tr></tbody>`;
      pager.innerHTML = "";
    }
  }

  usersTable.addEventListener("change", async (event) => {
    const select = event.target.closest("select[data-user]");
    if (!select) return;
    select.disabled = true;
    try {
      const result = await Api.put("/api/users/" + select.dataset.user + "/role", { role: select.value });
      UI.toast(result.message);
    } catch (error) {
      Notify.error(error.message);
    }
    loadUsers();
  });

  page.addEventListener("click", (event) => {
    if (event.target.closest("[data-retry]")) {
      loadPermissions();
      loadUsers();
    }
  });

  saveButton.addEventListener("click", savePermissions);

  loadPermissions();
  loadUsers();
})();
