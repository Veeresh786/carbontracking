// js/charts.js - Chart.js initialization and rendering
document.addEventListener('DOMContentLoaded', () => {
  if (typeof Chart !== 'undefined' && document.getElementById('emissionsChart')) {
    const ctx = document.getElementById('emissionsChart').getContext('2d');
    const monthlyData = window.EmissionsHelper.getMonthlyData();
    const labels = monthlyData.map(d => `Month ${d.month}`);
    const values = monthlyData.map(d => d.total);

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels.length ? labels : ['Jan', 'Feb', 'Mar'],
        datasets: [{
          label: 'CO₂ emissions (kg)',
          data: values.length ? values : [45, 52, 48],
          borderColor: '#2b9348',
          backgroundColor: 'rgba(43,147,72,0.05)',
          tension: 0.3,
          fill: true,
          pointBackgroundColor: '#2b9348'
        }]
      },
      options: { responsive: true, maintainAspectRatio: true }
    });
  }
  // pie chart for category breakdown
  if (document.getElementById('categoryPieChart')) {
    const entries = window.EmissionsHelper.getEmissions();
    const categories = {};
    entries.forEach(e => { categories[e.category] = (categories[e.category] || 0) + parseFloat(e.co2e); });
    const pieCtx = document.getElementById('categoryPieChart').getContext('2d');
    new Chart(pieCtx, {
      type: 'doughnut',
      data: {
        labels: Object.keys(categories).length ? Object.keys(categories) : ['Electricity', 'Transport'],
        datasets: [{ data: Object.values(categories).length ? Object.values(categories) : [30, 45], backgroundColor: ['#2b9348','#f59e0b','#3b82f6','#ef4444'] }]
      }
    });
  }
});