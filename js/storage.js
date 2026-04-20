// js/storage.js - unified storage handler for user goals, auth simulation
document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('goalForm')) {
    const savedGoal = localStorage.getItem('carbon_goal');
    if (savedGoal) {
      document.getElementById('targetValue').value = savedGoal;
    }
    document.getElementById('goalForm').addEventListener('submit', (e) => {
      e.preventDefault();
      const target = document.getElementById('targetValue').value;
      if (target) {
        localStorage.setItem('carbon_goal', target);
        document.getElementById('goalMessage').innerText = '✅ Goal saved!';
        setTimeout(() => document.getElementById('goalMessage').innerText = '', 2000);
        updateGoalDisplay();
      }
    });
    updateGoalDisplay();
  }

  function updateGoalDisplay() {
    const goalSpan = document.getElementById('currentGoal');
    if (goalSpan) {
      const goal = localStorage.getItem('carbon_goal');
      goalSpan.innerText = goal ? `${goal} kg CO₂/month` : 'Not set';
    }
  }
});

// login/signup simulation (demo)
function handleLogin(event) {
  if(event) event.preventDefault();
  const username = document.getElementById('loginUsername')?.value;
  if(username) {
    localStorage.setItem('carbon_user', username);
    window.location.href = 'dashboard.html';
  }
  return false;
}
function handleSignup(event) {
  if(event) event.preventDefault();
  const username = document.getElementById('signupUsername')?.value;
  if(username) {
    localStorage.setItem('carbon_user', username);
    window.location.href = 'dashboard.html';
  }
  return false;
}