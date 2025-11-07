<?php
include __DIR__ . '/../components/navbar.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/CajasController.php';

$controller = new CajasController($pdo);
$cajas = $controller->index();
$ubicaciones = $pdo->query("SELECT id, nombre FROM ubicaciones WHERE categoria='cajas_contra_incendio' OR categoria='incendio'")->fetchAll(PDO::FETCH_ASSOC);

// Opciones fijas
$opciones_mangueras = ['NO', 'BUENA', 'ENCHAQUETADA BUENA'];
$opciones_otros = ['NO', 'BUENA'];
$opciones_vidrios = ['NO', 'TEMPLADO'];
$opciones_piton = ['NO', 'BRONCE'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cajas Contra Incendio</title>
  <link rel="stylesheet" href="../assets/css/gabinete.css">
</head>
<body>
  <div class="container">
    <h1>Elementos en Cajas Contra Incendio</h1>
    <button id="btnAgregar" class="btn-guardar">➕ Agregar Caja</button>

    <!-- Modal -->
    <div id="modalCaja" class="modal">
      <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle">Agregar Caja</h2>

        <form id="formCaja" method="POST" action="../controllers/CajasController.php">
          <input type="hidden" name="id" id="cajaId">
          <input type="hidden" name="action" id="formAction" value="store">

          <label>Item:</label>
          <input type="text" name="item" id="item" required>

          <label>Ubicación:</label>
          <select name="ubicacion_id" id="ubicacion_id" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach ($ubicaciones as $u): ?>
              <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nombre']) ?></option>
            <?php endforeach; ?>
          </select>

          <label>Mangueras:</label>
          <input list="manguerasList" name="mangueras" id="mangueras">
          <datalist id="manguerasList">
            <?php foreach ($opciones_mangueras as $o): ?><option value="<?= $o ?>"><?php endforeach; ?>
          </datalist>

          <label>Hacha Pico:</label>
          <input list="hachaList" name="hacha_pico" id="hacha_pico">
          <datalist id="hachaList">
            <?php foreach ($opciones_otros as $o): ?><option value="<?= $o ?>"><?php endforeach; ?>
          </datalist>

          <label>Llaves:</label>
          <input list="llavesList" name="llaves" id="llaves">
          <datalist id="llavesList">
            <?php foreach ($opciones_otros as $o): ?><option value="<?= $o ?>"><?php endforeach; ?>
          </datalist>

          <label>Vidrios:</label>
          <input list="vidriosList" name="vidrios" id="vidrios">
          <datalist id="vidriosList">
            <?php foreach ($opciones_vidrios as $o): ?><option value="<?= $o ?>"><?php endforeach; ?>
          </datalist>

          <label>Pitón:</label>
          <input list="pitonList" name="piton" id="piton">
          <datalist id="pitonList">
            <?php foreach ($opciones_piton as $o): ?><option value="<?= $o ?>"><?php endforeach; ?>
          </datalist>

          <label>Observaciones:</label>
          <textarea name="observaciones" id="observaciones"></textarea>

          <button type="submit" class="btn-guardar">Guardar</button>
        </form>
      </div>
    </div>

    <!-- Tabla -->
    <div class="table-section">
      <h2>Lista de Cajas</h2>
      <table>
        <thead>
          <tr>
            <th>Item</th>
            <th>Ubicación</th>
            <th>Mangueras</th>
            <th>Hacha Pico</th>
            <th>Llaves</th>
            <th>Vidrios</th>
            <th>Pitón</th>
            <th>Observaciones</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cajas as $c): ?>
            <tr>
              <td><?= htmlspecialchars($c['item']) ?></td>
              <td><?= htmlspecialchars($c['ubicacion_nombre'] ?? '—') ?></td>
              <td><?= htmlspecialchars($c['mangueras']) ?></td>
              <td><?= htmlspecialchars($c['hacha_pico']) ?></td>
              <td><?= htmlspecialchars($c['llaves']) ?></td>
              <td><?= htmlspecialchars($c['vidrios']) ?></td>
              <td><?= htmlspecialchars($c['piton']) ?></td>
              <td><?= htmlspecialchars($c['observaciones'] ?? '—') ?></td>
              <td>
                <button class="btn-editar"
                  data-id="<?= $c['id'] ?>"
                  data-item="<?= htmlspecialchars($c['item'], ENT_QUOTES) ?>"
                  data-ubicacion_id="<?= $c['ubicacion_id'] ?>"
                  data-mangueras="<?= htmlspecialchars($c['mangueras'], ENT_QUOTES) ?>"
                  data-hacha_pico="<?= htmlspecialchars($c['hacha_pico'], ENT_QUOTES) ?>"
                  data-llaves="<?= htmlspecialchars($c['llaves'], ENT_QUOTES) ?>"
                  data-vidrios="<?= htmlspecialchars($c['vidrios'], ENT_QUOTES) ?>"
                  data-piton="<?= htmlspecialchars($c['piton'], ENT_QUOTES) ?>"
                  data-observaciones="<?= htmlspecialchars($c['observaciones'], ENT_QUOTES) ?>"
                >✏️</button>

                <form method="POST" action="../controllers/CajasController.php" style="display:inline;">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $c['id'] ?>">
                  <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar esta caja?')">🗑️</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="../assets/js/cajas_incendio.js"></script>
</body>
</html>
