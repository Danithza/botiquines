<?php
include __DIR__ . '/../components/navbar.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/GabinetesController.php';

// Instanciar controlador
$controller = new GabinetesController($pdo);
$gabinetes = $controller->index();

// Solo ubicaciones de categoría 'gabinetes'
$ubicaciones = $pdo->query("SELECT id, nombre FROM ubicaciones WHERE categoria = 'gabinetes'")->fetchAll(PDO::FETCH_ASSOC);

// Traer extintores para select
$extintores = $pdo->query("SELECT id, nombre FROM extintor_tipos")->fetchAll(PDO::FETCH_ASSOC);

// Función para calcular días por vencer
function diasPorVencer($fechaVencimiento) {
    $hoy = new DateTime();
    $vencimiento = new DateTime($fechaVencimiento);
    return $hoy->diff($vencimiento)->days * ($vencimiento > $hoy ? 1 : -1);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gabinetes - Extintores</title>
  <link rel="stylesheet" href="../assets/css/gabinete.css">
</head>
<body>
  <div class="container">
    <h1>Gabinetes - Extintores</h1>

    <!-- Botón para abrir el modal -->
    <button id="btnAgregar" class="btn-guardar">➕ Agregar Gabinete</button>

    <!-- Modal -->
    <div id="modalGabinete" class="modal">
      <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle">Agregar Gabinete</h2>
        <form id="formGabinete" method="POST" action="../controllers/GabinetesController.php">
          <input type="hidden" name="id" id="gabineteId">
          <input type="hidden" name="action" id="formAction" value="store">

          <label for="item">Item:</label>
          <input type="text" name="item" id="item" required>

          <label for="ubicacion_id">Ubicación:</label>
          <select name="ubicacion_id" id="ubicacion_id" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach ($ubicaciones as $u): ?>
              <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nombre']) ?></option>
            <?php endforeach; ?>
          </select>

          <label for="extintor_tipo_id">Extintor:</label>
          <select name="extintor_tipo_id" id="extintor_tipo_id" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach ($extintores as $e): ?>
              <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nombre']) ?></option>
            <?php endforeach; ?>
          </select>

          <label for="recargado">Recargado:</label>
          <select name="recargado" id="recargado" required>
            <option value="1">Sí</option>
            <option value="0">No</option>
          </select>

          <label for="fecha_vencimiento">Fecha Vencimiento:</label>
          <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" required>

          <label for="estado">Estado:</label>
          <input type="text" name="estado" id="estado" required>

          <label for="empresa">Empresa:</label>
          <input type="text" name="empresa" id="empresa">

          <label for="observaciones">Observaciones:</label>
          <textarea name="observaciones" id="observaciones"></textarea>

          <button type="submit" class="btn-guardar">Guardar</button>
        </form>
      </div>
    </div>

    <!-- Tabla de gabinetes -->
    <div class="table-section">
      <h2>Lista de Gabinetes</h2>
      <table>
        <thead>
          <tr>
            <th>Item</th>
            <th>Ubicación</th>
            <th>Extintor</th>
            <th>Recargado</th>
            <th>Fecha Vencimiento</th>
            <th>Días por Vencer</th>
            <th>Estado</th>
            <th>Empresa</th>
            <th>Observaciones</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($gabinetes as $g): ?>
          <tr>
            <td><?= htmlspecialchars($g['item']) ?></td>
            <td><?= htmlspecialchars(array_column($ubicaciones, 'nombre', 'id')[$g['ubicacion_id']] ?? '—') ?></td>
            <td><?= htmlspecialchars($g['tipo_nombre'] ?? '—') ?></td>
            <td>
              <span class="badge <?= $g['recargado'] ? 'badge-success' : 'badge-danger' ?>">
                <?= $g['recargado'] ? 'Sí' : 'No' ?>
              </span>
            </td>
            <td><?= htmlspecialchars($g['fecha_vencimiento']) ?></td>
            <td>
              <?php
                $dias = diasPorVencer($g['fecha_vencimiento']);
                $badgeClass = $dias < 0 ? 'badge-danger' : ($dias <= 30 ? 'badge-warning' : 'badge-success');
                echo "<span class='badge $badgeClass'>$dias días</span>";
              ?>
            </td>
            <td><span class="badge badge-info"><?= htmlspecialchars($g['estado']) ?></span></td>
            <td><?= htmlspecialchars($g['empresa']) ?></td>
            <td class="observaciones-cell">
              <?= !empty($g['observaciones']) ? 
                '<span class="observaciones-text" title="' . htmlspecialchars($g['observaciones']) . '">' . 
                (strlen($g['observaciones']) > 30 ? substr($g['observaciones'], 0, 30) . '...' : $g['observaciones']) . 
                '</span>' : 
                '—' ?>
            </td>
            <td>
              <button class="btn-editar"
                data-id="<?= $g['id'] ?>"
                data-item="<?= htmlspecialchars($g['item'], ENT_QUOTES) ?>"
                data-ubicacion_id="<?= $g['ubicacion_id'] ?>"
                data-extintor_tipo_id="<?= $g['extintor_tipo_id'] ?>"
                data-recargado="<?= $g['recargado'] ?>"
                data-fecha_vencimiento="<?= $g['fecha_vencimiento'] ?>"
                data-estado="<?= htmlspecialchars($g['estado'], ENT_QUOTES) ?>"
                data-empresa="<?= htmlspecialchars($g['empresa'], ENT_QUOTES) ?>"
                data-observaciones="<?= htmlspecialchars($g['observaciones'], ENT_QUOTES) ?>"
              >✏️</button>
              <form action="../controllers/GabinetesController.php" method="POST" style="display:inline;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $g['id'] ?>">
                <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar este registro?')">🗑️</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="../assets/js/gabinetes.js"></script>
</body>
</html>
