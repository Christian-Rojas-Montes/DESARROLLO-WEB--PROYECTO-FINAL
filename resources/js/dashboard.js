import Chart from 'chart.js/auto'

document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('incomesChart')
  if (!el || !window.incomesChartData) return
  const { labels, data } = window.incomesChartData
  new Chart(el, {
    type: 'bar',
    data: {
      labels,
      datasets: [{ label: 'Ingresos', data, backgroundColor: '#0d6efd' }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } }
    }
  })
})