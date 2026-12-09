(function () {
  'use strict';

  // Přidání řádku z <template> (rozvrh, výjimky).
  document.addEventListener('click', function (e) {
    var add = e.target.closest('.harmony-add-row');
    if (add) {
      var tpl = document.getElementById(add.dataset.template);
      var target = document.querySelector(add.dataset.target);
      var idx = 'n' + Date.now();
      var html = tpl.innerHTML.replace(/__i__/g, idx);
      var tmp = document.createElement('tbody');
      tmp.innerHTML = html.trim();
      var row = tmp.firstElementChild;
      // Nový řádek rozvrhu dostane den podle aktivního filtru.
      var active = document.querySelector('.harmony-day-filter.is-active');
      if (active && active.dataset.day !== 'all') {
        var cb = row.querySelector('.harmony-days input[value="' + active.dataset.day + '"]');
        if (cb) cb.checked = true;
        syncDays(row);
      }
      target.appendChild(row);
      initRow(row);
      var first = row.querySelector('input:not([type=hidden]), select');
      if (first) first.focus();
      return;
    }

    var dup = e.target.closest('.harmony-dup-row');
    if (dup) {
      var src = dup.closest('tr');
      var copy = src.cloneNode(true);
      var nidx = 'n' + Date.now();
      copy.querySelectorAll('[name]').forEach(function (el, k) {
        el.name = el.name.replace(/^rows\[[^\]]+\]/, 'rows[' + nidx + ']');
      });
      // Hodnoty selectů a checkboxů se klonem nepřenesou spolehlivě – zkopírujeme je.
      var a = src.querySelectorAll('select, input'), b = copy.querySelectorAll('select, input');
      a.forEach(function (el, k) {
        if (el.type === 'checkbox') b[k].checked = el.checked; else b[k].value = el.value;
      });
      copy.querySelector('input[name$="[id]"]').value = '';
      src.after(copy);
      initRow(copy);
      var t = copy.querySelector('input[type=time]');
      if (t) t.focus();
      return;
    }

    var rm = e.target.closest('.harmony-remove-row');
    if (rm) {
      rm.closest('tr').remove();
      return;
    }

    var filter = e.target.closest('.harmony-day-filter');
    if (filter) {
      document.querySelectorAll('.harmony-day-filter').forEach(function (b) {
        b.classList.toggle('is-active', b === filter);
      });
      var day = filter.dataset.day;
      document.querySelectorAll('.harmony-schedule tbody tr').forEach(function (tr) {
        tr.hidden = day !== 'all' && (' ' + tr.dataset.days + ' ').indexOf(' ' + day + ' ') === -1;
      });
    }
  });

  // Den v řádku rozvrhu → data-day (kvůli filtru).
  document.addEventListener('change', function (e) {
    if (e.target.closest('.harmony-days')) {
      syncDays(e.target.closest('tr'));
    }
    if (e.target.classList.contains('harmony-type-select')) {
      toggleCustomTimes(e.target.closest('tr'));
    }
    if (e.target.classList.contains('harmony-closed-toggle')) {
      e.target.closest('tr').classList.toggle('is-closed', e.target.checked);
    }
  });

  function syncDays(tr) {
    var d = [];
    tr.querySelectorAll('.harmony-days input:checked').forEach(function (c) { d.push(c.value); });
    tr.dataset.days = d.join(' ');
  }

  function toggleCustomTimes(tr) {
    var sel = tr.querySelector('.harmony-type-select');
    var cell = tr.querySelector('.harmony-custom-times');
    if (sel && cell) cell.style.visibility = sel.value === 'custom' ? 'visible' : 'hidden';
  }

  function toggleTrainerName(tr) {
    var sel = tr.querySelector('select[name$="[trainer_id]"]');
    var txt = tr.querySelector('.harmony-trainer-name');
    if (sel && txt) txt.hidden = sel.value !== '0';
  }

  function initRow(tr) {
    toggleCustomTimes(tr);
    toggleTrainerName(tr);
  }

  document.querySelectorAll('.harmony-schedule tbody tr').forEach(initRow);
  document.addEventListener('change', function (e) {
    if (e.target.matches('select[name$="[trainer_id]"]')) toggleTrainerName(e.target.closest('tr'));
  });

  document.querySelectorAll('.harmony-holidays tbody tr, .harmony-exceptions tbody tr').forEach(initRow);

  // Formulář změny: zobrazit jen pole, která k typu patří, a lekce jen ze správného dne.
  var form = document.querySelector('.harmony-change-form');
  if (form) {
    var dateInput = form.querySelector('#hc-date');
    var slot = form.querySelector('#hc-slot');

    var update = function () {
      var checked = form.querySelector('input[name="hc[type]"]:checked');
      var type = checked ? checked.value : 'sub';
      form.querySelectorAll('.hc-field').forEach(function (row) {
        row.hidden = row.dataset.show.split(' ').indexOf(type) === -1;
      });
      form.querySelectorAll('[data-label-for]').forEach(function (l) {
        l.hidden = l.dataset.labelFor !== type;
      });
      form.querySelectorAll('.harmony-pill').forEach(function (p) {
        p.classList.toggle('is-checked', p.querySelector('input').checked);
      });

      if (dateInput.value) {
        var d = new Date(dateInput.value + 'T12:00:00');
        var iso = d.getDay() === 0 ? 7 : d.getDay();
        slot.querySelectorAll('option[data-days]').forEach(function (o) {
          var ok = (' ' + o.dataset.days + ' ').indexOf(' ' + iso + ' ') !== -1;
          o.hidden = !ok;
          o.disabled = !ok;
        });
        if (slot.selectedOptions[0] && slot.selectedOptions[0].disabled) slot.value = '';
      }
    };

    var tsel = form.querySelector('#hc-trainer'), tname = form.querySelector('#hc-trainer-name');
    var syncName = function () { if (tsel && tname) tname.hidden = tsel.value !== '0'; };
    form.addEventListener('change', syncName);
    syncName();
    form.addEventListener('change', update);
    update();
  }
})();
