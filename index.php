<?php
require_once __DIR__ . '/config/db.php';

// --- Métricas Generales ---
$totalExtintores = $pdo->query("SELECT COUNT(*) AS total FROM extintores")->fetch(PDO::FETCH_ASSOC)['total'];
$porVencer = $pdo->query("SELECT COUNT(*) AS cantidad FROM extintores WHERE DATEDIFF(fecha_vencimiento, CURDATE()) BETWEEN 0 AND 30")->fetch(PDO::FETCH_ASSOC)['cantidad'];
$vencidos = $pdo->query("SELECT COUNT(*) AS cantidad FROM extintores WHERE fecha_vencimiento < CURDATE()")->fetch(PDO::FETCH_ASSOC)['cantidad'];

// --- Por Categoría ---
$porCategoria = $pdo->query("SELECT categoria, COUNT(*) AS cantidad FROM extintores GROUP BY categoria")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Botiquines y Extintores</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <!-- === BARRA SUPERIOR === -->
  <nav class="navbar">
    <div class="navbar-logo">🔥 Dashboard Extintores</div>
    <div class="navbar-links">
      <a href="views/administrativos.php">Administrativos</a>
      <a href="views/eds_liquidos.php">EDS Líquidos</a>
      <a href="views/eds_gnv.php">EDS GNV</a>
      <a href="views/cuartos_gnv.php">Cuartos GNV</a>
      <a href="views/gabinetes.php">Gabinetes</a>
      <a href="views/cajas.php">Cajas Incendio</a>
    </div>
  </nav>

  <header class="dashboard-header">
    <h1>Panel General de Extintores y Botiquines</h1>
    <p>Monitoreo actualizado de todas las áreas</p>
  </header>

  <main class="dashboard-container">
    <!-- Tarjetas de Resumen -->
    <section class="dashboard-cards">
      <div class="card total">
        <h2><?= $totalExtintores ?></h2>
        <p>Total de Extintores</p>
      </div>
      <div class="card por-vencer">
        <h2><?= $porVencer ?></h2>
        <p>Por Vencer (≤ 30 días)</p>
      </div>
      <div class="card vencidos">
        <h2><?= $vencidos ?></h2>
        <p>Vencidos</p>
      </div>
    </section>

    <!-- Gráficas -->
    <section class="dashboard-charts">
      <div class="chart-container">
        <h3>Extintores por Categoría</h3>
        <canvas id="chartCategorias"></canvas>
      </div>
      <div class="chart-container">
        <h3>Estado de Vencimiento</h3>
        <canvas id="chartVencimiento"></canvas>
      </div>
    </section>
  </main>

  <footer class="dashboard-footer">
    <p>© <?= date('Y') ?> Sistema de Extintores y Botiquines</p>
  </footer>

  <script>
    const categorias = <?= json_encode(array_column($porCategoria, 'categoria')) ?>;
    const cantidades = <?= json_encode(array_column($porCategoria, 'cantidad')) ?>;
    const totalExtintores = <?= $totalExtintores ?>;
    const porVencer = <?= $porVencer ?>;
    const vencidos = <?= $vencidos ?>;
  </script>
  <script src="assets/js/dashboard.js"></script>
</body>
</html>
