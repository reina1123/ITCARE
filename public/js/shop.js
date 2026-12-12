(function () {
  var D = window.SHOP, $ = function (id) { return document.getElementById(id); };
  var ICON = {1:'<rect x="5" y="6" width="22" height="15" rx="2"/><path d="M2 25h28"/>',2:'<rect x="6" y="10" width="20" height="12" rx="1.5"/><path d="M10 10V6M16 10V6M22 10V6M10 22v4M16 22v4M22 22v4"/>',3:'<rect x="6" y="8" width="20" height="16" rx="2"/><path d="M11 24v3M21 24v3M11 13h10M11 17h5"/>',4:'<path d="M9 12V5h14v7"/><rect x="4" y="12" width="24" height="10" rx="2"/><rect x="9" y="18" width="14" height="9"/>',5:'<rect x="4" y="17" width="24" height="8" rx="2"/><path d="M9 21h.01M13 21h.01M10 17l-3-8M22 17l3-8"/>',6:'<circle cx="16" cy="16" r="9"/>'};
  var rp = function (n) { return 'Rp' + Number(n).toLocaleString('id-ID'); };
  var tot = function (p) { var s = 0; for (var k in p.stock) s += p.stock[k]; return s; };
  var find = function (id) { return D.products.filter(function (p) { return p.id == id; })[0]; };
  var cat = 0, term = '', sort = 'def', cart = {};
  try { cart = JSON.parse(localStorage.getItem('itcare-cart') || '{}'); } catch (e) {}
  Object.keys(cart).forEach(function (k) { if (!find(k)) delete cart[k]; });
  var save = function () { try { localStorage.setItem('itcare-cart', JSON.stringify(cart)); } catch (e) {} };

  function drawCats() {
    $('cats').innerHTML = [{ id: 0, name: 'Semua' }].concat(D.cats).map(function (c) {
      return '<button class="chip" data-c="' + c.id + '" aria-pressed="' + (c.id === cat) + '">' + c.name + '</button>';
    }).join('') + '<select id="sort" aria-label="Urutkan"><option value="def">Urutkan: Terbaru</option><option value="lo">Harga terendah</option><option value="hi">Harga tertinggi</option></select>';
    $('sort').value = sort;
  }
  function drawGrid() {
    var l = D.products.filter(function (p) { return (!cat || p.cat === cat) && p.name.toLowerCase().indexOf(term) > -1; });
    if (sort === 'lo') l.sort(function (a, b) { return a.price - b.price; });
    if (sort === 'hi') l.sort(function (a, b) { return b.price - a.price; });
    $('grid').innerHTML = l.length ? l.map(function (p) {
      var t = tot(p), cn = D.cats.filter(function (c) { return c.id === p.cat; })[0].name;
      return '<article class="card"><div class="thumb t' + p.cat + '"><span class="tag">Garansi ' + p.war + ' bln</span><svg viewBox="0 0 32 32">' + ICON[p.cat] + '</svg></div>' +
        '<div class="body"><span class="cat">' + cn + ' · ' + p.sku + '</span><h3>' + p.name + '</h3><p>' + (p.desc || '') + '</p>' +
        '<span class="stock ' + (t > 10 ? '' : 'low') + '">' + (t ? 'Stok tersedia: ' + t + ' unit' : 'Stok habis') + '</span>' +
        '<div class="price">' + rp(p.price) + '</div><button class="btn" data-add="' + p.id + '"' + (t ? '' : ' disabled') + '>Tambah ke keranjang</button></div></article>';
    }).join('') : '<div class="empty">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</div>';
  }
  function drawCart() {
    var ids = Object.keys(cart), sum = 0, n = 0;
    $('items').innerHTML = ids.length ? ids.map(function (i) {
      var p = find(i), q = cart[i]; sum += p.price * q; n += q;
      return '<div class="ln"><div class="m t' + p.cat + '"></div><div><b>' + p.name + '</b><small>' + rp(p.price) + '</small><div class="qty"><button data-d="' + i + '" aria-label="Kurangi">−</button><span>' + q + '</span><button data-u="' + i + '" aria-label="Tambah">+</button></div></div><b>' + rp(p.price * q) + '</b></div>';
    }).join('') : '<p style="color:var(--mute);padding:30px 0;text-align:center">Keranjang masih kosong. Pilih produk untuk memulai.</p>';
    $('count').textContent = n; $('total').textContent = rp(sum); $('foot').style.display = ids.length ? 'grid' : 'none'; save();
  }
  var open = function (v) { $('drawer').classList.toggle('on', v); $('scrim').classList.toggle('on', v); };

  document.addEventListener('click', function (e) {
    var t = e.target.closest('button'); if (!t) return;
    if (t.dataset.c !== undefined) { cat = +t.dataset.c; drawCats(); drawGrid(); }
    if (t.dataset.add) { var p = find(t.dataset.add); cart[p.id] = Math.min((cart[p.id] || 0) + 1, tot(p)); $('err').textContent = ''; drawCart(); open(true); }
    if (t.dataset.u) { cart[t.dataset.u] = Math.min(cart[t.dataset.u] + 1, tot(find(t.dataset.u))); drawCart(); }
    if (t.dataset.d) { if (--cart[t.dataset.d] < 1) delete cart[t.dataset.d]; drawCart(); }
  });
  document.addEventListener('change', function (e) { if (e.target.id === 'sort') { sort = e.target.value; drawGrid(); } });
  $('q').addEventListener('input', function (e) { term = e.target.value.trim().toLowerCase(); drawGrid(); });
  $('openCart').onclick = function () { open(true); };
  $('closeCart').onclick = $('scrim').onclick = function () { open(false); };

  $('checkout').onclick = function () {
    if (!D.auth) { location.href = D.loginUrl; return; }
    var btn = $('checkout'); btn.disabled = true; $('err').textContent = '';
    fetch(D.checkoutUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': D.csrf },
      body: JSON.stringify({ store_id: +$('store').value, method: $('pay').value, items: Object.keys(cart).map(function (i) { return { id: +i, qty: cart[i] }; }) })
    }).then(function (r) {
      if (r.status === 401 || r.status === 419) { location.href = D.loginUrl; return null; }
      return r.json().then(function (j) { return { ok: r.ok, j: j }; });
    }).then(function (res) {
      btn.disabled = false; if (!res) return;
      if (!res.ok) { $('err').textContent = (res.j.errors && Object.values(res.j.errors)[0][0]) || res.j.message || 'Pesanan gagal dibuat. Coba lagi.'; return; }
      cart = {}; save(); $('ordno').textContent = res.j.order_number; open(false);
      $('done').classList.add('on'); $('scrim').classList.add('on');
    }).catch(function () { btn.disabled = false; $('err').textContent = 'Koneksi bermasalah. Coba lagi.'; });
  };
  $('closeDone').onclick = function () { location.reload(); };

  $('store').innerHTML = D.stores.map(function (s) { return '<option value="' + s.id + '">' + s.name + '</option>'; }).join('');
  $('storeList').innerHTML = D.stores.map(function (s) { return '<div class="store"><b>' + s.name + '</b><span>' + s.address + ', ' + s.city + '<br>Telp. ' + s.phone + '</span></div>'; }).join('');
  if (!D.auth) $('checkout').textContent = 'Masuk untuk checkout';
  drawCats(); drawGrid(); drawCart();
})();
