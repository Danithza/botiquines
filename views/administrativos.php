<?php
include __DIR__ . '/../components/navbar.php'; 
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/ExtintoresController.php';

$controller = new ExtintoresController($pdo);
$extintores = $controller->index('administrativos');

$categoria = 'administrativos';

// Traer solo las ubicaciones de la categoría correspondiente
$ubicacionesStmt = $pdo->prepare("SELECT id, nombre FROM ubicaciones WHERE categoria = ?");
$ubicacionesStmt->execute([$categoria]);
$ubicaciones = $ubicacionesStmt->fetchAll(PDO::FETCH_ASSOC);

// Traer otros datos para selects
$tipos = $pdo->query("SELECT id, nombre FROM extintor_tipos")->fetchAll(PDO::FETCH_ASSOC);
$usuarios = $pdo->query("SELECT correo FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);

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
  <title>Administrativos - Extintores</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/modal.css">
  <link rel="stylesheet" href="../assets/css/navbar.css">
</head>
<body>
  <div class="container">
    <div class="header-section">
      <h1>Extintores - Área Administrativa</h1>
      
      <!-- Responsable general -->
      <div class="responsable-section">
        <h3>Responsable del Área: 
          <span class="responsable-nombre">
            <?= htmlspecialchars($extintores[0]['responsable'] ?? 'No asignado') ?>
          </span>
        </h3>
      </div>
    </div>

    <!-- Botones de acción -->
    <div class="action-buttons">
      <button id="btnAgregar" class="btn-guardar">➕ Agregar Extintor</button>
      <div class="export-buttons">
        <a href="../utils/export_excel.php?categoria=administrativos" class="btn-excel">📊 Exportar Excel</a>
        <a href="../utils/export_pdf.php?categoria=administrativos" class="btn-pdf" target="_blank">📄 Exportar PDF</a>
      </div>
    </div>

    <!-- Incluir componente modal -->
    <?php include __DIR__ . '/../components/modal_extintor.php'; ?>

    <!-- Tabla de extintores -->
    <div class="table-section">
      <h2>Lista de Extintores</h2>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th>Ubicación</th>
              <th>Tipo</th>
              <th>Recargado</th>
              <th>Fecha Recarga</th>
              <th>Vencimiento</th>
              <th>Días por Vencer</th>
              <th>Estado</th>
              <th>Observaciones</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($extintores as $ex): ?>
              <tr>
                <td data-label="Item"><?= htmlspecialchars($ex['item']) ?></td>
                <td data-label="Ubicación"><?= htmlspecialchars(array_column($ubicaciones, 'nombre', 'id')[$ex['ubicacion_id']] ?? '—') ?></td>
                <td data-label="Tipo"><?= htmlspecialchars(array_column($tipos, 'nombre', 'id')[$ex['extintor_tipo_id']] ?? '—') ?></td>
                <td data-label="Recargado">
                  <span class="badge <?= $ex['recargado'] == 1 ? 'badge-success' : 'badge-danger' ?>">
                    <?= $ex['recargado'] == 1 ? 'Sí' : 'No' ?>
                  </span>
                </td>
                <td data-label="Fecha Recarga"><?= htmlspecialchars($ex['fecha_recarga']) ?></td>
                <td data-label="Vencimiento"><?= htmlspecialchars($ex['fecha_vencimiento']) ?></td>
                <td data-label="Días por Vencer">
                  <?php
                    $dias = diasPorVencer($ex['fecha_vencimiento']);
                    $color = $dias < 0 ? 'red' : ($dias <= 30 ? 'orange' : 'green');
                    $badgeClass = $dias < 0 ? 'badge-danger' : ($dias <= 30 ? 'badge-warning' : 'badge-success');
                    echo "<span class='badge $badgeClass'>$dias días</span>";
                  ?>
                </td>
                <td data-label="Estado">
                  <span class="badge badge-info"><?= htmlspecialchars($ex['estado']) ?></span>
                </td>
                <td data-label="Observaciones" class="observaciones-cell">
                  <?= !empty($ex['observaciones']) ? 
                    '<span class="observaciones-text" title="' . htmlspecialchars($ex['observaciones']) . '">' . 
                    (strlen($ex['observaciones']) > 30 ? substr($ex['observaciones'], 0, 30) . '...' : $ex['observaciones']) . 
                    '</span>' : 
                    '—' ?>
                </td>
                <td data-label="Acciones" class="actions-cell">
                  <div class="action-buttons-small">
                    <button 
                      class="btn-editar" 
                      type="button"
                      data-id="<?= $ex['id'] ?>"
                      data-item="<?= htmlspecialchars($ex['item'], ENT_QUOTES) ?>"
                      data-ubicacion_id="<?= $ex['ubicacion_id'] ?>"
                      data-extintor_tipo_id="<?= $ex['extintor_tipo_id'] ?>"
                      data-recargado="<?= $ex['recargado'] ?>"
                      data-fecha_recarga="<?= htmlspecialchars($ex['fecha_recarga']) ?>"
                      data-fecha_vencimiento="<?= htmlspecialchars($ex['fecha_vencimiento']) ?>"
                      data-responsable="<?= htmlspecialchars($ex['responsable'], ENT_QUOTES) ?>"
                      data-estado="<?= htmlspecialchars($ex['estado'], ENT_QUOTES) ?>"
                      data-observaciones="<?= htmlspecialchars($ex['observaciones'] ?? '', ENT_QUOTES) ?>"
                    >✏️</button>

                    <form action="../controllers/ExtintoresController.php" method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $ex['id'] ?>">
                      <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar este registro?')">🗑️</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="../assets/js/script.js"></script>
</body>
</html>