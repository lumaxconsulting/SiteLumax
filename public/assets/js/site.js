/* Lumax Consulting — comportements communs (v2) */
(function () {
  'use strict';
  document.documentElement.classList.add('js');

  /* Menu mobile */
  var burger = document.querySelector('.burger');
  var links = document.getElementById('nav-links');
  if (burger && links) {
    var close = function () {
      links.classList.remove('open');
      burger.setAttribute('aria-expanded', 'false');
    };
    burger.addEventListener('click', function () {
      var open = links.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    links.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', close); });
    document.addEventListener('click', function (e) {
      if (links.classList.contains('open') && !links.contains(e.target) && !burger.contains(e.target)) close();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
  }

  /* Rubrique en cours dans le menu (accueil : selon la section visible) */
  if (links && (location.pathname === '/' || location.pathname === '/index.html')) {
    var map = [];
    links.querySelectorAll('a').forEach(function (a) {
      var href = a.getAttribute('href'), id = null;
      if (href.indexOf('/#') === 0) id = href.slice(2);
      else if (href === '/insights/') id = 'insights';
      else if (href === '/realisations.html') id = 'realisations';
      var sec = id && document.getElementById(id);
      if (sec) map.push({ a: a, sec: sec });
    });
    var spy = function () {
      var y = window.scrollY + window.innerHeight * 0.35, cur = null;
      map.forEach(function (m) {
        var top = m.sec.getBoundingClientRect().top + window.scrollY;
        if (top <= y && top + m.sec.offsetHeight > y) cur = m;
      });
      map.forEach(function (m) {
        if (m === cur) m.a.setAttribute('aria-current', 'location');
        else m.a.removeAttribute('aria-current');
      });
    };
    var ticking = false;
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; requestAnimationFrame(function () { spy(); ticking = false; }); }
    }, { passive: true });
    window.addEventListener('resize', spy);
    spy();
  }

  /* Apparition au scroll */
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('visible'); });
  }

  /* Formulaires AJAX : <form data-endpoint="send.php"> */
  document.querySelectorAll('form[data-endpoint]').forEach(function (form) {
    var ok = form.querySelector('.form-status.ok');
    var err = form.querySelector('.form-status.err');
    var btn = form.querySelector('[type="submit"]');
    var timer;

    function show(box, msg) {
      [ok, err].forEach(function (b) { if (b) b.classList.remove('show'); });
      if (!box) return;
      if (msg) box.textContent = msg;
      box.classList.add('show');
      box.focus({ preventScroll: true });
      box.scrollIntoView({ behavior: 'smooth', block: 'center' });
      clearTimeout(timer);
      timer = setTimeout(function () { box.classList.remove('show'); }, 12000);
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var label = btn.innerHTML;
      btn.disabled = true;
      btn.textContent = 'Envoi en cours…';

      fetch(form.getAttribute('data-endpoint'), { method: 'POST', body: new FormData(form) })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data && data.success) {
            form.reset();
            form.dispatchEvent(new Event('reset-ui'));
            show(ok, form.getAttribute('data-success'));
          } else {
            show(err, (data && data.message) || 'Une erreur est survenue. Merci de réessayer.');
          }
        })
        .catch(function () {
          show(err, "Impossible d'envoyer le formulaire. Vérifiez votre connexion ou écrivez à contact@lumax-consulting.fr.");
        })
        .finally(function () {
          btn.disabled = false;
          btn.innerHTML = label;
        });
    });
  });

  /* Zone de dépôt de CV */
  document.querySelectorAll('.dropzone').forEach(function (zone) {
    var input = zone.querySelector('input[type="file"]');
    var title = zone.querySelector('strong');
    var hint = zone.querySelector('small');
    var t0 = title.textContent, h0 = hint.textContent;
    var max = parseInt(zone.getAttribute('data-max-mb') || '5', 10) * 1024 * 1024;

    function reset() { title.textContent = t0; hint.textContent = h0; zone.classList.remove('has-file'); }

    input.addEventListener('change', function () {
      var f = input.files[0];
      if (!f) return reset();
      if (f.size > max) {
        input.value = '';
        reset();
        hint.textContent = 'Fichier trop lourd (5 Mo maximum).';
        return;
      }
      title.textContent = f.name;
      hint.textContent = (f.size / 1048576).toFixed(2) + ' Mo · cliquez pour changer';
      zone.classList.add('has-file');
    });
    ['dragenter', 'dragover'].forEach(function (ev) { zone.addEventListener(ev, function () { zone.classList.add('drag'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { zone.addEventListener(ev, function () { zone.classList.remove('drag'); }); });
    var form = zone.closest('form');
    if (form) form.addEventListener('reset-ui', reset);
  });

  /* Filtres des cas clients */
  var filters = document.querySelectorAll('.filter');
  if (filters.length) {
    var cases = document.querySelectorAll('.case[data-practice]');
    var count = document.getElementById('cases-count');
    filters.forEach(function (b) {
      b.addEventListener('click', function () {
        var v = b.getAttribute('data-filter');
        filters.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
        var n = 0;
        cases.forEach(function (c) {
          var match = v === 'all' || c.getAttribute('data-practice') === v;
          c.hidden = !match;
          if (match) { n++; c.classList.add('visible'); }
        });
        if (count) count.textContent = n + (n > 1 ? ' missions affichées' : ' mission affichée');
      });
    });
  }
})();
