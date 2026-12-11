/* VALOQ — vanilla JS: reveal, tilt 3D, count-up, filter, configurator, cart helpers */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const idr = n => 'Rp ' + Number(n).toLocaleString('id-ID');

  /* ---- nav & search ---- */
  const toggle = $('.nav-toggle'), nav = $('.main-nav');
  toggle?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });
  const sBtn = $('.search-btn'), sBar = $('.search-bar');
  sBtn?.addEventListener('click', () => {
    const open = sBar.classList.toggle('open');
    sBtn.setAttribute('aria-expanded', open);
    if (open) $('input', sBar).focus();
  });
  addEventListener('keydown', e => { if (e.key === 'Escape') sBar?.classList.remove('open'); });

  /* ---- scroll reveal (mobil "meluncur masuk", kartu fade-up) ---- */
  const io = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      en.target.classList.add('in');
      io.unobserve(en.target);
    });
  }, { threshold: .12 });
  $$('[data-reveal]').forEach(el => {
    const sibs = el.parentElement ? [...el.parentElement.children].filter(c => c.hasAttribute('data-reveal')) : [];
    const i = Math.max(0, sibs.indexOf(el));
    el.style.transitionDelay = Math.min(i, 5) * 90 + 'ms';
    io.observe(el);
  });

  /* ---- count-up ---- */
  const cio = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      const el = en.target, end = parseFloat(el.dataset.count), dec = +(el.dataset.decimals || 0);
      cio.unobserve(el);
      if (reduced) return;
      const t0 = performance.now(), dur = 1400;
      const tick = t => {
        const p = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
        el.textContent = (end * e).toFixed(dec);
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    });
  }, { threshold: .6 });
  $$('[data-count]').forEach(el => cio.observe(el));

  /* ---- tilt 3D untuk semua mobil & produk ---- */
  if (!reduced && matchMedia('(hover:hover)').matches) {
    $$('[data-tilt]').forEach(el => {
      el.addEventListener('mousemove', e => {
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        el.style.setProperty('--ry', (x * 14).toFixed(2) + 'deg');
        el.style.setProperty('--rx', (-y * 10).toFixed(2) + 'deg');
      });
      el.addEventListener('mouseleave', () => {
        el.style.setProperty('--rx', '0deg');
        el.style.setProperty('--ry', '0deg');
      });
    });
  }

  /* ---- hero: mobil ikut gerak pelan saat scroll ---- */
  const heroCar = $('.car-hero');
  if (heroCar && !reduced) {
    addEventListener('scroll', () => {
      const y = Math.min(scrollY, 500);
      heroCar.style.marginLeft = (y * .12).toFixed(1) + 'px';
    }, { passive: true });
  }

  /* ---- lineup: search + chip filter + sort ---- */
  const app = $('#lineup-app');
  if (app) {
    const grid = $('#car-grid'), cards = $$('.car-card', grid), input = $('#model-search'),
      sort = $('#model-sort'), none = $('#no-results'), chips = $$('.chip', app);
    let cat = 'all';
    const apply = () => {
      const q = input.value.trim().toLowerCase();
      let shown = 0;
      cards.forEach(c => {
        const ok = (cat === 'all' || c.dataset.cat === cat) &&
          (!q || c.dataset.name.includes(q) || c.dataset.cat.replace('-', ' ').includes(q));
        if (ok) {
          shown++;
          if (c.classList.contains('hide')) {
            c.classList.remove('hide'); c.classList.add('fade'); void c.offsetWidth;
          }
          c.classList.remove('fade');
        } else if (!c.classList.contains('hide')) {
          c.classList.add('fade');
          setTimeout(() => c.classList.contains('fade') && c.classList.add('hide'), 260);
        }
      });
      none.hidden = shown > 0;
    };
    const order = () => {
      const k = sort.value;
      const val = c => k === 'name' ? c.dataset.name : -parseFloat(c.dataset[k]);
      const list = [...cards];
      if (k !== 'default') list.sort((a, b) => (val(a) > val(b)) - (val(a) < val(b)));
      list.forEach(c => grid.appendChild(c));
    };
    input.addEventListener('input', apply);
    sort.addEventListener('change', order);
    chips.forEach(ch => ch.addEventListener('click', () => {
      chips.forEach(c => c.classList.remove('active'));
      ch.classList.add('active'); cat = ch.dataset.filter; apply();
    }));
    if (app.dataset.initialQ) apply();
  }

  /* ---- configurator ---- */
  const cfg = $('#configurator');
  if (cfg) {
    const colors = JSON.parse(cfg.dataset.colors), engines = JSON.parse(cfg.dataset.engines);
    const stage = $('.car-stage', cfg), out = $('#sum-opts'), sumModel = $('#sum-model');
    const upd = (rev) => {
      const c = $('input[name=color]:checked', cfg).value, e = $('input[name=engine]:checked', cfg).value;
      stage.style.setProperty('--car', colors[c].hex);
      out.textContent = `${colors[c].label.toUpperCase()} / ${engines[e].label}`;
      if (rev) { stage.classList.add('rev'); setTimeout(() => stage.classList.remove('rev'), 1200); }
    };
    $$('input[name=color]', cfg).forEach(i => i.addEventListener('change', () => upd(false)));
    $$('input[name=engine]', cfg).forEach(i => i.addEventListener('change', () => upd(true)));
    $('#cfg-model').addEventListener('change', e => { location.search = '?model=' + e.target.value; });
    upd(false);
  }

  /* ---- product page: warna, qty ---- */
  const pdp = $('#product-page');
  if (pdp) {
    const stage = $('.prod-stage', pdp);
    $$('input[name=color]', pdp).forEach(i => i.addEventListener('change', () => {
      const hex = i.dataset.hex;
      stage.style.setProperty('--p', hex);
      stage.style.setProperty('--logo', hex.toLowerCase() === '#007bff' ? '#fff' : '#007bff');
    }));
    const q = $('[data-qty]', pdp);
    q?.addEventListener('click', e => {
      const b = e.target.closest('button'); if (!b) return;
      const inp = $('input', q);
      inp.value = Math.min(10, Math.max(1, +inp.value + +b.dataset.d));
    });
  }

  /* ---- store: sort ---- */
  const ssort = $('#store-sort');
  if (ssort) {
    const list = $('#products'), items = $$('.product-card', list);
    ssort.addEventListener('change', () => {
      const v = ssort.value, arr = [...items];
      arr.sort((a, b) => v === 'low' ? a.dataset.price - b.dataset.price
        : v === 'high' ? b.dataset.price - a.dataset.price : a.dataset.index - b.dataset.index);
      arr.forEach(c => { c.style.transition = 'none'; c.style.opacity = 0; list.appendChild(c); });
      requestAnimationFrame(() => arr.forEach((c, i) => {
        c.style.transition = `opacity .5s ${i * 70}ms`; c.style.opacity = 1;
      }));
    });
  }

  /* ---- checkout: ongkir realtime ---- */
  const sum = $('#order-summary');
  if (sum && $('#checkout-form')) {
    const sub = +sum.dataset.subtotal, ship = $('#ship-cost'), tot = $('#grand-total');
    const upd = () => {
      const cost = +$('input[name=shipping_method]:checked').dataset.cost;
      ship.textContent = cost ? idr(cost) : 'Free';
      tot.textContent = idr(sub + cost);
    };
    $$('input[name=shipping_method]').forEach(i => i.addEventListener('change', upd));
    upd();
  }

  /* ---- form: fokus ke field error pertama ---- */
  const bad = $('.field.invalid');
  if (bad) { bad.focus({ preventScroll: true }); bad.scrollIntoView({ block: 'center', behavior: 'smooth' }); }
})();
