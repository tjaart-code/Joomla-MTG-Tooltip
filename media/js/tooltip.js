(() => {
  const tip = document.createElement('div');
  tip.className = 'mtg-tip';
  tip.hidden = true;
  document.body.appendChild(tip);

  const cache = new Map();
  let active = null, timer = null, last = 0;

  function place(el) {
    const r = el.getBoundingClientRect();
    const w = tip.offsetWidth, h = tip.offsetHeight;
    let x = r.right + 12;
    if (x + w > innerWidth - 8) x = Math.max(8, r.left - w - 12);
    const y = Math.max(8, Math.min(r.top + r.height / 2 - h / 2, innerHeight - h - 8));
    tip.style.left = x + 'px';
    tip.style.top = y + 'px';
  }

  function load(name) {
    const img = new Image();
    img.alt = name;
    img.onerror = () => {
      cache.delete(name);
      if (active && active.dataset.card === name) {
        tip.textContent = 'Card not found: ' + name;
        place(active);
      }
    };
    img.onload = () => { if (active && active.dataset.card === name) place(active); };
    img.src = 'https://api.scryfall.com/cards/named?format=image&version=normal&fuzzy=' + encodeURIComponent(name);
    cache.set(name, img);
    return img;
  }

  function show(el) {
    hide();
    active = el;
    const name = el.dataset.card;
    // Short hover delay, and at least 500 ms between new Scryfall requests
    const wait = cache.has(name) ? 0 : Math.max(150, last + 500 - Date.now());
    timer = setTimeout(() => {
      if (!cache.has(name)) last = Date.now();
      tip.replaceChildren(cache.get(name) || load(name));
      tip.hidden = false;
      place(el);
    }, wait);
  }

  function hide() {
    clearTimeout(timer);
    active = null;
    tip.hidden = true;
  }

  const card = e => e.target.closest && e.target.closest('.mtg-card');
  document.addEventListener('mouseover', e => { const c = card(e); if (c && c !== active) show(c); });
  document.addEventListener('mouseout', e => { if (card(e)) hide(); });
  document.addEventListener('focusin', e => { const c = card(e); if (c) show(c); });
  document.addEventListener('focusout', hide);
  document.addEventListener('click', e => { const c = card(e); if (c) { if (c !== active) show(c); } else hide(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') hide(); });
  addEventListener('scroll', hide, { passive: true });
})();
