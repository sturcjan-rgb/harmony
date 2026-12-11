// Souhlas s cookies: lišta, uložení volby, Google Analytics 4 až po souhlasu.
(function () {
  var KEY = 'harmony_consent';
  var cfg = window.HARMONY_CONSENT || {};
  var box = document.getElementById('consent');
  if (!box) return;

  function get() {
    var m = document.cookie.match(/(?:^|; )harmony_consent=([^;]*)/);
    return m ? decodeURIComponent(m[1]) : '';
  }
  function set(v) {
    var secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = KEY + '=' + encodeURIComponent(v) + '; Max-Age=' + 60 * 60 * 24 * 365 + '; Path=/; SameSite=Lax' + secure;
  }

  var gaLoaded = false;
  function loadGA() {
    if (gaLoaded || !cfg.ga) return;
    gaLoaded = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { dataLayer.push(arguments); };
    gtag('js', new Date());
    gtag('config', cfg.ga, { anonymize_ip: true });
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.ga);
    document.head.appendChild(s);
  }
  // Po odvolání souhlasu smažeme cookies GA (_ga, _ga_*) na této doméně
  function clearGA() {
    document.cookie.split('; ').forEach(function (c) {
      var n = c.split('=')[0];
      if (/^_ga/.test(n)) {
        var host = location.hostname.replace(/^www\./, '');
        ['', '; Domain=.' + host, '; Domain=' + location.hostname].forEach(function (d) {
          document.cookie = n + '=; Max-Age=0; Path=/' + d;
        });
      }
    });
  }

  var opts = box.querySelector('.consent-opts');
  var chk = document.getElementById('consent-analytics');
  var saveBtn = box.querySelector('[data-consent="save"]');
  var moreBtn = box.querySelector('[data-consent="settings"]');

  function open(withSettings) {
    var v = get();
    chk.checked = v === 'analytics';
    opts.hidden = !withSettings;
    saveBtn.hidden = !withSettings;
    moreBtn.hidden = !!withSettings;
    box.hidden = false;
  }
  function choose(v) {
    var before = get();
    set(v);
    box.hidden = true;
    if (v === 'analytics') loadGA();
    else if (before === 'analytics') { clearGA(); location.reload(); }
  }

  box.addEventListener('click', function (e) {
    var b = e.target.closest('[data-consent]');
    if (!b) return;
    var a = b.getAttribute('data-consent');
    if (a === 'all') choose('analytics');
    else if (a === 'necessary') choose('necessary');
    else if (a === 'settings') open(true);
    else if (a === 'save') choose(chk.checked ? 'analytics' : 'necessary');
  });
  document.addEventListener('click', function (e) {
    var l = e.target.closest('.js-consent');
    if (!l) return;
    e.preventDefault();
    open(true);
  });

  var v = get();
  if (v === 'analytics') loadGA();
  else if (!v) open(false);
})();
