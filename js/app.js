// js/app.js
document.addEventListener('DOMContentLoaded', () => {
  // Mobile menu toggle
  const mobileBtn = document.getElementById('mobileMenu');
  const navLinks = document.getElementById('navLinks');
  if (mobileBtn) {
    mobileBtn.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  }

  // Auth state handling: display username or login status from localStorage
  const authNav = document.getElementById('authNav');
  const currentUser = localStorage.getItem('carbon_user');
  if (authNav) {
    if (currentUser) {
      authNav.innerHTML = `<a href="#" id="logoutBtn"><i class="fas fa-user-check"></i> ${currentUser} | Logout</a>`;
      const logoutBtn = document.getElementById('logoutBtn');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
          e.preventDefault();
          localStorage.removeItem('carbon_user');
          localStorage.removeItem('carbon_emissions');
          window.location.href = 'index.html';
        });
      }
    } else {
      authNav.innerHTML = `<a href="login.html" class="btn-outline-nav">Login</a>`;
    }
  }

  // Helper: show temporary message
  window.showMessage = (msg, isError = false) => {
    let toast = document.querySelector('.message-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'message-toast';
      document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.style.background = isError ? '#b91c1c' : '#2b9348';
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 2500);
  };
});