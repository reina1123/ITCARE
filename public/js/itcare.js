(function () {
  // Sidebar (mobile)
  var sb = document.getElementById('sidebar'), sc = document.getElementById('scrim'), bg = document.getElementById('burger');
  function open() { sb.classList.add('open'); sc.classList.add('open'); bg.setAttribute('aria-expanded', 'true'); }
  function close() { sb.classList.remove('open'); sc.classList.remove('open'); bg.setAttribute('aria-expanded', 'false'); }
  if (sb && bg && sc) {
    bg.addEventListener('click', open);
    sc.addEventListener('click', close);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
  }

  // Tampilkan / sembunyikan kata sandi
  document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-toggle-pass'));
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
      btn.classList.toggle('on', show);
    });
  });

  // Indikator kekuatan kata sandi (halaman daftar)
  var pw = document.getElementById('password'), meter = document.getElementById('meter');
  if (pw && meter) {
    var labels = ['', 'Lemah', 'Cukup', 'Baik', 'Kuat'], txt = document.getElementById('meter-text');
    pw.addEventListener('input', function () {
      var v = pw.value, s = 0;
      if (v.length >= 8) s++;
      if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
      if (/\d/.test(v)) s++;
      if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) s++;
      if (!v) s = 0;
      meter.setAttribute('data-level', s);
      txt.textContent = labels[s];
    });
  }
})();
