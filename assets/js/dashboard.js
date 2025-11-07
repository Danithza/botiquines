// ====== Dashboard Charts ======

document.addEventListener('DOMContentLoaded', () => {
  // Extintores por Categoría
  const ctx1 = document.getElementById('chartCategorias');
  if (ctx1) {
    new Chart(ctx1, {
      type: 'bar',
      data: {
        labels: categorias,
        datasets: [{
          label: 'Cantidad de Extintores',
          data: cantidades,
          backgroundColor: '#3949ab'
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });
  }

  // Estado de Vencimiento (Circular)
  const ctx2 = document.getElementById('chartVencimiento');
  if (ctx2) {
    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: ['Operativos', 'Por Vencer (≤30d)', 'Vencidos'],
        datasets: [{
          data: [
            cantidades.reduce((a,b)=>a+b,0) - (window.vencidos ?? 0) - (window.porVencer ?? 0),
            window.porVencer ?? 0,
            window.vencidos ?? 0
          ],
          backgroundColor: ['#2e7d32', '#ff9800', '#d32f2f']
        }]
      },
      options: { responsive: true }
    });
  }
});
