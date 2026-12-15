/* Giwandra cookie consent. Third-party tags load only after the visitor
   accepts the matching category. Choice is stored in the gw_consent cookie for 6 months. */
(function () {
  var NAME = 'gw_consent', VERSION = 1, T = window.GW_TAGS || {};
  var banner = document.getElementById('cookie-banner');
  var prefs = document.getElementById('cookie-prefs');
  var loaded = {};

  function read() {
    var m; try { m = document.cookie.match(/(?:^|; )gw_consent=([^;]*)/); } catch (e) { return null; }
    if (0) m = document.cookie.match(/(?:^|; )gw_consent=([^;]*)/);
    try { var v = m && JSON.parse(decodeURIComponent(m[1])); return v && v.v === VERSION ? v : null; } catch (e) { return null; }
  }
  function write(c) {
    c.v = VERSION; c.t = Date.now();
    try { document.cookie = NAME + '=' + encodeURIComponent(JSON.stringify(c)) + '; Max-Age=' + (60 * 60 * 24 * 182) + '; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : ''); } catch (e) {}
  }
  function script(src, attrs) {
    var s = document.createElement('script'); s.async = true; s.src = src;
    for (var k in attrs || {}) s.setAttribute(k, attrs[k]);
    document.head.appendChild(s);
  }
  function once(key, fn) { if (!loaded[key]) { loaded[key] = true; try { fn(); } catch (e) { console.warn('Tag failed', key, e); } } }
  function custom(id, target) {
    var tpl = document.getElementById(id); if (!tpl) return;
    Array.prototype.forEach.call(tpl.content.childNodes, function (n) {
      if (n.nodeName === 'SCRIPT') {
        var s = document.createElement('script');
        Array.prototype.forEach.call(n.attributes, function (a) { s.setAttribute(a.name, a.value); });
        s.text = n.textContent; target.appendChild(s);
      } else { target.appendChild(n.cloneNode(true)); }
    });
  }

  function apply(c) {
    window.gtag && gtag('consent', 'update', {
      analytics_storage: c.a ? 'granted' : 'denied',
      ad_storage: c.m ? 'granted' : 'denied', ad_user_data: c.m ? 'granted' : 'denied', ad_personalization: c.m ? 'granted' : 'denied'
    });
    if ((c.a || c.m) && T.gtm) once('gtm', function () {
      dataLayer.push({'gtm.start': Date.now(), event: 'gtm.js'});
      script('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(T.gtm));
    });
    if (c.a && T.ga4) once('ga4', function () {
      script('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(T.ga4));
      gtag('js', new Date()); gtag('config', T.ga4, {anonymize_ip: true});
    });
    if (c.a && T.clarity) once('clarity', function () {
      (function (c, l, a, r, i) { c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments); }; script('https://www.clarity.ms/tag/' + encodeURIComponent(i)); })(window, document, 'clarity', 'script', T.clarity);
    });
    if (c.m && T.meta) once('meta', function () {
      !function (f) { if (f.fbq) return; var n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); }; if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; }(window);
      script('https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', T.meta); fbq('track', 'PageView');
    });
    if (c.m && T.linkedin) once('linkedin', function () {
      window._linkedin_partner_id = T.linkedin;
      window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || []; window._linkedin_data_partner_ids.push(T.linkedin);
      window.lintrk = window.lintrk || function (a, b) { window.lintrk.q.push([a, b]); }; window.lintrk.q = window.lintrk.q || [];
      script('https://snap.licdn.com/li.lms-analytics/insight.min.js');
    });
    if (c.m && T.tiktok) once('tiktok', function () {
      !function (w, d, t) { w.TiktokAnalyticsObject = t; var ttq = w[t] = w[t] || []; ttq.methods = ['page', 'track', 'identify', 'instances', 'debug', 'on', 'off', 'once', 'ready', 'alias', 'group', 'enableCookie', 'disableCookie'];
        ttq.setAndDefer = function (t, e) { t[e] = function () { t.push([e].concat(Array.prototype.slice.call(arguments, 0))); }; };
        for (var i = 0; i < ttq.methods.length; i++) ttq.setAndDefer(ttq, ttq.methods[i]);
        ttq.load = function (e) { script('https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=' + encodeURIComponent(e) + '&lib=' + t); };
        ttq.load(T.tiktok); ttq.page(); }(window, document, 'ttq');
    });
    if (c.m) once('custom', function () { custom('gw-custom-head', document.head); custom('gw-custom-body', document.body); });
    document.dispatchEvent(new CustomEvent('gw:consent', {detail: c}));
  }

  function show(customise) {
    if (!banner) return;
    banner.hidden = false;
    var c = read() || {a: false, m: false};
    prefs.a.checked = !!c.a; prefs.m.checked = !!c.m;
    toggleCustomise(!!customise);
  }
  function toggleCustomise(on) {
    prefs.hidden = !on;
    banner.querySelector('[data-consent="customise"]').hidden = on;
    banner.querySelector('[data-consent="save"]').hidden = !on;
  }
  function decide(c) { write(c); apply(c); banner.hidden = true; }

  if (banner) {
    banner.addEventListener('click', function (e) {
      var b = e.target.closest('[data-consent]'); if (!b) return;
      var act = b.getAttribute('data-consent');
      if (act === 'accept') decide({a: true, m: true});
      else if (act === 'reject') decide({a: false, m: false});
      else if (act === 'customise') toggleCustomise(true);
      else if (act === 'save') decide({a: prefs.a.checked, m: prefs.m.checked});
    });
  }
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-cookie-settings]')) { e.preventDefault(); show(true); }
  });

  var existing = read();
  if (existing) apply(existing);
  else if (banner) show(false);
  window.GiwandraConsent = {open: function () { show(true); }, get: read};
})();
