/* Northline theme: vanilla port of the React landing page behaviour. */
(function () {
  'use strict';

  var NL = window.NL || {};
  var loadedAt = Date.now();
  var SELECT_EVENT = 'northline:select-service';

  function $(sel, root) { return (root || document).querySelector(sel); }
  function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }
  function swap(el, off, on) {
    if (!el) return;
    off.split(' ').forEach(function (c) { c && el.classList.remove(c); });
    on.split(' ').forEach(function (c) { c && el.classList.add(c); });
  }
  // Minimal sprintf for translated strings: %1$d / %1$s / %d / %s.
  function fmt(str, args) {
    var i = 0;
    return String(str).replace(/%(?:(\d+)\$)?[ds]/g, function (_, n) { return args[n ? n - 1 : i++]; });
  }
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  /* ---------- Tracking ---------- */

  function track(name, params) {
    if (typeof window.gtag === 'function') window.gtag('event', name, params || {});
  }
  function trackLead(values) {
    track('generate_lead', { service: values.service, timing: values.timing });
    if (NL.adsSendTo && typeof window.gtag === 'function') window.gtag('event', 'conversion', { send_to: NL.adsSendTo });
    if (typeof window.fbq === 'function') window.fbq('track', 'Lead');
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="tel:"]');
    if (!a) return;
    track('click_to_call', { link_url: a.getAttribute('href') });
    if (typeof window.fbq === 'function') window.fbq('track', 'Contact');
  });

  /* ---------- Attribution (UTM / gclid) ---------- */

  var ATTR_COOKIE = 'nl_attr';
  var ATTR_PARAMS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];

  function readAttr() {
    var m = document.cookie.match(/(?:^|; )nl_attr=([^;]*)/);
    if (!m) return null;
    try { return JSON.parse(decodeURIComponent(m[1])); } catch (err) { return null; }
  }
  function saveAttr(data) {
    var v = encodeURIComponent(JSON.stringify(data));
    document.cookie = ATTR_COOKIE + '=' + v + '; max-age=' + 60 * 60 * 24 * 90 + '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
  }
  (function captureAttr() {
    var params = new URLSearchParams(location.search);
    var fresh = {};
    var hasCampaign = false;
    ATTR_PARAMS.forEach(function (k) {
      var v = params.get(k);
      if (v) { fresh[k] = v.slice(0, 500); hasCampaign = true; }
    });
    var existing = readAttr();
    // A new campaign click replaces the stored source; otherwise the first visit is kept.
    if (existing && !hasCampaign) return;
    var ref = document.referrer && document.referrer.indexOf(location.host) === -1 ? document.referrer : '';
    fresh.landing = (location.origin + location.pathname + location.search).slice(0, 500);
    fresh.referrer = ref.slice(0, 500);
    saveAttr(fresh);
  })();

  /* ---------- Quote form ---------- */

  var card = $('[data-quote-card]');
  var form = card && $('[data-form]', card);

  var TILE_OFF = 'border-line bg-white hover:border-navy-900/35 hover:bg-cream/60';
  var TILE_ON = 'border-navy-900 bg-cream shadow-[inset_0_0_0_1px_#0B1B33]';
  var DOT_OFF = 'border-line-control bg-white text-transparent';
  var DOT_ON = 'border-navy-900 bg-navy-900 text-white';
  var INPUT_OK = 'border-line-control focus:border-navy-900 focus:ring-navy-900/10';
  var INPUT_ERR = 'border-red-500 focus:border-red-500 focus:ring-red-500/10';

  var step = 1;
  var status = 'idle';
  var values = { service: '', timing: '', zip: '', name: '', phone: '' };
  var source = '';
  var turnstileId = null;
  var turnstileToken = '';

  function formatPhone(raw) {
    var d = raw.replace(/\D/g, '').slice(0, 10);
    if (d.length < 4) return d;
    if (d.length < 7) return '(' + d.slice(0, 3) + ') ' + d.slice(3);
    return '(' + d.slice(0, 3) + ') ' + d.slice(3, 6) + '-' + d.slice(6);
  }

  function setTile(group, value) {
    var tiles = $$('[data-tile="' + group + '"]', card);
    var match = tiles.filter(function (btn) { return btn.getAttribute('data-value') === value; })[0];
    tiles.forEach(function (btn) {
      var on = btn === match;
      btn.tabIndex = btn === (match || tiles[0]) ? 0 : -1;
      btn.setAttribute('aria-checked', on ? 'true' : 'false');
      swap(btn, on ? TILE_OFF : TILE_ON, on ? TILE_ON : TILE_OFF);
      var icon = btn.querySelector('svg');
      if (icon && icon.parentNode === btn) swap(icon, on ? 'text-navy-900' : 'text-ember', on ? 'text-ember' : 'text-navy-900');
      swap(btn.lastElementChild, on ? DOT_OFF : DOT_ON, on ? DOT_ON : DOT_OFF);
    });
  }

  function fieldError(name, msg) {
    if (name === 'service' || name === 'timing') {
      var p = $('[data-error="' + name + '"]', card);
      p.textContent = msg || '';
      p.hidden = !msg;
      var group = $('[data-group="' + name + '"]', card);
      if (msg) {
        group.setAttribute('aria-invalid', 'true');
        group.setAttribute('aria-describedby', p.id);
      } else {
        group.removeAttribute('aria-invalid');
        group.removeAttribute('aria-describedby');
      }
      return;
    }
    var input = $('[name="' + name + '"]', form);
    var err = $('#' + input.id + '-error', card);
    input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (msg) input.setAttribute('aria-describedby', err.id); else input.removeAttribute('aria-describedby');
    swap(input, msg ? INPUT_OK : INPUT_ERR, msg ? INPUT_ERR : INPUT_OK);
    err.textContent = msg || '';
    err.hidden = !msg;
  }

  function clearErrors() {
    ['service', 'timing', 'zip', 'name', 'phone'].forEach(function (k) { fieldError(k, ''); });
    formError('');
  }

  function formError(msg) {
    var p = $('[data-error="form"]', card);
    p.textContent = msg || '';
    p.hidden = !msg;
  }

  function validate() {
    var e = {};
    if (step === 1 && !values.service) e.service = NL.errors.service;
    if (step === 2) {
      if (!values.timing) e.timing = NL.errors.timing;
      if (!/^\d{5}$/.test(values.zip)) e.zip = NL.errors.zip;
    }
    if (step === 3) {
      if (values.name.trim().length < 2) e.name = NL.errors.name;
      if (values.phone.replace(/\D/g, '').length !== 10) e.phone = NL.errors.phone;
    }
    return e;
  }

  function renderStep(animate) {
    var names = JSON.parse(card.getAttribute('data-step-names') || '[]');
    $('[data-step-label]', card).textContent = fmt(NL.i18n.step, [step, 3]);
    $('[data-step-name]', card).textContent = names[step - 1] || '';
    $$('[data-progress]', card).forEach(function (bar, i) { bar.style.width = i < step ? '100%' : '0%'; });
    $$('[data-panel]', card).forEach(function (panel) {
      var on = Number(panel.getAttribute('data-panel')) === step;
      panel.hidden = !on;
      panel.classList.remove('nl-step-in');
      if (on && animate) { void panel.offsetWidth; panel.classList.add('nl-step-in'); }
    });
    $('[data-back]', card).hidden = step === 1;
    $('[data-consent]', card).hidden = step !== 3;
    labelNode().nodeValue = step === 3 ? card.getAttribute('data-submit-label') : card.getAttribute('data-continue-label');
    if (step === 3) mountTurnstile();
  }

  // Moves focus to the visible step's prompt, or to the heading once the form has been sent.
  function focusQuote() {
    var el = status === 'success' ? $('[data-ok-heading]', card) : $('#quote-step-' + step, card);
    if (el) el.focus({ preventScroll: true });
  }

  function goTo(n) {
    step = n;
    renderStep(true);
    focusQuote();
  }

  // The submit button's first text node holds the label (no wrapper, to match the original DOM).
  function labelNode() {
    var btn = $('[data-submit]', card);
    if (!btn.firstChild || btn.firstChild.nodeType !== 3) btn.insertBefore(document.createTextNode(''), btn.firstChild);
    return btn.firstChild;
  }

  function setBusy(busy) {
    var btn = $('[data-submit]', card);
    // Not `disabled`: that would drop keyboard focus. Double submits are blocked by `status`.
    btn.setAttribute('aria-disabled', busy ? 'true' : 'false');
    if (busy) btn.setAttribute('data-label', labelNode().nodeValue);
    labelNode().nodeValue = busy ? '' : btn.getAttribute('data-label') || labelNode().nodeValue;
    $('[data-label-icon]', card).style.display = busy ? 'none' : '';
    $('[data-label-busy]', card).hidden = !busy;
  }

  function mountTurnstile() {
    if (!NL.turnstile || turnstileId !== null || !window.turnstile) return;
    turnstileId = window.turnstile.render($('[data-turnstile]', card), {
      sitekey: NL.turnstile,
      appearance: 'interaction-only',
      callback: function (token) { turnstileToken = token; },
      'expired-callback': function () { turnstileToken = ''; }
    });
  }

  function showSuccess() {
    var first = values.name.trim().split(' ')[0];
    $('[data-ok-heading]', card).innerHTML = NL.okHeading.replace('{first_name}', esc(first));
    $('[data-ok-text]', card).innerHTML = NL.okText.replace('{lead_phone}', '<span class="font-semibold text-navy-900">' + esc(values.phone) + '</span>');
    $('[data-ok="service"]', card).textContent = NL.services[values.service] || '';
    $('[data-ok="timing"]', card).textContent = NL.timings[values.timing] || '';
    $('[data-ok="zip"]', card).textContent = values.zip;
    $('[data-quote-form]', card).hidden = true;
    var ok = $('[data-success]', card);
    ok.hidden = false;
    ok.classList.add('nl-pop');
    focusQuote();
  }

  function submit() {
    if (NL.turnstile && !turnstileToken) {
      formError(NL.errors.captcha);
      return;
    }
    status = 'submitting';
    setBusy(true);
    var payload = {
      service: values.service, timing: values.timing, zip: values.zip, name: values.name, phone: values.phone,
      website: form.elements.website.value, elapsed: Date.now() - loadedAt, source: source,
      turnstile: turnstileToken, attribution: readAttr() || {}
    };
    fetch(NL.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload), credentials: 'omit' })
      .then(function (r) { return r.json().catch(function () { return {}; }); })
      .then(function (res) {
        if (!res || !res.ok) throw res || {};
        status = 'success';
        if (NL.after === 'thanks' && NL.thanksUrl) {
          try { sessionStorage.setItem('nl_lead', JSON.stringify({ service: values.service, timing: values.timing })); } catch (err) { /* private mode */ }
          location.href = NL.thanksUrl;
          return;
        }
        trackLead(values);
        showSuccess();
      })
      .catch(function (res) {
        status = 'idle';
        setBusy(false);
        if (window.turnstile && turnstileId !== null) { window.turnstile.reset(turnstileId); turnstileToken = ''; }
        formError(res && res.error === 'captcha' ? NL.errors.captcha : NL.errors.server);
      });
  }

  function next() {
    var e = validate();
    clearErrors();
    var invalid = Object.keys(e);
    if (invalid.length) {
      invalid.forEach(function (k) { fieldError(k, e[k]); });
      // validate() adds keys in visual order, so the first one is the first field on screen.
      var first = $('[data-tile="' + invalid[0] + '"]', card) || form.elements[invalid[0]];
      first.focus();
      return;
    }
    if (step < 3) { goTo(step + 1); return; }
    submit();
  }

  if (form) {
    card.setAttribute('data-continue-label', labelNode().nodeValue.trim());
    card.setAttribute('data-submit-label', card.getAttribute('data-submit-label') || NL.submitLabel || '');

    $$('[data-tile]', card).forEach(function (btn) {
      btn.addEventListener('click', function () {
        var group = btn.getAttribute('data-tile');
        values[group] = btn.getAttribute('data-value');
        setTile(group, values[group]);
        fieldError(group, '');
      });
      btn.addEventListener('keydown', function (e) {
        if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return;
        var dir = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
        if (!dir) return;
        e.preventDefault();
        var tiles = $$('[data-tile="' + btn.getAttribute('data-tile') + '"]', card);
        var to = tiles[(tiles.indexOf(btn) + dir + tiles.length) % tiles.length];
        to.focus();
        to.click();
      });
    });

    form.elements.zip.addEventListener('input', function (e) {
      e.target.value = e.target.value.replace(/\D/g, '').slice(0, 5);
      values.zip = e.target.value;
      fieldError('zip', '');
    });
    form.elements.name.addEventListener('input', function (e) {
      values.name = e.target.value;
      fieldError('name', '');
    });
    form.elements.phone.addEventListener('input', function (e) {
      e.target.value = formatPhone(e.target.value);
      values.phone = e.target.value;
      fieldError('phone', '');
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (status === 'idle') next();
    });
    $('[data-back]', card).addEventListener('click', function () {
      if (status !== 'idle') return;
      clearErrors();
      if (step > 1) goTo(step - 1);
    });

    window.addEventListener(SELECT_EVENT, function (e) {
      if (status !== 'idle') return;
      values.service = e.detail;
      setTile('service', e.detail);
      clearErrors();
      goTo(1);
    });
  }

  function openQuote(service) {
    var el = document.getElementById('quote');
    if (!el) return;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    el.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
    if (service) {
      source = service;
      window.dispatchEvent(new CustomEvent(SELECT_EVENT, { detail: service }));
    }
    if (status !== 'submitting') focusQuote();
  }

  $$('[data-quote]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openQuote(btn.getAttribute('data-quote') || '');
    });
  });

  /* ---------- Countdown ---------- */

  var cd = $('[data-countdown]');
  if (cd) {
    var target = new Date(cd.getAttribute('data-countdown')).getTime();
    var tick = function () {
      var diff = Math.max(0, target - Date.now());
      var d = Math.floor(diff / 86400000);
      var h = Math.floor((diff / 3600000) % 24);
      var m = Math.floor((diff / 60000) % 60);
      var pad = function (n) { return String(n).padStart(2, '0'); };
      $('[data-unit="days"]', cd).textContent = pad(d);
      $('[data-unit="hours"]', cd).textContent = pad(h);
      $('[data-unit="mins"]', cd).textContent = pad(m);
      cd.setAttribute('aria-label', fmt(NL.i18n.remaining, [d, h, m]));
    };
    tick();
    setInterval(tick, 30000);
  }

  /* ---------- FAQ accordion (one open at a time) ---------- */

  var faq = $('[data-faq]');
  if (faq) {
    var EASE = 'cubic-bezier(0.23, 1, 0.32, 1)';
    var setOpen = function (btn, open) {
      var panel = document.getElementById(btn.getAttribute('aria-controls'));
      var circle = btn.lastElementChild;
      var icon = circle.querySelector('svg');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      swap(circle, open ? 'border-line-strong text-navy-900' : 'border-navy-900 bg-navy-900 text-white', open ? 'border-navy-900 bg-navy-900 text-white' : 'border-line-strong text-navy-900');
      icon.classList.toggle('rotate-45', open);
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (open) {
        panel.hidden = false;
        if (reduce) return;
        var h = panel.scrollHeight;
        panel.animate([{ height: '0px', opacity: 0 }, { height: h + 'px', opacity: 1 }], { duration: 220, easing: EASE });
      } else {
        if (reduce) { panel.hidden = true; return; }
        var anim = panel.animate([{ height: panel.offsetHeight + 'px', opacity: 1 }, { height: '0px', opacity: 0 }], { duration: 220, easing: EASE });
        anim.onfinish = function () { if (btn.getAttribute('aria-expanded') === 'false') panel.hidden = true; };
      }
    };
    var triggers = $$('button[aria-controls]', faq);
    triggers.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var open = btn.getAttribute('aria-expanded') === 'true';
        triggers.forEach(function (other) {
          if (other !== btn && other.getAttribute('aria-expanded') === 'true') setOpen(other, false);
        });
        setOpen(btn, !open);
      });
    });
  }

  /* ---------- Service area chips <-> map pins ---------- */

  var area = $('[data-area]');
  if (area) {
    var chips = $$('[data-area-chip]', area);
    var pins = $$('[data-area-pin]', area);
    var pressed = null;
    // Hover and focus only highlight; aria-pressed follows the clicked chip.
    var setActive = function (name) {
      chips.forEach(function (chip) {
        var chipName = chip.getAttribute('data-area-chip');
        var on = chipName === name || chipName === pressed;
        chip.setAttribute('aria-pressed', chipName === pressed ? 'true' : 'false');
        swap(chip, on ? 'border-line bg-cream text-navy-900' : 'border-navy-900 bg-navy-900 text-white', on ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-cream text-navy-900');
        swap(chip.querySelector('svg'), on ? 'text-muted' : 'text-ember', on ? 'text-ember' : 'text-muted');
      });
      pins.forEach(function (pin) {
        var pinName = pin.getAttribute('data-area-pin');
        var on = pinName === name || pinName === pressed;
        var dot = pin.querySelector('[data-dot]');
        var label = pin.querySelector('[data-label]');
        pin.querySelector('[data-halo]').style.display = on ? '' : 'none';
        dot.setAttribute('r', on ? '7.5' : '5.5');
        dot.setAttribute('fill', on ? '#F26B1D' : '#fff');
        dot.setAttribute('stroke', on ? '#fff' : '#0B1B33');
        dot.setAttribute('stroke-width', on ? '2.5' : '1.6');
        label.setAttribute('font-size', on ? '13' : '12');
        label.setAttribute('font-weight', on ? '700' : '500');
        label.setAttribute('fill', on ? '#0B1B33' : '#38445A');
      });
    };
    chips.forEach(function (chip) {
      var name = chip.getAttribute('data-area-chip');
      chip.addEventListener('mouseenter', function () { setActive(name); });
      chip.addEventListener('mouseleave', function () { setActive(null); });
      chip.addEventListener('focus', function () { setActive(name); });
      chip.addEventListener('blur', function () { setActive(null); });
      chip.addEventListener('click', function () {
        pressed = pressed === name ? null : name;
        setActive(pressed);
      });
    });
    pins.forEach(function (pin) {
      var name = pin.getAttribute('data-area-pin');
      pin.addEventListener('mouseenter', function () { setActive(name); });
      pin.addEventListener('mouseleave', function () { setActive(null); });
    });
  }

  /* ---------- Thank-you page: fire the conversion once ---------- */

  if ($('[data-thanks]')) {
    try {
      var lead = sessionStorage.getItem('nl_lead');
      if (lead) {
        sessionStorage.removeItem('nl_lead');
        trackLead(JSON.parse(lead));
      }
    } catch (err) { /* private mode */ }
  }
})();
