'use strict';
document.addEventListener('DOMContentLoaded', () => {
  const base = document.body.dataset.base || '';

  /* Mobile menu */
  const burger = document.getElementById('burger'), nav = document.getElementById('nav');
  if (burger && nav) burger.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', String(open));
  });

  /* Password visibility toggles */
  document.querySelectorAll('.password-toggle').forEach(button => {
    button.addEventListener('click', () => {
      const input = button.parentElement.querySelector('input');
      const visible = input.type === 'text';
      input.type = visible ? 'password' : 'text';
      button.setAttribute('aria-pressed', String(!visible));
      button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
      button.title = visible ? 'Show password' : 'Hide password';
    });
  });

  /* Confirm destructive actions */
  document.querySelectorAll('form[data-confirm]').forEach(f =>
    f.addEventListener('submit', ev => { if (!window.confirm(f.dataset.confirm)) ev.preventDefault(); }));

  /* Client-side validation (server still validates everything) */
  document.querySelectorAll('form[data-validate]').forEach(form => {
    const show = (field) => {
      const label = field.closest('label');
      if (!label) return;
      let msg = label.querySelector('.js-err');
      if (field.checkValidity()) {
        field.classList.remove('is-invalid');
        if (msg) msg.remove();
        return;
      }
      field.classList.add('is-invalid');
      if (!msg) { msg = document.createElement('small'); msg.className = 'err js-err'; msg.setAttribute('role', 'alert'); label.appendChild(msg); }
      msg.textContent = field.validationMessage;
    };
    form.querySelectorAll('input,select,textarea').forEach(f => f.addEventListener('blur', () => show(f)));
    form.addEventListener('submit', ev => {
      let firstBad = null;
      form.querySelectorAll('input,select,textarea').forEach(f => { show(f); if (!f.checkValidity() && !firstBad) firstBad = f; });
      const pw = form.querySelector('[name=password]'), pw2 = form.querySelector('[name=password2]');
      if (pw && pw2 && pw.value !== pw2.value) { pw2.setCustomValidity('Passwords do not match.'); show(pw2); pw2.setCustomValidity(''); firstBad = firstBad || pw2; }
      if (firstBad) { ev.preventDefault(); firstBad.focus(); }
    });
  });

  /* Live search: fetch + JSON API */
  const form = document.getElementById('search-form');
  const results = document.getElementById('results');
  if (!form || !results) return;
  const count = document.getElementById('result-count'), pager = document.getElementById('pager');
  let timer = null, ctrl = null;

  const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; };

  function card(c) {
    const art = el('article', 'car');
    const a = el('a'); a.href = c.url;
    if (c.image) { const img = el('img', 'thumb'); img.src = c.image; img.alt = c.title; img.loading = 'lazy'; a.appendChild(img); }
    else { const d = el('div', 'thumb noimg', c.title.split(' ')[1]?.slice(0, 2).toUpperCase() || '··'); a.appendChild(d); }
    const body = el('div', 'car-body');
    const h = el('h2'); const ha = el('a', '', c.title); ha.href = c.url; h.appendChild(ha);
    const show = el('a', 'btn btn-sm btn-show', 'Show'); show.href = c.url; show.setAttribute('aria-label', `Show ${c.title}`);
    const eye = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    eye.setAttribute('class', 'icon-eye'); eye.setAttribute('viewBox', '0 0 24 24'); eye.setAttribute('fill', 'none');
    eye.setAttribute('stroke', 'currentColor'); eye.setAttribute('stroke-width', '1.8'); eye.setAttribute('stroke-linecap', 'round');
    eye.setAttribute('stroke-linejoin', 'round'); eye.setAttribute('aria-hidden', 'true');
    const eyePath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    eyePath.setAttribute('d', 'M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z');
    const eyeCenter = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
    eyeCenter.setAttribute('cx', '12'); eyeCenter.setAttribute('cy', '12'); eyeCenter.setAttribute('r', '2.5');
    eye.append(eyePath, eyeCenter); show.prepend(eye);
    body.append(h, el('p', 'price-plate', c.price), el('p', 'muted', `${c.mileage} · by ${c.seller}`), show);
    art.append(a, body);
    return art;
  }

  function params(page) {
    const p = new URLSearchParams(new FormData(form));
    p.delete('page');
    [...p.keys()].forEach(k => { if (p.get(k) === '') p.delete(k); });
    if (page > 1) p.set('p', String(page));
    return p;
  }

  async function load(page = 1) {
    if (ctrl) ctrl.abort();
    ctrl = new AbortController();
    const p = params(page);
    const api = new URLSearchParams(p); api.set('page', 'api'); api.set('action', 'search');
    count.textContent = 'Searching…';
    try {
      const res = await fetch(`${base}/index.php?${api}`, { signal: ctrl.signal, headers: { Accept: 'application/json' } });
      const data = await res.json();
      if (!data.ok) throw new Error(data.error || 'Search failed');
      results.replaceChildren(...data.items.map(card));
      const old = document.getElementById('empty'); if (old) old.remove();
      if (!data.items.length) { const e = el('p', 'empty', 'No cars match those filters. Clear a filter or widen the price range.'); e.id = 'empty'; results.after(e); }
      count.textContent = `${data.total} car${data.total === 1 ? '' : 's'} found`;
      pager.replaceChildren(...Array.from({ length: data.pages }, (_, i) => {
        const a = el('a', i + 1 === data.page ? 'current' : '', String(i + 1)); a.href = '#';
        a.addEventListener('click', ev => { ev.preventDefault(); load(i + 1); });
        return a;
      }));
      const shown = new URLSearchParams(p); shown.set('page', 'cars');
      history.replaceState(null, '', `${base}/index.php?${shown}`);
    } catch (err) {
      if (err.name !== 'AbortError') count.textContent = 'Could not load results. Check your connection and try again.';
    }
  }

  form.addEventListener('submit', ev => { ev.preventDefault(); load(1); });
  form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); });
});
