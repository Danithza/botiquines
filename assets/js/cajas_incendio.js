const modal = document.getElementById('modalCaja');
const btnAgregar = document.getElementById('btnAgregar');
const spanClose = document.querySelector('.close');
const form = document.getElementById('formCaja');

btnAgregar.onclick = () => {
  form.reset();
  document.getElementById('modalTitle').textContent = 'Agregar Caja';
  document.getElementById('formAction').value = 'store';
  modal.style.display = 'block';
};

spanClose.onclick = () => (modal.style.display = 'none');
window.onclick = e => { if (e.target === modal) modal.style.display = 'none'; };

document.querySelectorAll('.btn-editar').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('cajaId').value = btn.dataset.id;
    document.getElementById('item').value = btn.dataset.item;
    document.getElementById('ubicacion_id').value = btn.dataset.ubicacion_id;
    document.getElementById('mangueras').value = btn.dataset.mangueras;
    document.getElementById('hacha_pico').value = btn.dataset.hacha_pico;
    document.getElementById('llaves').value = btn.dataset.llaves;
    document.getElementById('vidrios').value = btn.dataset.vidrios;
    document.getElementById('piton').value = btn.dataset.piton;
    document.getElementById('observaciones').value = btn.dataset.observaciones;

    document.getElementById('modalTitle').textContent = 'Editar Caja';
    document.getElementById('formAction').value = 'update';
    modal.style.display = 'block';
  });
});
