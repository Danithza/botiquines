document.addEventListener("DOMContentLoaded", () => {
  // ----- MODAL AGREGAR -----
  const modalAgregar = document.getElementById("modalExtintor");
  const btnOpen = document.getElementById("btnAgregar");
  const btnClose = document.getElementById("closeModal");
  const btnCancel = document.getElementById("cancelModal");

  if (btnOpen) btnOpen.addEventListener("click", () => modalAgregar.style.display = "block");
  [btnClose, btnCancel].forEach(btn => {
    if (btn) btn.addEventListener("click", () => modalAgregar.style.display = "none");
  });

  // ----- MODAL EDITAR -----
  const modalEditar = document.getElementById("modalEditarExtintor");
  const btnCloseEditar = document.getElementById("closeModalEditar");
  const btnCancelEditar = document.getElementById("cancelModalEditar");

  const botonesEditar = document.querySelectorAll(".btn-editar");
  botonesEditar.forEach(btn => {
    btn.addEventListener("click", () => {
      if (!modalEditar) return;

      // Rellenar los campos con los data-attributes
      document.getElementById("edit_id").value = btn.dataset.id;
      document.getElementById("edit_item").value = btn.dataset.item;
      document.getElementById("edit_ubicacion_id").value = btn.dataset.ubicacion_id;
      document.getElementById("edit_extintor_tipo_id").value = btn.dataset.extintor_tipo_id;
      document.getElementById("edit_fecha_recarga").value = btn.dataset.fecha_recarga;
      document.getElementById("edit_fecha_vencimiento").value = btn.dataset.fecha_vencimiento;
      document.getElementById("edit_estado").value = btn.dataset.estado;
      document.getElementById("edit_observaciones").value = btn.dataset.observaciones;

      modalEditar.style.display = "block";
    });
  });

  [btnCloseEditar, btnCancelEditar].forEach(btn => {
    if (btn) btn.addEventListener("click", () => modalEditar.style.display = "none");
  });

  // ----- Cerrar si clic fuera -----
  window.onclick = function (event) {
    if (event.target == modalAgregar) modalAgregar.style.display = "none";
    if (event.target == modalEditar) modalEditar.style.display = "none";
  };
});
