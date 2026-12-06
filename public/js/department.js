(() => {
  const button = document.querySelector("#edit-team");
  if (!button) return;

  button.addEventListener("click", () => {
    TeamForm.open(JSON.parse(button.dataset.team), () => location.reload());
  });
})();
