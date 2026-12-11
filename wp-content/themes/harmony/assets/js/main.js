(function () {
  'use strict';

  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var esc = function (s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  };
  var m = function (t) { var p = String(t).split(':'); return (+p[0]) * 60 + (+p[1] || 0); };
  var hm = function (x) { return Math.floor(x / 60) + ':' + String(x % 60).padStart(2, '0'); };
  var t = function (s) { return String(s).replace(/^0(\d)/, '$1'); };
  var now = new Date();
  var nowM = now.getHours() * 60 + now.getMinutes();
  var pad = function (n) { return String(n).padStart(2, '0'); };
  var todayStr = now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate());

  /* ---------- hlavička ---------- */
  var hdr = $('#hdr');
  var isHome = document.body.classList.contains('home');
  var setHdr = function () {
    if (hdr) document.documentElement.style.setProperty('--hdr', (hdr.offsetHeight + 16) + 'px');
  };
  setHdr();
  addEventListener('resize', setHdr);
  if (hdr && isHome) {
    var onScroll = function () {
      // nad úvodem tmavé matné pozadí hned po prvním posunu (nic pod hlavičkou neprosvítá), za úvodem světlé
      var hero = document.querySelector('main > section');
      var heroEnd = hero ? hero.offsetTop + hero.offsetHeight - hdr.offsetHeight : innerHeight * 0.75;
      hdr.classList.toggle('dark', scrollY > 8 && scrollY <= heroEnd);
      hdr.classList.toggle('solid', scrollY > heroEnd);
    };
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---------- mobilní menu ---------- */
  var menu = $('#menu');
  var menuBtn = $('.menu-btn');
  if (menu && menuBtn) {
    menuBtn.addEventListener('click', function () {
      var o = menu.classList.toggle('open');
      menuBtn.setAttribute('aria-expanded', o);
      hdr.classList.add('solid');
    });
    $$('#menu > li.has > a').forEach(function (a) {
      a.addEventListener('click', function (e) {
        if (innerWidth > 1080) return;
        e.preventDefault();
        var li = a.parentElement;
        $$('#menu > li.open').forEach(function (x) { if (x !== li) x.classList.remove('open'); });
        li.classList.toggle('open');
      });
    });
    $$('#menu .drop a, #menu > li:not(.has) > a').forEach(function (a) {
      a.addEventListener('click', function () { menu.classList.remove('open'); });
    });
  }

  /* ---------- lišta se změnou ---------- */
  var alertEl = $('#alert');
  if (alertEl) {
    var key = 'harmony-alert:' + alertEl.textContent.trim().length + ':' + todayStr;
    try {
      if (sessionStorage.getItem(key)) { alertEl.remove(); document.body.classList.remove('has-alert'); setHdr(); }
    } catch (e) {}
    var close = $('#alertClose');
    if (close) close.addEventListener('click', function () {
      alertEl.remove();
      document.body.classList.remove('has-alert');
      setHdr();
      try { sessionStorage.setItem(key, '1'); } catch (e) {}
    });
  }

  /* ---------- panel Dnes: proběhlé lekce ztlumit (stránka může být z cache) ---------- */
  var today = $('.today');
  if (today && today.dataset.today === todayStr) {
    var items = $$('.upcoming li[data-start]', today);
    var left = 0;
    items.forEach(function (li) {
      var past = m(li.dataset.end) <= nowM;
      li.classList.toggle('past', past);
      if (!past && !li.classList.contains('cancel')) left++;
    });
    var title = $('.today-title', today);
    if (title && items.length) title.textContent = 'Lekce dnes · ' + (left ? 'zbývá ' + left + ' z ' + items.length : 'dnes už žádná');
  }

  /* ---------- skupinové lekce: filtr ---------- */
  var chips = $('#vchips');
  var setV = function (v) {
    if (!chips) return;
    $$('button', chips).forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.v === v); });
    $$('#lgrid .lc').forEach(function (c) {
      c.classList.toggle('hide', !!v && (' ' + c.dataset.cats + ' ').indexOf(' ' + v + ' ') === -1);
    });
  };
  if (chips) $$('button', chips).forEach(function (b) {
    b.addEventListener('click', function () { setV(b.dataset.v); selCat = b.dataset.v || null; if (S) { renderFilters(); renderSched(); } });
  });

  /* ---------- trenéři: filtr ---------- */
  var pchips = $('#pchips');
  if (pchips) $$('button', pchips).forEach(function (b) {
    b.addEventListener('click', function () {
      var r = b.dataset.r;
      $$('button', pchips).forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
      $$('.people .person').forEach(function (p) {
        p.hidden = !!r && (' ' + p.dataset.roles + ' ').indexOf(' ' + r + ' ') === -1;
      });
    });
  });

  /* ---------- ceník ---------- */
  $$('.toggle button').forEach(function (b) {
    b.addEventListener('click', function () {
      $$('.toggle button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
      $$('.prices').forEach(function (p) { p.hidden = p.dataset.who !== b.dataset.who; });
    });
  });

  /* ---------- rozvrh ---------- */
  var dataEl = $('#harmony-schedule');
  var S = null;
  try { S = dataEl ? JSON.parse(dataEl.textContent) : null; } catch (e) { S = null; }
  var selCat = null;
  var selDay = null;
  var dayBeforeFilter = null;

  if (S && S.days && S.days.length) {
    var todayIdx = S.days.findIndex(function (d) { return d.date === todayStr; });
    selDay = todayIdx >= 0 ? todayIdx : 0;
    renderDays();
    renderFilters();
    renderSched();
  }

  function renderDays() {
    var el = $('#days');
    el.innerHTML = S.days.map(function (d, i) {
      return '<button type="button" role="tab" aria-selected="' + (i === selDay) + '" data-i="' + i + '"><b>' + esc(d.short) + '</b><span>' + esc(d.dm) + '</span></button>';
    }).join('') + '<button type="button" role="tab" class="wk-btn" aria-selected="' + (selDay === 'week') + '" data-i="week"><b>Celý týden</b></button>';
    $$('button', el).forEach(function (b) {
      b.addEventListener('click', function () { selDay = b.dataset.i === 'week' ? 'week' : +b.dataset.i; dayBeforeFilter = null; renderDays(); renderSched(); });
    });
  }

  function renderFilters() {
    var el = $('#filters');
    el.innerHTML = Object.keys(S.cats).map(function (k) {
      return '<button type="button" class="c-' + esc(k) + '" aria-pressed="' + (selCat === k) + '" data-c="' + esc(k) + '"><span class="sw"></span>' + esc(S.cats[k]) + '</button>';
    }).join('');
    $$('[data-c]', el).forEach(function (b) {
      b.addEventListener('click', function () {
        selCat = selCat === b.dataset.c ? null : b.dataset.c;
        // Filtr skupiny ukazuje celý týden; po zrušení filtru zpět na den, který byl vybraný
        if (selCat && selDay !== 'week') { dayBeforeFilter = selDay; selDay = 'week'; }
        else if (!selCat && dayBeforeFilter !== null) { selDay = dayBeforeFilter; dayBeforeFilter = null; }
        renderDays();
        renderFilters();
        renderSched();
      });
    });
  }

  function lessonFlag(s) {
    return s.flag ? '<span class="flag">' + esc(s.flag) + '</span>' : '';
  }

  // Celý týden: sedm sloupců (na mobilu seznam po dnech)
  function renderWeek() {
    var match = function (s) { return !selCat || (s.cats || []).indexOf(selCat) !== -1; };
    var h = '<div class="wk-grid">';
    var l = '';
    S.days.forEach(function (day) {
      var isToday = day.date === todayStr;
      var list = day.items.slice().sort(function (a, b) { return m(a.start) - m(b.start); });
      h += '<div class="wk-col' + (isToday ? ' wk-today' : '') + (day.date < todayStr ? ' gone' : '') + '"><div class="wk-dh">' + esc(day.short) + ' <span>' + (isToday ? 'dnes' : esc(day.dm)) + '</span></div>';
      l += '<li class="wk-lh' + (isToday ? ' wk-today' : '') + '">' + esc(day.short) + ' ' + esc(day.dm) + (isToday ? ' · dnes' : '') + '</li>';
      if (!list.length) {
        h += '<p class="wk-empty">' + (day.closed ? 'Zavřeno.' : 'Bez lekcí.') + '</p>';
        l += '<li class="empty" style="display:block">' + (day.closed ? 'Zavřeno.' : 'Bez lekcí.') + '</li>';
      }
      list.forEach(function (s) {
        var past = (isToday && m(s.end) <= nowM) || day.date < todayStr;
        var cls = 'wk-ls c-' + ((s.cats && s.cats[0]) || 'none') + ' st-' + s.status + (past ? ' past' : '') + (match(s) ? '' : ' dim');
        var tag = s.status === 'cancel' || past ? 'div' : 'a';
        var who = s.status === 'normal' ? [s.who, s.room && s.room !== 'Sál 1' ? s.room.toLowerCase() : ''].filter(Boolean).join(' · ') : '';
        h += '<' + tag + ' class="' + cls + '"' + (tag === 'a' ? ' href="' + esc(s.book) + '"' : '') + ' title="' + esc(s.name + ', ' + t(s.start) + '–' + t(s.end) + (s.who ? ', ' + s.who : '') + (s.note ? ' – ' + s.note : '')) + '">' +
          '<b>' + esc(t(s.start)) + '</b><em>' + esc(s.name) + '</em>' + (who ? '<small>' + esc(who) + '</small>' : '') + lessonFlag(s) + '</' + tag + '>';
        if (match(s)) {
          l += '<li class="st-' + esc(s.status) + (past ? ' past' : '') + '"><span class="t">' + esc(t(s.start)) + '</span>' +
            '<span class="n c-' + ((s.cats && s.cats[0]) || 'none') + '"><span class="sw"></span>' + esc(s.name) + lessonFlag(s) + '</span>' +
            '<span class="w">' + esc([s.who, (s.room || '').toLowerCase()].filter(Boolean).join(', ')) + '</span>' +
            (past || s.status === 'cancel' ? '' : '<a class="btn sm" href="' + esc(s.book) + '">Rezervovat</a>') + '</li>';
        }
      });
      h += '</div>';
    });
    $('#board').innerHTML = h + '</div>';
    $('#board').classList.add('is-week');
    $('#list').innerHTML = l;
  }

  function renderSched() {
    if (selDay === 'week') { renderWeek(); return; }
    $('#board').classList.remove('is-week');
    var day = S.days[selDay];
    var list = day.items.slice().sort(function (a, b) { return m(a.start) - m(b.start); });
    var isToday = day.date === todayStr;
    var isPast = function (s) { return (isToday && m(s.end) <= nowM) || day.date < todayStr; };
    var match = function (s) { return !selCat || (s.cats || []).indexOf(selCat) !== -1; };
    var catClass = function (s) { return 'c-' + ((s.cats && s.cats[0]) || 'none'); };

    // Časová osa se zkrácenými pauzami (úseky bez lekcí delší než hodina)
    var segs = [], cur = null;
    list.forEach(function (s) {
      var a = m(s.start), e = m(s.end);
      if (cur && a - cur[1] <= 60) cur[1] = Math.max(cur[1], e);
      else { cur = [Math.floor(a / 60) * 60, e]; segs.push(cur); }
    });
    var GAP = 28;
    var total = segs.reduce(function (acc, g) { return acc + g[1] - g[0]; }, 0) + GAP * Math.max(segs.length - 1, 0) || 1;
    var map = [], x = 0;
    segs.forEach(function (g, i) { if (i) x += GAP; map.push([g[0], g[1], x]); x += g[1] - g[0]; });
    var X = function (tt) {
      var g = map.find(function (g) { return tt >= g[0] && tt <= g[1]; });
      return g ? (g[2] + tt - g[0]) / total * 100 : null;
    };
    var inner = function (p) { return 'calc(112px + (100% - 134px) * ' + (p / 100) + ')'; };

    var h = '<div class="axis">';
    map.forEach(function (g) { for (var tt = Math.ceil(g[0] / 60) * 60; tt <= g[1]; tt += 60) h += '<span style="left:' + ((g[2] + tt - g[0]) / total * 100) + '%">' + (tt / 60) + ':00</span>'; });
    h += '</div><div class="grid-lines">';
    map.forEach(function (g) { for (var tt = Math.ceil(g[0] / 60) * 60; tt <= g[1]; tt += 60) h += '<i style="left:' + ((g[2] + tt - g[0]) / total * 100) + '%"></i>'; });
    h += '</div>';
    map.slice(1).forEach(function (g, i) {
      var l = (map[i][2] + map[i][1] - map[i][0]) / total * 100;
      h += '<div class="pgap" style="left:calc(' + inner(l) + ' + 3px);width:calc((100% - 134px) * ' + (GAP / total) + ' - 6px)">pauza</div>';
    });

    var rooms = S.rooms.filter(function (r) { return list.some(function (s) { return s.room === r; }); });
    if (list.some(function (s) { return !s.room; })) rooms.push('');
    rooms.forEach(function (r) {
      h += '<div class="lane" data-room="' + esc(r || 'Ostatní') + '">';
      list.filter(function (s) { return s.room === r; }).forEach(function (s) {
        var a = m(s.start), d = m(s.end) - a;
        var cls = 'block ' + catClass(s) + ' st-' + s.status + (isPast(s) ? ' past' : '') + (match(s) ? '' : ' dim');
        var tip = s.name + ', ' + t(s.start) + '–' + t(s.end) + (s.who ? ', ' + s.who : '') + (s.flag ? ' · ' + s.flag : '') + (s.note ? ' – ' + s.note : '');
        var href = s.status === 'cancel' ? '' : ' href="' + esc(s.book) + '"';
        h += '<a class="' + cls + '"' + href + ' style="left:' + X(a) + '%;width:calc(' + (d / total * 100) + '% - 4px)" title="' + esc(tip) + '">' +
          '<span class="bt">' + esc(t(s.start)) + '</span><span class="bn">' + esc(s.name) + '</span>' +
          (s.flag ? '<span class="flag">' + esc(s.flag) + '</span>' : '<span class="bl">' + esc(s.who) + '</span>') + '</a>';
      });
      h += '</div>';
    });
    if (!list.length) h += '<p class="empty">' + (day.closed ? 'Klub je tento den zavřený.' : 'Tento den nejsou žádné lekce. Posilovna a open gym jsou otevřené podle provozní doby.') + '</p>';
    var nx = isToday ? X(nowM) : null;
    if (nx !== null) h += '<div class="nowline" style="left:' + inner(nx) + '" data-t="' + hm(nowM) + '"></div>';
    $('#board').innerHTML = h;

    // Seznam (mobil)
    var l = list.filter(match);
    $('#list').innerHTML = l.length ? l.map(function (s) {
      var past = isPast(s);
      return '<li class="st-' + esc(s.status) + (past ? ' past' : '') + '"><span class="t">' + esc(t(s.start)) + '</span>' +
        '<span class="n ' + catClass(s) + '"><span class="sw"></span>' + esc(s.name) + (s.flag ? '<span class="flag">' + esc(s.flag) + '</span>' : '') + '</span>' +
        '<span class="w">' + esc([s.who, (s.room || '').toLowerCase()].filter(Boolean).join(', ')) + '</span>' +
        (s.note ? '<span class="note-l">' + esc(s.note) + '</span>' : '') +
        (past || s.status === 'cancel' ? '' : '<a class="btn sm" href="' + esc(s.book) + '">Rezervovat</a>') + '</li>';
    }).join('') : '<li class="empty" style="display:block">' + (list.length ? 'Žádná lekce z výběru. Zkuste jiný den nebo zrušte filtr.' : 'Tento den nejsou žádné lekce.') + '</li>';
  }
})();

/* Mapa na stránce Kontakt: iframe až po kliknutí (bez cookies Googlu předem). */
document.querySelectorAll('.map[data-src]').forEach(function (m) {
    var b = m.querySelector('.map-load');
    if (!b) return;
    b.addEventListener('click', function () {
        var f = document.createElement('iframe');
        f.src = m.dataset.src;
        f.title = 'Mapa – Harmony Sport & Relax Club';
        f.loading = 'lazy';
        m.innerHTML = '';
        m.classList.add('loaded');
        m.appendChild(f);
    });
});

/* Po načtení obrázků se stránka posune – u kotvy v adrese dorovnáme pozici. */
window.addEventListener('load', function () {
    if (!location.hash || location.hash.length < 2) return;
    var t = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (!t) return;
    // obsah nad kotvou se ještě dorenderovává (rozvrh, panel „dnes“) – dorovnat dvakrát, bez animace
    var go = function () { t.scrollIntoView({ behavior: 'instant', block: 'start' }); };
    requestAnimationFrame(go);
    setTimeout(go, 450);
});

/* Galerie: filtr kategorií */
(function () {
    var chips = document.getElementById('galchips');
    if (!chips) return;
    chips.addEventListener('click', function (e) {
        var b = e.target.closest('button');
        if (!b) return;
        chips.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
        var g = b.dataset.g;
        document.querySelectorAll('#gal .gal-i').forEach(function (a) {
            a.hidden = !!g && (' ' + a.dataset.cats + ' ').indexOf(' ' + g + ' ') === -1;
        });
    });
})();

/* Prohlížeč fotek: odkazy s data-lb, fotky v pásu pod nadpisem a náhledy u lekcí */
(function () {
    var sel = 'a[data-lb], .pband a, .thumbs a';
    if (!document.querySelector(sel)) return;
    var lb = document.createElement('div');
    lb.className = 'lb';
    lb.hidden = true;
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.innerHTML = '<img alt=""><button type="button" class="lb-x" aria-label="Zavřít">×</button><button type="button" class="lb-p" aria-label="Předchozí">‹</button><button type="button" class="lb-n" aria-label="Další">›</button><div class="lb-c"></div>';
    document.body.appendChild(lb);
    var img = lb.querySelector('img'), cap = lb.querySelector('.lb-c'), list = [], i = 0;
    function show() {
        var a = list[i];
        img.src = a.href;
        img.alt = (a.querySelector('img') || {}).alt || '';
        cap.textContent = (img.alt ? img.alt + ' · ' : '') + (i + 1) + ' / ' + list.length;
    }
    function close() { lb.hidden = true; img.src = ''; document.body.style.overflow = ''; }
    document.addEventListener('click', function (e) {
        var a = e.target.closest(sel);
        if (!a || e.metaKey || e.ctrlKey) return;
        e.preventDefault();
        var group = a.closest('.gal, .pband, .thumbs') || document;
        list = Array.prototype.filter.call(group.querySelectorAll(sel), function (x) { return !x.hidden; });
        i = Math.max(0, list.indexOf(a));
        show();
        lb.hidden = false;
        document.body.style.overflow = 'hidden';
    });
    lb.querySelector('.lb-x').onclick = close;
    lb.querySelector('.lb-p').onclick = function () { i = (i - 1 + list.length) % list.length; show(); };
    lb.querySelector('.lb-n').onclick = function () { i = (i + 1) % list.length; show(); };
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
        if (lb.hidden) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') lb.querySelector('.lb-p').click();
        if (e.key === 'ArrowRight') lb.querySelector('.lb-n').click();
    });
})();

/* Dárkové poukazy: živý náhled */
(function () {
    var f = document.getElementById('voform'), vc = document.getElementById('vc');
    if (!f || !vc) return;
    var money = function (n) { return n.toLocaleString('cs-CZ').replace(/ /g, ' ') + ' Kč'; };
    var set = function (k, v) { var e = vc.querySelector('[data-f="' + k + '"]'); if (e) e.textContent = v; };
    function update() {
        var kind = f.querySelector('[name=kind]:checked').value;
        f.querySelectorAll('.vo-kind').forEach(function (b) { b.hidden = b.dataset.kind !== kind; });
        var label, value = 0;
        if (kind === 'service') {
            var s = f.querySelector('[name=service]:checked');
            if (!s) { s = f.querySelector('[name=service]'); if (s) s.checked = true; }
            label = s ? s.dataset.label : ''; value = s ? +s.dataset.value : 0;
        } else {
            var a = f.querySelector('[name=amount]:checked');
            var custom = a && a.value === '-1';
            f.querySelector('.vo-custom').hidden = !custom;
            value = custom ? (+f.querySelector('[name=amount_custom]').value || 0) : +a.value;
            label = 'Na libovolné služby klubu';
        }
        set('label', label); set('value', money(value));
        document.getElementById('vo-total').textContent = money(value);
        var d = f.querySelector('[name=design]:checked').value;
        vc.className = 'vc vc-' + d;
        var to = f.to.value.trim(), from = f.from.value.trim();
        set('to', to); set('from', from);
        vc.querySelector('[data-f="to-wrap"]').hidden = !to;
        vc.querySelector('[data-f="from-wrap"]').hidden = !from;
        set('message', f.message.value);
        document.getElementById('msgc').textContent = 160 - f.message.value.length;
    }
    f.addEventListener('input', update);
    f.addEventListener('change', update);
    update();
})();

/* Trenéři: filtr podle kotvy v adrese (#zavodnik, #personal, #lektor, #maser) – odkazy z menu */
(function () {
    var c = document.getElementById('pchips');
    if (!c) return;
    var pick = function () {
        var r = location.hash.slice(1);
        var b = r && c.querySelector('button[data-r="' + r + '"]');
        if (b) b.click();
    };
    pick();
    addEventListener('hashchange', pick);
})();

// Hero: střídání fotek (Harmony → Fotky úvodu)
(function () {
  var bg = document.querySelector('.hero-bg.has-photos');
  if (!bg) return;
  var ph = bg.querySelectorAll('.hero-ph');
  if (ph.length < 2 || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var i = 0, ms = (parseInt(bg.dataset.interval, 10) || 3) * 1000;
  setInterval(function () {
    if (document.hidden) return;
    var n = Math.floor(Math.random() * (ph.length - 1));
    if (n >= i) n++; // náhodně, ale nikdy stejná fotka dvakrát po sobě
    var next = ph[n];
    if (!next.complete) { next.loading = 'eager'; return; }
    ph[i].classList.remove('on');
    i = n;
    void next.offsetWidth;
    next.classList.add('on');
  }, ms);
  // dotáhnout další fotky po načtení stránky
  addEventListener('load', function () { ph.forEach(function (im) { im.loading = 'eager'; }); });
})();

// Odkazy mimo náš web (Memberzone, Facebook, Instagram, mapy…) otevírat v novém okně
(function () {
  function mark(a) {
    if (!a.href || a.target || /^(mailto|tel|javascript):/i.test(a.getAttribute('href') || '')) return;
    try {
      var u = new URL(a.href, location.href);
      if (u.host && u.host !== location.host) {
        a.target = '_blank';
        a.rel = ((a.rel || '') + ' noopener').trim();
      }
    } catch (e) {}
  }
  document.querySelectorAll('a[href]').forEach(mark);
})();
