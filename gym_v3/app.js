// ============================================
// Smart Gym Management System - shared front-end behavior
// ============================================
document.addEventListener('DOMContentLoaded', function () {

  // ---- Mobile nav toggle ----
  var toggle = document.querySelector('.nav-toggle');
  var links  = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      var open = links.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    // close menu after tapping a link (mobile)
    links.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { links.classList.remove('is-open'); });
    });
  }

  // ---- Highlight the current page in the nav ----
  var here = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-links a, .staff-sidebar nav a').forEach(function (a) {
    var href = a.getAttribute('href');
    if (href === here) a.classList.add('is-active');
  });

  // ---- Count-up animation for scoreboard numbers ----
  var counters = document.querySelectorAll('.js-countup');
  if (counters.length && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        animateCount(entry.target);
        io.unobserve(entry.target);
      });
    }, { threshold: 0.4 });
    counters.forEach(function (el) { io.observe(el); });
  } else {
    counters.forEach(animateCount);
  }

  function animateCount(el) {
    var target = parseFloat(el.getAttribute('data-target'));
    var decimals = el.getAttribute('data-decimals') ? parseInt(el.getAttribute('data-decimals'), 10) : 0;
    var prefix = el.getAttribute('data-prefix') || '';
    var suffix = el.getAttribute('data-suffix') || '';
    if (isNaN(target)) return;
    var duration = 700;
    var start = null;

    function step(ts) {
      if (!start) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3); // ease-out-cubic
      var value = target * eased;
      el.textContent = prefix + value.toFixed(decimals) + suffix;
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = prefix + target.toFixed(decimals) + suffix;
    }
    requestAnimationFrame(step);
  }

  // ---- One-time orchestrated reveal for stat blocks / panels ----
  var revealItems = document.querySelectorAll('.js-reveal');
  revealItems.forEach(function (el, i) {
    el.style.transitionDelay = (i * 70) + 'ms';
    requestAnimationFrame(function () {
      requestAnimationFrame(function () { el.classList.add('is-visible'); });
    });
  });

  // ---- Animated bar chart fill (progress tracker) ----
  document.querySelectorAll('.chart-bar-fill').forEach(function (el, i) {
    var h = el.getAttribute('data-height');
    setTimeout(function () { el.style.height = h; }, 100 + i * 60);
  });
});
