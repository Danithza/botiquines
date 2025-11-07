<!-- Modal para crear/editar extintor -->
<div id="modalExtintor" class="modal">
  <div class="modal-content">
    <span class="close" id="closeModal">&times;</span>
    <h2>Agregar Extintor - <?= ucfirst($categoria) ?></h2>

    <form id="formExtintor" method="POST" action="../controllers/ExtintoresController.php">
      <input type="hidden" name="action" value="create">
      <input type="hidden" name="categoria" value="<?= $categoria ?>">

      <div class="form-group">
        <label>Item:</label>
        <input type="text" name="item" required>
      </div>

      <div class="form-group">
        <label>Ubicación:</label>
        <select name="ubicacion_id" required>
          <option value="">Seleccione...</option>
          <?php foreach ($ubicaciones as $u): ?>
            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Tipo Extintor:</label>
        <select name="extintor_tipo_id" required>
          <option value="">Seleccione...</option>
          <?php foreach ($tipos as $t): ?>
            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Recargado:</label>
        <select name="recargado">
          <option value="1">Sí</option>
          <option value="0">No</option>
        </select>
      </div>

      <div class="form-group">
        <label>Fecha Recarga:</label>
        <input type="date" name="fecha_recarga" required>
      </div>

      <div class="form-group">
        <label>Fecha Vencimiento:</label>
        <input type="date" name="fecha_vencimiento" required>
      </div>

      <div class="form-group">
        <label>Responsable (Correo):</label>
        <select name="responsable">
          <option value="">Seleccione...</option>
          <?php foreach ($usuarios as $u): ?>
            <option value="<?= $u['correo'] ?>"><?= htmlspecialchars($u['correo']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Estado:</label>
        <select name="estado">
          <option value="ok">Ok</option>
          <option value="desconocido">Desconocido</option>
          <option value="Vencido">Vencido</option>
        </select>
      </div>

      <div class="form-group">
        <label>Observaciones:</label>
        <textarea name="observaciones"></textarea>
      </div>

      <div class="form-buttons">
        <button type="submit" class="btn-guardar">Guardar</button>
        <button type="button" class="btn-cancelar" id="cancelModal">Cancelar</button>
      </div>
    </form>
  </div>
</div>
