// ============================================================
// Railway Reservation System — Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

  // ── Auto-dismiss alerts after 5s ───────────────────────────
  const alerts = document.querySelectorAll('.alert-custom');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });

  // ── Highlight active nav link ───────────────────────────────
  const currentPath = window.location.pathname.split('/').pop();
  document.querySelectorAll('.nav-link').forEach(link => {
    const href = link.getAttribute('href') || '';
    if (href.includes(currentPath) && currentPath !== '') {
      link.classList.add('active');
    }
  });

  // ── Fare calculator (booking page) ─────────────────────────
  const classSelect = document.getElementById('class');
  const nosInput    = document.getElementById('nos');
  const fareDisplay = document.getElementById('fareDisplay');
  const fareInput   = document.getElementById('tfare');

  const fareRates = {
    'Sleeper': 300,
    '3AC':     700,
    '2AC':     1100,
    '1AC':     1800,
  };

  function updateFare() {
    if (!classSelect || !nosInput || !fareDisplay) return;
    const rate = fareRates[classSelect.value] || 300;
    const nos  = parseInt(nosInput.value) || 1;
    const fare = rate * nos;
    fareDisplay.textContent = '₹' + fare.toLocaleString('en-IN');
    if (fareInput) fareInput.value = fare;
  }

  if (classSelect) classSelect.addEventListener('change', updateFare);
  if (nosInput)    nosInput.addEventListener('input', updateFare);
  updateFare();

  // ── Cancel confirmation ─────────────────────────────────────
  document.querySelectorAll('.btn-cancel-ticket').forEach(btn => {
    btn.addEventListener('click', e => {
      if (!confirm('Are you sure you want to cancel this ticket?\nThis action cannot be undone.')) {
        e.preventDefault();
      }
    });
  });

  // ── Admin: Delete train confirmation ────────────────────────
  document.querySelectorAll('.btn-delete-train').forEach(btn => {
    btn.addEventListener('click', e => {
      if (!confirm('Delete this train? All related bookings will be affected.')) {
        e.preventDefault();
      }
    });
  });

  // ── Fade-in elements ────────────────────────────────────────
  document.querySelectorAll('.fade-in').forEach((el, i) => {
    el.style.opacity = '0';
    setTimeout(() => {
      el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      el.style.opacity = '1';
      el.style.transform = 'translateY(0)';
    }, i * 80);
  });

});
