<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/ExtintoresController.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=extintores_" . date("Y-m-d") . ".xls");

$categoria = $_GET['categoria'] ?? 'administrativos';

$controller = new ExtintoresController($pdo);
$extintores = $controller->index($categoria);

function diasPorVencer($fechaVencimiento) {
    $hoy = new DateTime();
    $vencimiento = new DateTime($fechaVencimiento);
    return $hoy->diff($vencimiento)->days * ($vencimiento > $hoy ? 1 : -1);
}

echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Item</th>
        <th>Ubicación</th>
        <th>Tipo</th>
        <th>Recargado</th>
        <th>Fecha Recarga</th>
        <th>Vencimiento</th>
        <th>Días por Vencer</th>
        <th>Responsable</th>
        <th>Estado</th>
      </tr>";

foreach ($extintores as $ex) {
    $dias = diasPorVencer($ex['fecha_vencimiento']);
    echo "<tr>
            <td>{$ex['id']}</td>
            <td>{$ex['item']}</td>
            <td>{$ex['ubicacion_id']}</td>
            <td>{$ex['extintor_tipo_id']}</td>
            <td>" . ($ex['recargado'] ? 'Sí' : 'No') . "</td>
            <td>{$ex['fecha_recarga']}</td>
            <td>{$ex['fecha_vencimiento']}</td>
            <td>$dias</td>
            <td>{$ex['responsable']}</td>
            <td>{$ex['estado']}</td>
          </tr>";
}
echo "</table>";
exit;
