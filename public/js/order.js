/* لیست سفارش محلی (LocalStorage) + مودال جزئیات آیتم + جستجو + توست */
(() => {
  'use strict';
  const KEY = 'mb_cart_v1', TKEY = 'mb_table_v1';
  const $ = (s, r = document) => r.querySelector(s);
  const fa = n => Number(n).toLocaleString('fa-IR');
  const read = (k, d) => { try { const v = JSON.parse(localStorage.getItem(k)); return v ?? d; } catch { return d; } };
  const write = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} };

  const sanitize = c => {
    const out = {};
    if (c && typeof c === 'object') for (const [id, i] of Object.entries(c)) {
      if (!i) continue;
      const price = Number(i.price), qty = Math.min(99, Math.floor(Number(i.qty)));
      if (i.name && price >= 0 && qty > 0) out[id] = { id, name: String(i.name).slice(0, 100), price, qty };
    }
    return out;
  };
  let cart = sanitize(read(KEY, {}));

  const els = {
    fab: $('#cartFab'), count: $('#cartCount'), fabTotal: $('#cartFabTotal'), list: $('#cartList'),
    empty: $('#cartEmpty'), total: $('#cartTotal'), clear: $('#cartClear'), table: $('#cartTable'), toast: $('#mbToast'),
  };
  const items = () => Object.values(cart);
  const totalPrice = () => items().reduce((s, i) => s + i.price * i.qty, 0);
  const totalCount = () => items().reduce((s, i) => s + i.qty, 0);

  let tt;
  const toast = (msg, err = false) => {
    if (!els.toast || !msg) return;
    els.toast.textContent = msg;
    els.toast.classList.toggle('err', err);
    els.toast.classList.add('show');
    clearTimeout(tt); tt = setTimeout(() => els.toast.classList.remove('show'), 2200);
  };
  const buzz = () => navigator.vibrate && navigator.vibrate(12);

  const save = () => { write(KEY, cart); render(); };

  function render() {
    const n = totalCount();
    if (els.fab) {
      els.fab.hidden = n === 0;
      els.count.textContent = fa(n);
      els.fabTotal.textContent = fa(totalPrice());
    }
    document.querySelectorAll('[data-add-to-cart]').forEach(b => {
      const q = cart[b.dataset.id]?.qty || 0;
      b.classList.toggle('is-added', q > 0);
      const l = b.querySelector('.mb-add-label');
      if (l) l.textContent = q ? `در سفارش (${fa(q)})` : 'اضافه به سفارش';
    });
    if (!els.list) return;
    els.total.textContent = fa(totalPrice());
    els.empty.hidden = n > 0;
    els.clear.hidden = n === 0;
    els.list.replaceChildren(...items().map(line));
  }

  function el(tag, cls, text) {
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text != null) e.textContent = text;
    return e;
  }
  function btn(act, id, icon, cls) {
    const b = el('button', cls || 'mb-step'); b.type = 'button';
    b.dataset.act = act; b.dataset.id = id; b.setAttribute('aria-label', act);
    b.innerHTML = `<i class="bi ${icon}"></i>`;
    return b;
  }
  function line(i) {
    const li = el('li', 'mb-line');
    const info = el('div', 'mb-line-info');
    info.append(el('div', 'mb-line-name', i.name), el('small', 'mb-line-unit', `${fa(i.price)} × ${fa(i.qty)}`));
    const step = el('div', 'mb-stepper');
    step.append(btn('plus', i.id, 'bi-plus-lg'), el('span', 'mb-qty', fa(i.qty)), btn('minus', i.id, 'bi-dash-lg'));
    const sum = el('div', 'mb-line-sum', fa(i.price * i.qty));
    li.append(info, step, sum, btn('remove', i.id, 'bi-x-lg', 'mb-step mb-step-del'));
    return li;
  }

  function add(d) {
    const id = String(d.id);
    if (!id || !d.name || !(d.price >= 0)) return;
    const cur = cart[id];
    cart[id] = { id, name: d.name, price: d.price, qty: Math.min(99, (cur?.qty || 0) + 1) };
    save(); buzz(); toast(`«${d.name}» به سفارش اضافه شد`);
  }
  const change = (id, delta) => {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty < 1) delete cart[id]; else cart[id].qty = Math.min(99, cart[id].qty);
    save(); buzz();
  };

  // قیمت/نام تازه‌ی صفحه جایگزین مقدار قدیمی LocalStorage می‌شود
  document.querySelectorAll('[data-add-to-cart][data-id]').forEach(b => {
    const i = cart[b.dataset.id], p = Number(b.dataset.price);
    if (i && b.dataset.name && p >= 0) { i.name = b.dataset.name; i.price = p; }
  });

  els.list?.addEventListener('click', e => {
    const b = e.target.closest('[data-act]'); if (!b) return;
    const { act, id } = b.dataset;
    if (act === 'plus') change(id, 1);
    else if (act === 'minus') change(id, -1);
    else if (act === 'remove') { delete cart[id]; save(); }
  });
  els.clear?.addEventListener('click', () => { if (confirm('همه آیتم‌های سفارش پاک شود؟')) { cart = {}; save(); } });

  // شماره میز (از QR با ?table=N یا ورود دستی)
  const q = new URLSearchParams(location.search).get('table');
  if (q && /^\d{1,3}$/.test(q)) write(TKEY, q);
  if (els.table) {
    els.table.value = read(TKEY, '') || '';
    els.table.addEventListener('input', () => write(TKEY, els.table.value.replace(/\D/g, '').slice(0, 3)));
  }

  // مودال مشترک جزئیات آیتم
  const itemModalEl = $('#itemModal');
  const openItem = card => {
    const d = card.dataset;
    $('#imImg').src = d.img; $('#imImg').alt = d.name;
    $('#imName').textContent = d.name;
    $('#imPrice').textContent = fa(d.price) + ' تومان';
    $('#imDesc').textContent = d.desc || 'توضیحاتی برای این آیتم ثبت نشده است.';
    Object.assign($('#imAdd').dataset, { id: d.id, name: d.name, price: d.price });
    render();
    bootstrap.Modal.getOrCreateInstance(itemModalEl).show();
  };

  document.addEventListener('click', e => {
    const a = e.target.closest('[data-add-to-cart]');
    if (a) {
      const d = a.dataset;
      add({ id: d.id, name: d.name, price: Number(d.price) });
      a.classList.remove('pop'); void a.offsetWidth; a.classList.add('pop');
      return;
    }
    const card = e.target.closest('[data-open-item]');
    if (card && itemModalEl) openItem(card);
  });
  document.addEventListener('keydown', e => {
    if ((e.key === 'Enter' || e.key === ' ') && e.target.matches('[data-open-item]') && itemModalEl) { e.preventDefault(); openItem(e.target); }
  });

  // جستجو
  const search = $('#itemSearch');
  search?.addEventListener('input', () => {
    const v = search.value.trim().toLowerCase();
    let shown = 0;
    document.querySelectorAll('[data-open-item]').forEach(c => {
      const ok = !v || c.dataset.search.toLowerCase().includes(v);
      c.hidden = !ok; if (ok) shown++;
    });
    const nr = $('#noResult'); if (nr) nr.hidden = shown > 0;
  });

  // پیام‌های Flash (موفق/خطا)
  const f = $('#flash');
  if (f) { toast(f.dataset.error, true); if (!f.dataset.error) toast(f.dataset.success); }

  render();
  window.addEventListener('storage', ev => { if (ev.key === KEY) { cart = sanitize(read(KEY, {})); render(); } });
})();
