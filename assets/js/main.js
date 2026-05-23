/* ToolForge — global interactions */
(function () {
  'use strict';

  /* ---------- Theme toggle (persisted) ---------- */
  var root = document.documentElement;
  var toggle = document.getElementById('tf-theme-toggle');

  function setIcon() {
    var icon = document.querySelector('[data-theme-icon]');
    if (icon) icon.innerHTML = root.getAttribute('data-theme') === 'dark' ? '\u263E' : '\u2600';
  }
  setIcon();

  if (toggle) {
    toggle.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('tf-theme', next); } catch (e) {}
      setIcon();
    });
  }

  /* ---------- Mobile nav ---------- */
  var burger = document.getElementById('tf-burger');
  var nav = document.getElementById('tf-nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* ---------- Live tool search (client-side filter) ---------- */
  var search = document.getElementById('tf-tool-search');
  if (search) {
    search.addEventListener('input', function () {
      var q = this.value.trim().toLowerCase();
      document.querySelectorAll('.tf-tool-card').forEach(function (card) {
        var match = card.textContent.toLowerCase().indexOf(q) !== -1;
        card.style.display = (q === '' || match) ? '' : 'none';
      });
      // Hide category sections that end up empty.
      document.querySelectorAll('.tf-section').forEach(function (sec) {
        var grid = sec.querySelector('.tf-grid');
        if (!grid) return;
        var visible = Array.prototype.some.call(grid.children, function (c) { return c.style.display !== 'none'; });
        sec.style.display = visible ? '' : 'none';
      });
    });
  }
})();
