(function () {
  'use strict';

  var form = document.getElementById('br-settings-form');
  var tabButtons = document.querySelectorAll('[data-br-tab]');
  var panels = document.querySelectorAll('[data-br-panel]');
  var crumb = document.getElementById('br-active-crumb');
  var sidebar = document.getElementById('br-left-sidebar');
  var backdrop = document.getElementById('br-drawer-backdrop');
  var openBtn = document.getElementById('br-drawer-open');
  var closeBtn = document.getElementById('br-drawer-close');
  var filterInput = document.getElementById('br-menu-filter');
  var menuItems = document.querySelectorAll('.br-menu-item');
  var menuEmpty = document.getElementById('br-menu-empty');
  var dirtyLabel = document.getElementById('br-dirty-label');
  var footDirty = document.getElementById('br-foot-dirty');

  function markDirty() {
    if (dirtyLabel) dirtyLabel.hidden = false;
    if (footDirty) footDirty.textContent = 'Unsaved changes';
  }

  function setDrawer(open) {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  function activateTab(target) {
    if (!target) return;
    tabButtons.forEach(function (btn) {
      btn.classList.toggle('is-active', btn.getAttribute('data-br-tab') === target);
    });
    panels.forEach(function (panel) {
      var match = panel.getAttribute('data-br-panel') === target;
      panel.classList.toggle('is-active', match);
      if (match && crumb) {
        crumb.textContent = panel.getAttribute('data-br-title') || target;
      }
    });
    setDrawer(false);
  }

  tabButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      activateTab(btn.getAttribute('data-br-tab'));
    });
  });

  if (openBtn) openBtn.addEventListener('click', function () { setDrawer(true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { setDrawer(false); });
  if (backdrop) backdrop.addEventListener('click', function () { setDrawer(false); });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') setDrawer(false);
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 's' && form) {
      e.preventDefault();
      form.submit();
    }
  });

  if (filterInput) {
    filterInput.addEventListener('input', function () {
      var q = (filterInput.value || '').trim().toLowerCase();
      var visible = 0;
      menuItems.forEach(function (item) {
        var hay = (item.getAttribute('data-br-keywords') || '').toLowerCase();
        var show = !q || hay.indexOf(q) !== -1;
        item.hidden = !show;
        if (show) visible += 1;
      });
      var divider = document.querySelector('.br-menu-divider');
      if (divider) divider.hidden = Boolean(q);
      if (menuEmpty) menuEmpty.hidden = visible > 0;
    });
  }

  if (form) {
    form.addEventListener('input', markDirty);
    form.addEventListener('change', markDirty);
  }

  // Sync paired color pickers & hex inputs
  document.addEventListener('input', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLInputElement)) return;
    var cKey = t.getAttribute('data-br-color');
    if (cKey) {
      var hexInp = document.querySelector('[data-br-hex="' + cKey + '"]');
      if (hexInp) hexInp.value = t.value.toUpperCase();
      return;
    }
    var hKey = t.getAttribute('data-br-hex');
    if (hKey && /^#[0-9a-fA-F]{6}$/.test(t.value.trim())) {
      var colInp = document.querySelector('[data-br-color="' + hKey + '"]');
      if (colInp) colInp.value = t.value.trim();
    }
  });

  function updateWaPreview() {
    var numInput = document.getElementById('br-wa-number');
    var msgInput = document.getElementById('br-wa-message');
    var out = document.getElementById('br-wa-preview-url');
    var warn = document.getElementById('br-wa-warning');
    if (!numInput || !out) return;
    var digits = (numInput.value || '').replace(/[^0-9]/g, '');
    if (warn) {
      if (digits.charAt(0) === '0') {
        warn.textContent = 'Remove the leading 0 and include country code (example: 8801712345678).';
        warn.hidden = false;
      } else if (digits.length > 0 && digits.length < 8) {
        warn.textContent = 'Number looks too short. Include full country code and phone digits.';
        warn.hidden = false;
      } else {
        warn.textContent = '';
        warn.hidden = true;
      }
    }
    if (!digits) {
      out.textContent = 'Enter digits with country code (e.g. 8801712345678)';
      return;
    }
    var msg = msgInput ? (msgInput.value || '').trim() : '';
    out.textContent = 'https://wa.me/' + digits + (msg ? '?text=' + encodeURIComponent(msg) : '');
  }

  var waNum = document.getElementById('br-wa-number');
  var waMsg = document.getElementById('br-wa-message');
  var waCopy = document.getElementById('br-wa-copy');
  if (waNum) waNum.addEventListener('input', updateWaPreview);
  if (waMsg) waMsg.addEventListener('input', updateWaPreview);
  if (waCopy) {
    waCopy.addEventListener('click', function () {
      var out = document.getElementById('br-wa-preview-url');
      if (!out || !navigator.clipboard) return;
      var txt = (out.textContent || '').trim();
      if (txt.indexOf('https://wa.me/') !== 0) return;
      navigator.clipboard.writeText(txt).then(function () {
        var orig = waCopy.textContent;
        waCopy.textContent = 'Copied';
        window.setTimeout(function () { waCopy.textContent = orig; }, 1800);
      });
    });
  }
  updateWaPreview();

  document.addEventListener('click', function (e) {
    var target = e.target;
    if (!(target instanceof HTMLElement)) return;

    var jumpBtn = target.closest('[data-br-jump]');
    if (jumpBtn) {
      activateTab(jumpBtn.getAttribute('data-br-jump'));
      return;
    }

    var presetBtn = target.closest('.br-preset');
    if (presetBtn) {
      Array.prototype.forEach.call(presetBtn.attributes, function (attr) {
        if (attr.name.indexOf('data-preset-') === 0) {
          var key = attr.name.slice('data-preset-'.length);
          var c = document.querySelector('[data-br-color="' + key + '"]');
          var h = document.querySelector('[data-br-hex="' + key + '"]');
          if (c) c.value = attr.value;
          if (h) h.value = attr.value.toUpperCase();
        }
      });
      markDirty();
      return;
    }

    var fpBtn = target.closest('.br-font-preset');
    if (fpBtn) {
      var map = [
        ['br-font-heading', 'data-fp-h'],
        ['br-font-body', 'data-fp-b'],
        ['br-font-button', 'data-fp-bt'],
        ['br-font-bengali', 'data-fp-bn'],
        ['br-font-mono', 'data-fp-mo'],
        ['br-heading-weight', 'data-fp-w'],
        ['br-heading-tracking', 'data-fp-tr'],
      ];
      map.forEach(function (pair) {
        var el = document.getElementById(pair[0]);
        var val = fpBtn.getAttribute(pair[1]);
        if (el && val !== null) el.value = val;
      });
      markDirty();
      return;
    }

    if (target.classList.contains('br-remove-row')) {
      var row = target.closest('.br-link-row, .br-mobile-row, .br-home-item-row');
      if (row) {
        var wasMobile = row.classList.contains('br-mobile-row');
        var homeType = row.getAttribute('data-br-home-row');
        row.remove();
        if (wasMobile) syncMobileNums();
        if (homeType) syncHomeRepeaters(homeType);
        markDirty();
      }
      return;
    }

    var addField = target.getAttribute('data-br-add-link');
    if (addField) {
      var list = document.querySelector('[data-br-list="' + addField + '"]');
      if (!list) return;
      var idx = list.querySelectorAll('.br-link-row').length;
      if (idx >= 12) return;
      var div = document.createElement('div');
      div.className = 'br-link-row';
      var lbl = document.createElement('input');
      lbl.type = 'text';
      lbl.name = 'beyondresad_options[' + addField + '][' + idx + '][label]';
      lbl.placeholder = 'Label';
      var url = document.createElement('input');
      url.type = 'text';
      url.name = 'beyondresad_options[' + addField + '][' + idx + '][url]';
      url.placeholder = 'https://... or #section';
      var rm = document.createElement('button');
      rm.type = 'button';
      rm.className = 'button br-remove-row';
      rm.textContent = 'Remove';
      div.appendChild(lbl);
      div.appendChild(url);
      div.appendChild(rm);
      list.appendChild(div);
      markDirty();
      return;
    }

    if (target.id === 'br-add-mobile-item') {
      var mList = document.getElementById('br-mobile-list');
      if (!mList) return;
      var mIdx = mList.querySelectorAll('.br-mobile-row').length;
      if (mIdx >= 6) return;
      var wrap = document.createElement('div');
      wrap.className = 'br-mobile-row';
      wrap.setAttribute('data-br-mobile-row', '');

      var base = 'beyondresad_options[mobile_bar_items][' + mIdx + ']';

      var head = document.createElement('div');
      head.className = 'br-mobile-head';
      var tWrap = document.createElement('div');
      tWrap.className = 'br-mobile-title-wrap';
      var numEl = document.createElement('span');
      numEl.className = 'br-mobile-num';
      numEl.setAttribute('data-br-mobile-num', '');
      numEl.textContent = String(mIdx + 1);
      var titleEl = document.createElement('strong');
      titleEl.className = 'br-mobile-title';
      titleEl.setAttribute('data-br-mobile-title', '');
      titleEl.textContent = 'Action';
      tWrap.appendChild(numEl);
      tWrap.appendChild(titleEl);

      var act = document.createElement('div');
      act.className = 'br-mobile-actions';
      var chkLab = document.createElement('label');
      chkLab.className = 'br-check-pill';
      var chk = document.createElement('input');
      chk.type = 'checkbox';
      chk.name = base + '[highlight]';
      chk.value = '1';
      var chkTxt = document.createElement('span');
      chkTxt.textContent = 'Default Active';
      chkLab.appendChild(chk);
      chkLab.appendChild(chkTxt);
      var rmBtn = document.createElement('button');
      rmBtn.type = 'button';
      rmBtn.className = 'button br-remove-row';
      rmBtn.textContent = 'Remove';
      act.appendChild(chkLab);
      act.appendChild(rmBtn);
      head.appendChild(tWrap);
      head.appendChild(act);

      var grid = document.createElement('div');
      grid.className = 'br-mobile-grid';

      function capFirst(str) {
        return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
      }

      function makeInputField(title, name, placeholder, value) {
        var lab = document.createElement('label');
        lab.className = 'br-field';
        var sp = document.createElement('span');
        sp.textContent = title;
        var inp = document.createElement('input');
        inp.type = 'text';
        inp.name = name;
        inp.placeholder = placeholder || '';
        inp.value = value || '';
        inp.setAttribute('data-br-mobile-label', '');
        lab.appendChild(sp);
        lab.appendChild(inp);
        return lab;
      }

      function makeSelectField(title, name, options, labels) {
        var lab = document.createElement('label');
        lab.className = 'br-field';
        var sp = document.createElement('span');
        sp.textContent = title;
        var sel = document.createElement('select');
        sel.name = name;
        options.forEach(function (val, idxOpt) {
          var o = document.createElement('option');
          o.value = val;
          o.textContent = labels ? labels[idxOpt] : capFirst(val);
          sel.appendChild(o);
        });
        lab.appendChild(sp);
        lab.appendChild(sel);
        return lab;
      }

      grid.appendChild(makeInputField('Label', base + '[label]', 'e.g. Action', 'Action'));
      grid.appendChild(makeSelectField('Icon', base + '[icon]', ['home', 'briefcase', 'search', 'phone', 'whatsapp', 'mail', 'chart', 'star', 'menu']));
      var modeField = makeSelectField('Link Mode', base + '[link_mode]', ['auto', 'custom'], ['Auto', 'Custom URL']);
      modeField.querySelector('select').setAttribute('data-br-mobile-mode', '');
      grid.appendChild(modeField);

      var tWrapField = document.createElement('div');
      tWrapField.className = 'br-field br-mobile-target-wrap';
      var tSp = document.createElement('span');
      tSp.setAttribute('data-br-mobile-target-label', '');
      tSp.textContent = 'Auto Target';
      var tSel = document.createElement('select');
      tSel.setAttribute('data-br-mobile-auto', '');
      tSel.name = base + '[auto_target]';
      ['home', 'services', 'audit', 'contact', 'whatsapp', 'phone', 'menu'].forEach(function (val) {
        var o = document.createElement('option');
        o.value = val;
        o.textContent = capFirst(val);
        tSel.appendChild(o);
      });
      var cUrl = document.createElement('input');
      cUrl.type = 'text';
      cUrl.setAttribute('data-br-mobile-custom', '');
      cUrl.placeholder = 'https://...';
      cUrl.name = base + '[custom_url]';
      cUrl.hidden = true;
      tWrapField.appendChild(tSp);
      tWrapField.appendChild(tSel);
      tWrapField.appendChild(cUrl);
      grid.appendChild(tWrapField);

      wrap.appendChild(head);
      wrap.appendChild(grid);
      mList.appendChild(wrap);
      syncMobileNums();
      markDirty();
    }
  });

  function syncMobileNums() {
    var rows = document.querySelectorAll('#br-mobile-list [data-br-mobile-row]');
    rows.forEach(function (row, idx) {
      var n = row.querySelector('[data-br-mobile-num]');
      if (n) n.textContent = String(idx + 1);
    });
  }

  document.addEventListener('change', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLSelectElement) || !t.hasAttribute('data-br-mobile-mode')) return;
    var row = t.closest('[data-br-mobile-row]');
    if (!row) return;
    var isCustom = t.value === 'custom';
    var lbl = row.querySelector('[data-br-mobile-target-label]');
    var autoSel = row.querySelector('[data-br-mobile-auto]');
    var customInp = row.querySelector('[data-br-mobile-custom]');
    if (lbl) lbl.textContent = isCustom ? 'Custom URL' : 'Auto Target';
    if (autoSel) autoSel.hidden = isCustom;
    if (customInp) customInp.hidden = !isCustom;
  });

  document.addEventListener('input', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLInputElement) || !t.hasAttribute('data-br-mobile-label')) return;
    var row = t.closest('[data-br-mobile-row]');
    if (!row) return;
    var titleEl = row.querySelector('[data-br-mobile-title]');
    if (titleEl) titleEl.textContent = t.value.trim() || 'Dock Item';
  });

  // Dynamic Solid Social Media Icons Manager (DOM-safe node creation)
  var SOCIAL_LABELS = {
    youtube: 'YouTube',
    facebook: 'Facebook',
    linkedin: 'LinkedIn',
    x: 'X (Twitter)',
    instagram: 'Instagram',
    tiktok: 'TikTok',
    github: 'GitHub',
    pinterest: 'Pinterest',
    telegram: 'Telegram',
    whatsapp: 'WhatsApp',
    threads: 'Threads',
    behance: 'Behance',
    dribbble: 'Dribbble',
    globe: 'Website'
  };

  var SOCIAL_PATHS = {
    youtube: 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
    facebook: 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
    linkedin: 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
    x: 'M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z',
    instagram: 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z',
    tiktok: 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z',
    github: 'M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12',
    pinterest: 'M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z',
    telegram: 'M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z',
    whatsapp: 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z',
    threads: 'M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.017c.03-3.579.879-6.43 2.525-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098 1.677 1.29 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.589 12c.027 3.086.718 5.496 2.057 7.164 1.43 1.783 3.631 2.698 6.54 2.717 2.623-.02 4.358-.631 5.8-2.045 1.647-1.613 1.618-3.593 1.09-4.798-.31-.71-.873-1.3-1.634-1.75-.192 1.352-.622 2.446-1.284 3.272-.886 1.102-2.14 1.704-3.73 1.79-1.202.065-2.361-.218-3.259-.801-1.063-.689-1.685-1.74-1.752-2.964-.065-1.19.408-2.285 1.33-3.082.88-.76 2.119-1.207 3.583-1.291a13.853 13.853 0 0 1 3.02.142c-.126-.742-.375-1.332-.75-1.757-.513-.586-1.308-.883-2.359-.89h-.029c-.844 0-1.992.232-2.721 1.32L7.734 7.847c.98-1.454 2.568-2.256 4.478-2.256h.044c3.194.02 5.097 1.975 5.287 5.388.108.046.216.094.321.142 1.49.7 2.58 1.761 3.154 3.07.797 1.82.871 4.79-1.548 7.158-1.85 1.81-4.094 2.628-7.277 2.65Zm1.003-11.69c-.242 0-.487.007-.739.021-1.836.103-2.98.946-2.916 2.143.067 1.256 1.452 1.839 2.784 1.767 1.224-.065 2.818-.543 3.086-3.71a10.5 10.5 0 0 0-2.215-.221z',
    behance: 'M22 7h-7v-2h7v2zm1.726 10c-.442 1.297-2.029 3-5.101 3-3.074 0-5.564-1.729-5.564-5.675 0-3.91 2.325-5.92 5.466-5.92 3.082 0 4.964 1.782 5.375 4.426.078.506.109 1.188.095 2.14H15.97c.13 3.211 3.483 3.312 4.588 2.029h3.168zm-7.686-4h4.965c-.105-1.547-1.136-2.219-2.477-2.219-1.466 0-2.277.768-2.488 2.219zm-9.574 6.988H0V5.021h6.953c5.476.081 5.58 5.444 2.72 6.906 3.461 1.26 3.577 8.061-3.207 8.061zM3 11h3.584c2.508 0 2.906-3-.312-3H3v3zm3.391 3H3v3.016h3.341c3.055 0 2.868-3.016.05-3.016z',
    dribbble: 'M12 24C5.385 24 0 18.615 0 12S5.385 0 12 0s12 5.385 12 12-5.385 12-12 12zm10.12-10.358c-.35-.11-3.17-.953-6.384-.438 1.34 3.684 1.887 6.684 1.992 7.308 2.3-1.555 3.936-4.02 4.395-6.87zm-6.115 7.808c-.153-.9-.75-4.032-2.19-7.77l-.066.02c-5.79 2.015-7.86 6.025-8.04 6.4 1.73 1.358 3.92 2.166 6.29 2.166 1.42 0 2.77-.29 4-.814zm-11.62-2.58c.232-.4 3.045-5.055 8.332-6.765.135-.045.27-.084.405-.12-.26-.585-.54-1.167-.832-1.74C7.17 11.775 2.206 11.71 1.756 11.7l-.004.312c0 2.633.998 5.037 2.634 6.855zm-2.42-8.955c.46.008 4.683.026 9.477-1.248-1.698-3.018-3.53-5.558-3.8-5.928-2.868 1.35-5.01 3.99-5.676 7.17zM9.6 2.052c.282.38 2.145 2.914 3.822 6 3.645-1.365 5.19-3.44 5.373-3.702-1.81-1.61-4.19-2.586-6.795-2.586-.825 0-1.63.1-2.4.285zm10.335 3.483c-.218.29-1.935 2.493-5.724 4.04.24.49.47.985.68 1.486.08.18.15.36.22.53 3.41-.43 6.8.26 7.14.33-.02-2.42-.88-4.64-2.31-6.38z',
    globe: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z'
  };

  function createSolidSvg(platform) {
    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('class', 'beyondresad-social-svg');
    svg.setAttribute('width', '15');
    svg.setAttribute('height', '15');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'currentColor');
    svg.setAttribute('aria-hidden', 'true');
    var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path.setAttribute('d', SOCIAL_PATHS[platform] || SOCIAL_PATHS.globe);
    svg.appendChild(path);
    return svg;
  }

  function syncSocialRows() {
    var list = document.getElementById('br-social-list');
    var emptyMsg = document.getElementById('br-social-empty');
    var preview = document.getElementById('br-social-preview-icons');
    if (!list) return;
    var rows = list.querySelectorAll('[data-br-social-row]');
    if (emptyMsg) emptyMsg.hidden = rows.length > 0;
    if (preview) {
      while (preview.firstChild) preview.removeChild(preview.firstChild);
    }

    rows.forEach(function (row, idx) {
      var sel = row.querySelector('[data-br-social-platform]');
      var lbl = row.querySelector('[data-br-social-label]');
      var url = row.querySelector('[data-br-social-url]');
      var badge = row.querySelector('[data-br-social-badge]');
      var plat = sel ? sel.value : 'globe';
      var label = SOCIAL_LABELS[plat] || 'Website';
      if (sel) sel.name = 'beyondresad_options[social_links][' + idx + '][platform]';
      if (lbl) {
        lbl.name = 'beyondresad_options[social_links][' + idx + '][label]';
        lbl.value = label;
      }
      if (url) url.name = 'beyondresad_options[social_links][' + idx + '][url]';
      if (badge) {
        while (badge.firstChild) badge.removeChild(badge.firstChild);
        badge.appendChild(createSolidSvg(plat));
      }
      if (preview) {
        var chip = document.createElement('span');
        chip.className = 'br-social-preview-chip';
        chip.title = label;
        chip.appendChild(createSolidSvg(plat));
        preview.appendChild(chip);
      }
    });

    if (preview && rows.length === 0) {
      var emptySpan = document.createElement('span');
      emptySpan.className = 'br-social-preview-empty';
      emptySpan.textContent = 'No social icons added yet';
      preview.appendChild(emptySpan);
    }
  }

  function addSocialRow(platform) {
    var list = document.getElementById('br-social-list');
    if (!list) return;
    if (list.querySelectorAll('[data-br-social-row]').length >= 12) return;
    var plat = SOCIAL_LABELS[platform] ? platform : 'globe';

    var row = document.createElement('div');
    row.className = 'br-social-row';
    row.setAttribute('data-br-social-row', '');

    var badge = document.createElement('span');
    badge.className = 'br-social-badge';
    badge.setAttribute('data-br-social-badge', '');
    badge.setAttribute('aria-hidden', 'true');
    badge.appendChild(createSolidSvg(plat));

    var sel = document.createElement('select');
    sel.setAttribute('data-br-social-platform', '');
    sel.setAttribute('aria-label', 'Social platform');
    Object.keys(SOCIAL_LABELS).forEach(function (key) {
      var opt = document.createElement('option');
      opt.value = key;
      opt.textContent = SOCIAL_LABELS[key];
      if (key === plat) opt.selected = true;
      sel.appendChild(opt);
    });

    var lbl = document.createElement('input');
    lbl.type = 'hidden';
    lbl.setAttribute('data-br-social-label', '');
    lbl.value = SOCIAL_LABELS[plat];

    var url = document.createElement('input');
    url.type = 'url';
    url.setAttribute('data-br-social-url', '');
    url.setAttribute('aria-label', 'Profile URL');
    url.placeholder = 'https://...';

    var actions = document.createElement('div');
    actions.className = 'br-social-actions';

    var upBtn = document.createElement('button');
    upBtn.type = 'button';
    upBtn.className = 'button br-social-up';
    upBtn.setAttribute('aria-label', 'Move up');
    upBtn.title = 'Move up';
    upBtn.textContent = '\u2191';

    var downBtn = document.createElement('button');
    downBtn.type = 'button';
    downBtn.className = 'button br-social-down';
    downBtn.setAttribute('aria-label', 'Move down');
    downBtn.title = 'Move down';
    downBtn.textContent = '\u2193';

    var rmBtn = document.createElement('button');
    rmBtn.type = 'button';
    rmBtn.className = 'button br-remove-social';
    rmBtn.textContent = 'Remove';

    actions.appendChild(upBtn);
    actions.appendChild(downBtn);
    actions.appendChild(rmBtn);

    row.appendChild(badge);
    row.appendChild(sel);
    row.appendChild(lbl);
    row.appendChild(url);
    row.appendChild(actions);
    list.appendChild(row);
    syncSocialRows();
    url.focus();
    markDirty();
  }

  document.addEventListener('change', function (e) {
    var t = e.target;
    if (t instanceof HTMLElement && t.hasAttribute('data-br-social-platform')) {
      syncSocialRows();
    }
  });

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLElement)) return;
    if (t.id === 'br-add-social') {
      addSocialRow('youtube');
      return;
    }
    var quickBtn = t.closest('[data-br-quick-social]');
    if (quickBtn) {
      addSocialRow(quickBtn.getAttribute('data-br-quick-social') || 'globe');
      return;
    }
    var sRow = t.closest('[data-br-social-row]');
    if (!sRow) return;
    if (t.classList.contains('br-remove-social')) {
      sRow.remove();
      syncSocialRows();
      markDirty();
    } else if (t.classList.contains('br-social-up') && sRow.previousElementSibling) {
      sRow.parentNode.insertBefore(sRow, sRow.previousElementSibling);
      syncSocialRows();
      markDirty();
    } else if (t.classList.contains('br-social-down') && sRow.nextElementSibling) {
      sRow.parentNode.insertBefore(sRow.nextElementSibling, sRow);
      syncSocialRows();
      markDirty();
    }
  });

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLElement)) return;
    var preset = t.closest('[data-br-cta-preset]');
    if (!preset) return;
    var inp = document.getElementById('br-header-cta-url');
    if (inp) {
      inp.value = preset.getAttribute('data-br-cta-preset') || '';
      inp.focus();
      markDirty();
    }
  });

  // Home Page Repeaters (DOM-safe creation + clean index sync)
  var HOME_REPEATER_META = {
    stats: { listId: 'br-home-stats-list', option: 'home_stats', title: 'Counter', max: 6 },
    about_social: { listId: 'br-home-social-list', option: 'home_about_social_links', title: 'Social', max: 12 },
    skills: { listId: 'br-home-skills-list', option: 'home_skills', title: 'Skill', max: 16 },
    process: { listId: 'br-home-process-list', option: 'home_process_steps', title: 'Step', max: 8 },
    reviews: { listId: 'br-home-reviews-list', option: 'home_reviews', title: 'Review', max: 12 },
    faqs: { listId: 'br-home-faq-list', option: 'home_faqs', title: 'FAQ', max: 12 },
    about_stats: { listId: 'br-about-stats-list', option: 'about_stats', title: 'Stat', max: 6 },
    about_values: { listId: 'br-about-values-list', option: 'about_values', title: 'Principle', max: 6 },
    about_timeline: { listId: 'br-about-timeline-list', option: 'about_timeline', title: 'Milestone', max: 8 },
    about_tools: { listId: 'br-about-tools-list', option: 'about_tools', title: 'Tool', max: 16 },
    about_page_social: { listId: 'br-about-social-list', option: 'about_social_links', title: 'Social', max: 12 },
    contact_channels: { listId: 'br-contact-channels-list', option: 'contact_channels', title: 'Channel', max: 12 },
    contact_prep: { listId: 'br-contact-prep-list', option: 'contact_prep_items', title: 'Item', max: 6 },
    contact_social: { listId: 'br-contact-social-list', option: 'contact_social_links', title: 'Social', max: 14 },
    contact_hours: { listId: 'br-contact-hours-list', option: 'contact_hours_rows', title: 'Hour', max: 8 },
    contact_routing: { listId: 'br-contact-routing-list', option: 'contact_routing_rows', title: 'Route', max: 8 },
    contact_faqs: { listId: 'br-contact-faq-list', option: 'contact_faqs', title: 'FAQ', max: 10 }
  };

  function syncHomeRepeaters(type) {
    var meta = HOME_REPEATER_META[type];
    if (!meta) return;
    var list = document.getElementById(meta.listId);
    if (!list) return;
    var rows = list.querySelectorAll('[data-br-home-row="' + type + '"]');
    rows.forEach(function (row, idx) {
      var titleEl = row.querySelector('[data-br-home-title]');
      if (titleEl) titleEl.textContent = meta.title + ' #' + (idx + 1);
      var controls = row.querySelectorAll('[data-br-key]');
      controls.forEach(function (ctrl) {
        var key = ctrl.getAttribute('data-br-key');
        if (key) {
          ctrl.name = 'beyondresad_options[' + meta.option + '][' + idx + '][' + key + ']';
        }
      });
    });
  }

  function makeHomeField(labelText, tag, attrs) {
    var wrap = document.createElement('label');
    wrap.className = 'br-field' + (attrs.full ? ' br-full' : '');
    var sp = document.createElement('span');
    sp.textContent = labelText;
    var el = document.createElement(tag);
    Object.keys(attrs).forEach(function (k) {
      if (k === 'full' || k === 'options') return;
      if (k === 'value') {
        el.value = attrs[k];
      } else {
        el.setAttribute(k, attrs[k]);
      }
    });
    if (tag === 'select' && attrs.options) {
      attrs.options.forEach(function (optDef) {
        var o = document.createElement('option');
        o.value = optDef.value;
        o.textContent = optDef.label;
        if (optDef.selected) o.selected = true;
        el.appendChild(o);
      });
    }
    wrap.appendChild(sp);
    wrap.appendChild(el);
    return wrap;
  }

  function createHomeRowShell(type, num) {
    var row = document.createElement('div');
    row.className = 'br-home-item-row';
    row.setAttribute('data-br-home-row', type);
    var head = document.createElement('div');
    head.className = 'br-home-item-head';
    var st = document.createElement('strong');
    st.setAttribute('data-br-home-title', '');
    st.textContent = HOME_REPEATER_META[type].title + ' #' + num;
    var rm = document.createElement('button');
    rm.type = 'button';
    rm.className = 'button br-remove-row';
    rm.textContent = 'Remove';
    head.appendChild(st);
    head.appendChild(rm);
    row.appendChild(head);
    return row;
  }

  document.addEventListener('change', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLSelectElement)) return;
    if (t.getAttribute('data-br-key') === 'platform') {
      var sRow = t.closest('[data-br-home-row="about_social"], [data-br-home-row="about_page_social"], [data-br-home-row="contact_social"]');
      if (sRow) {
        var hiddenLbl = sRow.querySelector('[data-br-key="label"]');
        if (hiddenLbl) hiddenLbl.value = SOCIAL_LABELS[t.value] || 'Website';
      }
    }
  });

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLElement)) return;
    var id = t.id;
    if (!id || id.indexOf('br-add-home-') !== 0) return;

    if (id === 'br-add-home-stat') {
      var sList = document.getElementById('br-home-stats-list');
      if (!sList || sList.children.length >= 6) return;
      var sRow = createHomeRowShell('stats', sList.children.length + 1);
      var sGrid = document.createElement('div');
      sGrid.className = 'br-home-grid-stats';
      sGrid.appendChild(makeHomeField('Number', 'input', { type: 'text', 'data-br-key': 'value', value: '50' }));
      sGrid.appendChild(makeHomeField('Suffix', 'input', { type: 'text', 'data-br-key': 'suffix', placeholder: '+ / %', value: '+' }));
      sGrid.appendChild(makeHomeField('Label', 'input', { type: 'text', 'data-br-key': 'label', value: 'New Metric' }));
      sRow.appendChild(sGrid);
      sList.appendChild(sRow);
      syncHomeRepeaters('stats');
      markDirty();
    } else if (id === 'br-add-home-social') {
      var aList = document.getElementById('br-home-social-list');
      if (!aList || aList.children.length >= 12) return;
      var aRow = createHomeRowShell('about_social', aList.children.length + 1);
      var aGrid = document.createElement('div');
      aGrid.className = 'br-home-grid-social';
      var platOpts = Object.keys(SOCIAL_LABELS).map(function (k) {
        return { value: k, label: SOCIAL_LABELS[k], selected: k === 'instagram' };
      });
      aGrid.appendChild(makeHomeField('Platform', 'select', { 'data-br-key': 'platform', options: platOpts }));
      aGrid.appendChild(makeHomeField('Profile URL', 'input', { type: 'url', 'data-br-key': 'url', placeholder: 'https://...', value: 'https://instagram.com/' }));
      var hiddenL = document.createElement('input');
      hiddenL.type = 'hidden';
      hiddenL.setAttribute('data-br-key', 'label');
      hiddenL.value = 'Instagram';
      aGrid.appendChild(hiddenL);
      aRow.appendChild(aGrid);
      aList.appendChild(aRow);
      syncHomeRepeaters('about_social');
      markDirty();
    } else if (id === 'br-add-home-skill') {
      var kList = document.getElementById('br-home-skills-list');
      if (!kList || kList.children.length >= 16) return;
      var kRow = createHomeRowShell('skills', kList.children.length + 1);
      var kGrid = document.createElement('div');
      kGrid.className = 'br-home-grid-skill';
      kGrid.appendChild(makeHomeField('Skill Name', 'input', { type: 'text', 'data-br-key': 'name', value: 'New SEO Skill' }));
      kGrid.appendChild(makeHomeField('Level %', 'input', { type: 'number', min: '10', max: '100', 'data-br-key': 'level', value: '90' }));
      kGrid.appendChild(makeHomeField('Short Note', 'input', { type: 'text', 'data-br-key': 'note', value: '' }));
      kRow.appendChild(kGrid);
      kList.appendChild(kRow);
      syncHomeRepeaters('skills');
      markDirty();
    } else if (id === 'br-add-home-process') {
      var pList = document.getElementById('br-home-process-list');
      if (!pList || pList.children.length >= 8) return;
      var pNum = pList.children.length + 1;
      var pRow = createHomeRowShell('process', pNum);
      var pGrid = document.createElement('div');
      pGrid.className = 'br-grid-2';
      pGrid.appendChild(makeHomeField('Step # (e.g. 01)', 'input', { type: 'text', 'data-br-key': 'step', value: (pNum < 10 ? '0' : '') + pNum }));
      pGrid.appendChild(makeHomeField('Title', 'input', { type: 'text', 'data-br-key': 'title', value: 'New Step' }));
      pGrid.appendChild(makeHomeField('Description', 'textarea', { 'data-br-key': 'description', value: '', full: true }));
      pRow.appendChild(pGrid);
      pList.appendChild(pRow);
      syncHomeRepeaters('process');
      markDirty();
    } else if (id === 'br-add-home-review') {
      var rList = document.getElementById('br-home-reviews-list');
      if (!rList || rList.children.length >= 12) return;
      var rRow = createHomeRowShell('reviews', rList.children.length + 1);
      var rGrid = document.createElement('div');
      rGrid.className = 'br-home-grid-review';
      rGrid.appendChild(makeHomeField('Client Name', 'input', { type: 'text', 'data-br-key': 'name', value: '' }));
      rGrid.appendChild(makeHomeField('Role', 'input', { type: 'text', 'data-br-key': 'role', value: '' }));
      rGrid.appendChild(makeHomeField('Company', 'input', { type: 'text', 'data-br-key': 'company', value: '' }));
      rGrid.appendChild(makeHomeField('Rating (1–5)', 'select', {
        'data-br-key': 'rating',
        options: [5, 4, 3, 2, 1].map(function (n) { return { value: String(n), label: n + ' Stars', selected: n === 5 }; })
      }));
      rGrid.appendChild(makeHomeField('Result Metric (optional)', 'input', { type: 'text', 'data-br-key': 'result', value: '', full: true }));
      rGrid.appendChild(makeHomeField('Review Quote', 'textarea', { 'data-br-key': 'quote', value: '', full: true }));
      rRow.appendChild(rGrid);
      rList.appendChild(rRow);
      syncHomeRepeaters('reviews');
      markDirty();
    } else if (id === 'br-add-home-faq') {
      var fList = document.getElementById('br-home-faq-list');
      if (!fList || fList.children.length >= 12) return;
      var fRow = createHomeRowShell('faqs', fList.children.length + 1);
      fRow.appendChild(makeHomeField('Question', 'input', { type: 'text', 'data-br-key': 'question', value: '' }));
      fRow.appendChild(makeHomeField('Answer', 'textarea', { 'data-br-key': 'answer', value: '' }));
      fList.appendChild(fRow);
      syncHomeRepeaters('faqs');
      markDirty();
    }
  });

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLElement)) return;
    var id = t.id;
    if (!id || id.indexOf('br-add-about-') !== 0) return;

    if (id === 'br-add-about-stat') {
      var stList = document.getElementById('br-about-stats-list');
      if (!stList || stList.children.length >= 6) return;
      var stRow = createHomeRowShell('about_stats', stList.children.length + 1);
      var stGrid = document.createElement('div');
      stGrid.className = 'br-home-grid-stats';
      stGrid.appendChild(makeHomeField('Number', 'input', { type: 'text', 'data-br-key': 'value', value: '25' }));
      stGrid.appendChild(makeHomeField('Suffix', 'input', { type: 'text', 'data-br-key': 'suffix', placeholder: '+ / %', value: '+' }));
      stGrid.appendChild(makeHomeField('Label', 'input', { type: 'text', 'data-br-key': 'label', value: 'New Highlight' }));
      stRow.appendChild(stGrid);
      stList.appendChild(stRow);
      syncHomeRepeaters('about_stats');
      markDirty();
    } else if (id === 'br-add-about-value') {
      var vList = document.getElementById('br-about-values-list');
      if (!vList || vList.children.length >= 6) return;
      var vNum = vList.children.length + 1;
      var vRow = createHomeRowShell('about_values', vNum);
      var vGrid = document.createElement('div');
      vGrid.className = 'br-about-grid-val';
      vGrid.appendChild(makeHomeField('Number', 'input', { type: 'text', 'data-br-key': 'number', value: (vNum < 10 ? '0' : '') + vNum }));
      vGrid.appendChild(makeHomeField('Title', 'input', { type: 'text', 'data-br-key': 'title', value: 'New Principle' }));
      vRow.appendChild(vGrid);
      vRow.appendChild(makeHomeField('Description', 'textarea', { 'data-br-key': 'description', value: '' }));
      vList.appendChild(vRow);
      syncHomeRepeaters('about_values');
      markDirty();
    } else if (id === 'br-add-about-timeline') {
      var tlList = document.getElementById('br-about-timeline-list');
      if (!tlList || tlList.children.length >= 8) return;
      var tlRow = createHomeRowShell('about_timeline', tlList.children.length + 1);
      var tlGrid = document.createElement('div');
      tlGrid.className = 'br-about-grid-timeline';
      tlGrid.appendChild(makeHomeField('Period', 'input', { type: 'text', 'data-br-key': 'period', value: '2024 – Present' }));
      tlGrid.appendChild(makeHomeField('Role / Title', 'input', { type: 'text', 'data-br-key': 'role', value: 'New Role' }));
      tlGrid.appendChild(makeHomeField('Organization', 'input', { type: 'text', 'data-br-key': 'organization', value: '' }));
      tlRow.appendChild(tlGrid);
      tlRow.appendChild(makeHomeField('Summary', 'textarea', { 'data-br-key': 'summary', value: '' }));
      tlList.appendChild(tlRow);
      syncHomeRepeaters('about_timeline');
      markDirty();
    } else if (id === 'br-add-about-tool') {
      var tList = document.getElementById('br-about-tools-list');
      if (!tList || tList.children.length >= 16) return;
      var tRow = createHomeRowShell('about_tools', tList.children.length + 1);
      var tGrid = document.createElement('div');
      tGrid.className = 'br-about-grid-tools';
      tGrid.appendChild(makeHomeField('Tool / Platform', 'input', { type: 'text', 'data-br-key': 'name', value: 'New Tool' }));
      tGrid.appendChild(makeHomeField('Category', 'input', { type: 'text', 'data-br-key': 'category', value: 'SEO' }));
      tGrid.appendChild(makeHomeField('Short Note', 'input', { type: 'text', 'data-br-key': 'note', value: '' }));
      tRow.appendChild(tGrid);
      tList.appendChild(tRow);
      syncHomeRepeaters('about_tools');
      markDirty();
    } else if (id === 'br-add-about-social') {
      var asList = document.getElementById('br-about-social-list');
      if (!asList || asList.children.length >= 12) return;
      var asRow = createHomeRowShell('about_page_social', asList.children.length + 1);
      var asGrid = document.createElement('div');
      asGrid.className = 'br-home-grid-social';
      var asOpts = Object.keys(SOCIAL_LABELS).map(function (k) {
        return { value: k, label: SOCIAL_LABELS[k], selected: k === 'instagram' };
      });
      asGrid.appendChild(makeHomeField('Platform', 'select', { 'data-br-key': 'platform', options: asOpts }));
      asGrid.appendChild(makeHomeField('Profile URL', 'input', { type: 'url', 'data-br-key': 'url', placeholder: 'https://...', value: 'https://instagram.com/' }));
      var asLbl = document.createElement('input');
      asLbl.type = 'hidden';
      asLbl.setAttribute('data-br-key', 'label');
      asLbl.value = 'Instagram';
      asGrid.appendChild(asLbl);
      asRow.appendChild(asGrid);
      asList.appendChild(asRow);
      syncHomeRepeaters('about_page_social');
      markDirty();
    }
  });

  var CONTACT_ICON_LABELS = {
    whatsapp: 'WhatsApp',
    mail: 'Email',
    phone: 'Phone',
    telegram: 'Telegram',
    calendar: 'Calendar / Booking',
    linkedin: 'LinkedIn',
    facebook: 'Facebook',
    x: 'X (Twitter)',
    instagram: 'Instagram',
    youtube: 'YouTube',
    messenger: 'Messenger',
    video: 'Video Call (Meet / Zoom)',
    message: 'SMS / Direct Chat',
    globe: 'Website / Portal',
    mappin: 'Office / Location',
    github: 'GitHub',
    discord: 'Discord',
    slack: 'Slack'
  };

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!(t instanceof HTMLElement)) return;
    var id = t.id;
    if (!id || id.indexOf('br-add-contact-') !== 0) return;

    if (id === 'br-add-contact-channel') {
      var cList = document.getElementById('br-contact-channels-list');
      if (!cList || cList.children.length >= 12) return;
      var cRow = createHomeRowShell('contact_channels', cList.children.length + 1);
      var cHead = cRow.querySelector('.br-home-item-head');
      var cFlag = document.createElement('label');
      cFlag.className = 'br-contact-copy-flag';
      var cChk = document.createElement('input');
      cChk.type = 'checkbox';
      cChk.setAttribute('data-br-key', 'copyable');
      cChk.value = '1';
      cChk.checked = true;
      var cFlagTxt = document.createElement('span');
      cFlagTxt.textContent = 'Copy button';
      cFlag.appendChild(cChk);
      cFlag.appendChild(cFlagTxt);
      var cRm = cHead.querySelector('.br-remove-row');
      var cRight = document.createElement('div');
      cRight.style.display = 'flex';
      cRight.style.alignItems = 'center';
      cRight.style.gap = '12px';
      cRight.appendChild(cFlag);
      cRight.appendChild(cRm);
      cHead.appendChild(cRight);

      var topGrid = document.createElement('div');
      topGrid.className = 'br-contact-grid-ch-top';
      var icOpts = Object.keys(CONTACT_ICON_LABELS).map(function (k) {
        return { value: k, label: CONTACT_ICON_LABELS[k], selected: k === 'message' };
      });
      topGrid.appendChild(makeHomeField('Icon', 'select', { 'data-br-key': 'icon', options: icOpts }));
      topGrid.appendChild(makeHomeField('Category', 'input', { type: 'text', 'data-br-key': 'category', value: 'Direct Chat' }));
      topGrid.appendChild(makeHomeField('Title', 'input', { type: 'text', 'data-br-key': 'title', value: 'New Channel' }));
      topGrid.appendChild(makeHomeField('Handle / Number / Email', 'input', { type: 'text', 'data-br-key': 'value', value: '@beyondresad' }));

      var botGrid = document.createElement('div');
      botGrid.className = 'br-contact-grid-ch-bot';
      botGrid.appendChild(makeHomeField('Button Text', 'input', { type: 'text', 'data-br-key': 'action_label', value: 'Open Channel' }));
      botGrid.appendChild(makeHomeField('Direct URL (https://, mailto:, tel:)', 'input', { type: 'text', 'data-br-key': 'url', value: 'https://beyondresad.com' }));

      cRow.appendChild(topGrid);
      cRow.appendChild(botGrid);
      cRow.appendChild(makeHomeField('Short Description', 'input', { type: 'text', 'data-br-key': 'note', value: '' }));
      cList.appendChild(cRow);
      syncHomeRepeaters('contact_channels');
      markDirty();
    } else if (id === 'br-add-contact-prep') {
      var prList = document.getElementById('br-contact-prep-list');
      if (!prList || prList.children.length >= 6) return;
      var prRow = createHomeRowShell('contact_prep', prList.children.length + 1);
      var prGrid = document.createElement('div');
      prGrid.className = 'br-contact-grid-pair';
      prGrid.appendChild(makeHomeField('Label', 'input', { type: 'text', 'data-br-key': 'label', value: '0' + (prList.children.length + 1) + ' · New Detail' }));
      prGrid.appendChild(makeHomeField('Detail', 'input', { type: 'text', 'data-br-key': 'detail', value: '' }));
      prRow.appendChild(prGrid);
      prList.appendChild(prRow);
      syncHomeRepeaters('contact_prep');
      markDirty();
    } else if (id === 'br-add-contact-social') {
      var csList = document.getElementById('br-contact-social-list');
      if (!csList || csList.children.length >= 14) return;
      var csRow = createHomeRowShell('contact_social', csList.children.length + 1);
      var csGrid = document.createElement('div');
      csGrid.className = 'br-home-grid-social';
      var csOpts = Object.keys(SOCIAL_LABELS).map(function (k) {
        return { value: k, label: SOCIAL_LABELS[k], selected: k === 'globe' };
      });
      csGrid.appendChild(makeHomeField('Platform', 'select', { 'data-br-key': 'platform', options: csOpts }));
      csGrid.appendChild(makeHomeField('Profile URL', 'input', { type: 'url', 'data-br-key': 'url', placeholder: 'https://...', value: 'https://beyondresad.com' }));
      var csLbl = document.createElement('input');
      csLbl.type = 'hidden';
      csLbl.setAttribute('data-br-key', 'label');
      csLbl.value = 'Website';
      csGrid.appendChild(csLbl);
      csRow.appendChild(csGrid);
      csList.appendChild(csRow);
      syncHomeRepeaters('contact_social');
      markDirty();
    } else if (id === 'br-add-contact-hour') {
      var hList = document.getElementById('br-contact-hours-list');
      if (!hList || hList.children.length >= 8) return;
      var hRow = createHomeRowShell('contact_hours', hList.children.length + 1);
      var hGrid = document.createElement('div');
      hGrid.className = 'br-contact-grid-pair';
      hGrid.appendChild(makeHomeField('Day(s)', 'input', { type: 'text', 'data-br-key': 'label', value: 'Day' }));
      hGrid.appendChild(makeHomeField('Hours', 'input', { type: 'text', 'data-br-key': 'detail', value: '9:00 AM – 6:00 PM' }));
      hRow.appendChild(hGrid);
      hList.appendChild(hRow);
      syncHomeRepeaters('contact_hours');
      markDirty();
    } else if (id === 'br-add-contact-route') {
      var rtList = document.getElementById('br-contact-routing-list');
      if (!rtList || rtList.children.length >= 8) return;
      var rtRow = createHomeRowShell('contact_routing', rtList.children.length + 1);
      var rtGrid = document.createElement('div');
      rtGrid.className = 'br-contact-grid-pair';
      rtGrid.appendChild(makeHomeField('Inquiry Type', 'input', { type: 'text', 'data-br-key': 'label', value: 'Inquiry' }));
      rtGrid.appendChild(makeHomeField('Recommended Channel', 'input', { type: 'text', 'data-br-key': 'detail', value: 'WhatsApp or Email' }));
      rtRow.appendChild(rtGrid);
      rtList.appendChild(rtRow);
      syncHomeRepeaters('contact_routing');
      markDirty();
    } else if (id === 'br-add-contact-faq') {
      var cfList = document.getElementById('br-contact-faq-list');
      if (!cfList || cfList.children.length >= 10) return;
      var cfRow = createHomeRowShell('contact_faqs', cfList.children.length + 1);
      cfRow.appendChild(makeHomeField('Question', 'input', { type: 'text', 'data-br-key': 'question', value: '' }));
      cfRow.appendChild(makeHomeField('Answer', 'textarea', { 'data-br-key': 'answer', value: '' }));
      cfList.appendChild(cfRow);
      syncHomeRepeaters('contact_faqs');
      markDirty();
    }
  });
})();
