document.querySelector("#collapse-sidebar").onclick = () => document.body.classList.toggle("sidebar-collapsed");
document.querySelector("#open-menu").onclick = () => document.body.classList.add("menu-open");
document.querySelector("#sidebar-scrim").onclick = () => document.body.classList.remove("menu-open");

document.querySelector("#logout-btn").onclick = async () => {
  try {
    await Api.post("/api/auth/logout");
  } catch (error) {}
  location.href = Api.base + "/login";
};
