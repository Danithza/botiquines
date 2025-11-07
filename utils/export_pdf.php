<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/ExtintoresController.php';
require_once __DIR__ . '/../vendor/autoload.php'; // Dompdf

use Dompdf\Dompdf;
use Dompdf\Options;

$categoria = $_GET['categoria'] ?? 'administrativos';
$controller = new ExtintoresController($pdo);
$extintores = $controller->index($categoria);

// Obtener nombres de ubicación y tipo
$ubicaciones = $pdo->query("SELECT id, nombre FROM ubicaciones")->fetchAll(PDO::FETCH_KEY_PAIR);
$tipos = $pdo->query("SELECT id, nombre FROM extintor_tipos")->fetchAll(PDO::FETCH_KEY_PAIR);

function diasPorVencer($fechaVencimiento) {
    $hoy = new DateTime();
    $vencimiento = new DateTime($fechaVencimiento);
    return $hoy->diff($vencimiento)->days * ($vencimiento > $hoy ? 1 : -1);
}

// Calcular resumen general
$total = count($extintores);
$porVencer = 0;
$vencidos = 0;
$operativos = 0;

foreach ($extintores as $ex) {
    $dias = diasPorVencer($ex['fecha_vencimiento']);
    if ($dias < 0) $vencidos++;
    elseif ($dias <= 30) $porVencer++;
    if (strtolower($ex['estado']) === 'operativo') $operativos++;
}

// Ruta del logo (usar file:// para que Dompdf lo cargue)
$logo = $_SERVER['DOCUMENT_ROOT'] . '/botiquines/assets/img/Logo.jpg';

$html = '
<style>
body { font-family: Arial, sans-serif; margin: 30px; }
h1, h2, h3 { color: #2c3e50; text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #bbb; padding: 8px; text-align: center; font-size: 12px; }
th { background-color: #eaeaea; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.logo { height: 70px; }
.summary { margin: 20px 0; }
.summary-table { width: 60%; margin: 0 auto; border-collapse: collapse; }
.summary-table th, .summary-table td { border: 1px solid #ccc; padding: 6px 10px; font-size: 13px; }
.summary-table th { background: #f5f5f5; }
.footer { margin-top: 30px; font-size: 11px; text-align: center; color: #555; }
</style>

<div class="header">
 <img src="../assets/img/Logo.jpg" alt="Logo" class="logo">
  <div>
    <h2>Informe Ejecutivo de Extintores</h2>
    <p><strong>Categoría:</strong> '.ucfirst($categoria).'</p>
    <p><strong>Fecha de generación:</strong> '.date('d/m/Y').'</p>
  </div>
</div>

<div class="summary">
  <h3>Resumen General</h3>
  <table class="summary-table">
    <tr><th>Total Extintores</th><td>'.$total.'</td></tr>
    <tr><th>Operativos</th><td>'.$operativos.'</td></tr>
    <tr><th>Por Vencer (≤ 30 días)</th><td>'.$porVencer.'</td></tr>
    <tr><th>Vencidos</th><td>'.$vencidos.'</td></tr>
  </table>
</div>

<h3>Detalle por Extintor</h3>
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
  <th>Responsable</th>
  <th>Estado</th>
</tr>
</thead>
<tbody>';

foreach ($extintores as $ex) {
    $dias = diasPorVencer($ex['fecha_vencimiento']);
    $color = $dias < 0 ? '#e74c3c' : ($dias <= 30 ? '#f39c12' : '#2ecc71');
    $ubicacion = $ubicaciones[$ex['ubicacion_id']] ?? '—';
    $tipo = $tipos[$ex['extintor_tipo_id']] ?? '—';

    $html .= "
    <tr>
      <td>".htmlspecialchars($ex['item'])."</td>
      <td>".htmlspecialchars($ubicacion)."</td>
      <td>".htmlspecialchars($tipo)."</td>
      <td>".($ex['recargado'] ? 'Sí' : 'No')."</td>
      <td>".htmlspecialchars($ex['fecha_recarga'])."</td>
      <td>".htmlspecialchars($ex['fecha_vencimiento'])."</td>
      <td style='color:$color;font-weight:bold;'>$dias días</td>
      <td>".htmlspecialchars($ex['responsable'])."</td>
      <td>".htmlspecialchars($ex['estado'])."</td>
    </tr>";
}

$html .= '
</tbody></table>
<div class="footer">
  <p><strong>Terminal de Transporte</strong> — Sistema de Seguridad Industrial y Contra Incendios</p>
  <p>Informe generado automáticamente. No requiere firma.</p>
</div>
';

// Configurar Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true); // Necesario para cargar imágenes
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Descargar PDF
$dompdf->stream("informe_extintores_" . date("Y-m-d") . ".pdf", ["Attachment" => true]);
exit;
