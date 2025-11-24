// ==========================
//   DASHBOARD CHARTS
// ==========================

// --- Gráfico por Categoría ---
const ctxCategorias = document.getElementById('chartCategorias');
if (ctxCategorias) {
  new Chart(ctxCategorias, {
    type: 'bar',
    data: {
      labels: categorias,
      datasets: [{
        label: 'Cantidad de Extintores',
        data: cantidades,
        borderWidth: 1,
        backgroundColor: [
          '#1e88e5', '#43a047', '#fdd835', '#e53935', '#8e24aa', '#00acc1'
        ]
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
}

// --- Gráfico de Vencimiento ---
const ctxVencimiento = document.getElementById('chartVencimiento');
if (ctxVencimiento) {
  new Chart(ctxVencimiento, {
    type: 'doughnut',
    data: {
      labels: ['Vigentes', 'Por vencer (≤30 días)', 'Vencidos'],
      datasets: [{
        data: [
          totalExtintores - porVencer - vencidos,
          porVencer,
          vencidos
        ],
        backgroundColor: ['#43a047', '#ffb300', '#e53935']
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });
}
