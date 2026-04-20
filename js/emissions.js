// js/emissions.js - Emission calculation & data helpers
window.EmissionsHelper = (function() {
  function getEmissions() {
    const stored = localStorage.getItem('carbon_emissions');
    return stored ? JSON.parse(stored) : [];
  }

  function saveEmissions(entries) {
    localStorage.setItem('carbon_emissions', JSON.stringify(entries));
  }

  function addEmission(entry) {
    const entries = getEmissions();
    entry.id = Date.now();
    entry.timestamp = new Date().toISOString();
    entries.push(entry);
    saveEmissions(entries);
    return entry;
  }

  // Calculate total CO2e based on category and amount (simplified factors)
  function calculateCO2(category, amount) {
    const factors = {
      electricity: 0.233,    // kg CO2 per kWh
      transport_car: 0.192,  // per km
      flight: 0.115,         // per km short haul approx
      diet: 0.85,            // per meal (kg CO2e)
      waste: 0.45            // per kg waste
    };
    let factor = factors[category] || 0.2;
    return (amount * factor).toFixed(2);
  }

  function getTotalFootprint() {
    const entries = getEmissions();
    return entries.reduce((sum, e) => sum + parseFloat(e.co2e || 0), 0);
  }

  function getWeeklyTotal() {
    const now = new Date();
    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
    const entries = getEmissions();
    return entries.filter(e => new Date(e.date) >= weekAgo)
      .reduce((sum, e) => sum + parseFloat(e.co2e || 0), 0);
  }

  function getMonthlyData() {
    const entries = getEmissions();
    const monthlyMap = {};
    entries.forEach(entry => {
      const d = new Date(entry.date);
      const key = `${d.getFullYear()}-${d.getMonth()+1}`;
      if (!monthlyMap[key]) monthlyMap[key] = 0;
      monthlyMap[key] += parseFloat(entry.co2e || 0);
    });
    return Object.entries(monthlyMap).map(([month, val]) => ({ month, total: val }));
  }

  return {
    getEmissions, saveEmissions, addEmission, calculateCO2,
    getTotalFootprint, getWeeklyTotal, getMonthlyData
  };
})();