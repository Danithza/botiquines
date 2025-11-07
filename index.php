<?php
require_once __DIR__ . '/config/db.php';

// Consultas para métricas generales
$totalExtintores = $pdo->query("SELECT COUNT(*) AS total FROM extintores")->fetch(PDO::FETCH_ASSOC)['total'];
$porVencer = $pdo->query("
  SELECT COUNT(*) AS cantidad 
  FROM extintores 
  WHERE DATEDIFF(fecha_vencimiento, CURDATE()) BETWEEN 0 AND 30
")->fetch(PDO::FETCH_ASSOC)['cantidad'];
$vencidos = $pdo->query("
  SELECT COUNT(*) AS cantidad 
  FROM extintores 
  WHERE fecha_vencimiento < CURDATE()
")->fetch(PDO::FETCH_ASSOC)['cantidad'];

// Por categoría
$porCategoria = $pdo->query("
  SELECT categoria, COUNT(*) AS cantidad 
  FROM extintores 
  GROUP BY categoria
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Botiquines y Extintores</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <header class="dashboard-header">
    <h1>Dashboard de Extintores y Botiquines</h1>
    <p>Monitoreo general de todas las áreas</p>
  </header>

  <main class="dashboard-container">

    <!-- Sección de tarjetas de resumen -->
    <section class="dashboard-cards">
      <div class="card total">
        <h2><?= $totalExtintores ?></h2>
        <p>Total de Extintores</p>
      </div>
      <div class="card por-vencer">
        <h2><?= $porVencer ?></h2>
        <p>Próximos a Vencer (≤ 30 días)</p>
      </div>
      <div class="card vencidos">
        <h2><?= $vencidos ?></h2>
        <p>Extintores Vencidos</p>
      </div>
    </section>

    <!-- Sección de gráficas -->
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

    <!-- Navegación -->
    <section class="dashboard-links">
      <h3>Ir a las Vistas</h3>
      <div class="links-grid">
        <a href="views/administrativos.php" class="dashboard-link">Administrativos</a>
        <a href="views/eds_liquidos.php" class="dashboard-link">EDS Líquidos</a>
        <a href="views/eds_gnv.php" class="dashboard-link">EDS GNV</a>
        <a href="views/cuartos_gnv.php" class="dashboard-link">Cuartos GNV</a>
        <a href="views/gabinetes.php" class="dashboard-link">Gabinetes</a>
        <a href="views/cajas.php" class="dashboard-link">Cajas Contra Incendio</a>
      </div>
    </section>
  </main>

  <footer class="dashboard-footer">
    <p>© <?= date('Y') ?> Sistema de Extintores y Botiquines</p>
  </footer>

  <script>
    const categorias = <?= json_encode(array_column($porCategoria, 'categoria')) ?>;
    const cantidades = <?= json_encode(array_column($porCategoria, 'cantidad')) ?>;
  </script>
  <script src="assets/js/dashboard.js"></script>
</body>
</html>
