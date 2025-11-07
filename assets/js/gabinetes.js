// Modal funcionalidad
const modal = document.getElementById('modalGabinete');
const btnAgregar = document.getElementById('btnAgregar');
const spanClose = document.querySelector('.close');
const form = document.getElementById('formGabinete');
const modalTitle = document.getElementById('modalTitle');

// Abrir modal para agregar
btnAgregar.onclick = () => {
  if (!form) return;
  form.reset();
  document.getElementById('formAction').value = 'store';
  document.getElementById('gabineteId').value = '';
  modalTitle.textContent = 'Agregar Gabinete';
  modal.style.display = 'block';
};

// Cerrar modal
spanClose.onclick = () => { modal.style.display = 'none'; };
window.onclick = (e) => { if (e.target === modal) modal.style.display = 'none'; };

// Cargar datos en modal para editar
document.querySelectorAll('.btn-editar').forEach(btn => {
  btn.addEventListener('click', () => {
    // Evitar errores si algún campo no existe
    const setValue = (id, value) => {
      const el = document.getElementById(id);
      if (el) el.value = value ?? '';
    };

    setValue('gabineteId', btn.dataset.id);
    setValue('item', btn.dataset.item);
    setValue('ubicacion_id', btn.dataset.ubicacion_id);
    setValue('extintor_tipo_id', btn.dataset.extintor_tipo_id);
    setValue('recargado', btn.dataset.recargado);
    setValue('fecha_vencimiento', btn.dataset.fecha_vencimiento);
    setValue('estado', btn.dataset.estado);
    setValue('empresa', btn.dataset.empresa);
    setValue('observaciones', btn.dataset.observaciones);
    setValue('formAction', 'update');

    if (modalTitle) modalTitle.textContent = 'Editar Gabinete';
    modal.style.display = 'block';
  });
});
