<!-- Modal para editar extintor -->
<div id="modalEditarExtintor" class="modal">
  <div class="modal-content">
    <span class="close" id="closeEditarModal">&times;</span>
    <h2>Editar Extintor - <?= ucfirst($categoria) ?></h2>

    <form id="formEditarExtintor" method="POST" action="../controllers/ExtintoresController.php">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id" id="edit_id">
      <input type="hidden" name="categoria" value="<?= $categoria ?>">

      <div class="form-group">
        <label>Item:</label>
        <input type="text" name="item" id="edit_item" required>
      </div>

      <div class="form-group">
        <label>Ubicación:</label>
        <select name="ubicacion_id" id="edit_ubicacion_id" required>
          <option value="">Seleccione...</option>
          <?php foreach ($ubicaciones as $u): ?>
            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Tipo Extintor:</label>
        <select name="extintor_tipo_id" id="edit_extintor_tipo_id" required>
          <option value="">Seleccione...</option>
          <?php foreach ($tipos as $t): ?>
            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Recargado:</label>
        <select name="recargado" id="edit_recargado">
          <option value="1">Sí</option>
          <option value="0">No</option>
        </select>
      </div>

      <div class="form-group">
        <label>Fecha Recarga:</label>
        <input type="date" name="fecha_recarga" id="edit_fecha_recarga" required>
      </div>

      <div class="form-group">
        <label>Fecha Vencimiento:</label>
        <input type="date" name="fecha_vencimiento" id="edit_fecha_vencimiento" required>
      </div>

      <div class="form-group">
        <label>Responsable (Correo):</label>
        <select name="responsable" id="edit_responsable">
          <option value="">Seleccione...</option>
          <?php foreach ($usuarios as $u): ?>
            <option value="<?= $u['correo'] ?>"><?= htmlspecialchars($u['correo']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Estado:</label>
        <select name="estado" id="edit_estado">
          <option value="ok">Ok</option>
          <option value="desconocido">Desconocido</option>
          <option value="Vencido">Vencido</option>
        </select>
      </div>

      <div class="form-group">
        <label>Observaciones:</label>
        <textarea name="observaciones" id="edit_observaciones"></textarea>
      </div>

      <div class="form-buttons">
        <button type="submit" class="btn-guardar">Guardar Cambios</button>
        <button type="button" class="btn-cancelar" id="cancelEditarModal">Cancelar</button>
      </div>
    </form>
  </div>
</div>
