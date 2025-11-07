document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("modalExtintor");
  const btnOpen = document.getElementById("btnAgregar");
  const btnClose = document.getElementById("closeModal");
  const btnCancel = document.getElementById("cancelModal");

  if (btnOpen) {
    btnOpen.addEventListener("click", () => {
      modal.style.display = "block";
    });
  }

  if (btnClose) {
    btnClose.addEventListener("click", () => {
      modal.style.display = "none";
    });
  }

  if (btnCancel) {
    btnCancel.addEventListener("click", () => {
      modal.style.display = "none";
    });
  }

  window.onclick = function (event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  };
});
