(() => {
  'use strict';

  const $ = (id) => document.getElementById(id);
  const LANG = window.APP_LANG === 'en' ? 'en' : 'fa';
  const I18N = window.APP_I18N || {};
  const T = (key, fallback) => I18N[key] || fallback || key;
  const NUM_LOCALE = LANG === 'en' ? 'en-US' : 'fa-IR';
  const fmt = (s, ...args) => { let i = 0; return s.replace(/%s/g, () => args[i++]); };
  const reduceMotion = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  function escapeHtml(str) {
    return String(str)
      .replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;').replaceAll("'", '&#039;');
  }
  const renderAlert = (type, msg) => `<div class="alert alert-${type}" role="alert"><span>${escapeHtml(msg)}</span></div>`;

  /* ---------- Toast + copy ---------- */
  function showToast(msg) {
    let toast = document.querySelector('.copy-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'copy-toast';
      toast.setAttribute('role', 'status');
      document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.classList.add('show');
    clearTimeout(showToast.t);
    showToast.t = setTimeout(() => toast.classList.remove('show'), 2000);
  }

  async function copyText(text, okMsg) {
    try {
      await navigator.clipboard.writeText(text);
    } catch {
      // Fallback for insecure contexts / older browsers
      const ta = document.createElement('textarea');
      ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
      document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); } catch { /* ignore */ }
      ta.remove();
    }
    showToast(okMsg);
  }

  function initCopy() {
    $('copyIpBtn')?.addEventListener('click', (e) => copyText(e.currentTarget.dataset.ip || '', T('IP Copied')));
    document.addEventListener('click', (e) => {
      const el = e.target.closest?.('[data-copy]');
      if (el && el.dataset.copy) copyText(el.dataset.copy, T('Copied'));
    });
  }

  /* ---------- Theme ---------- */
  function initTheme() {
    $('themeToggle')?.addEventListener('click', () => {
      const root = document.documentElement;
      const toDark = root.getAttribute('data-theme') !== 'dark';
      if (toDark) root.setAttribute('data-theme', 'dark'); else root.removeAttribute('data-theme');
      try { localStorage.setItem('theme', toDark ? 'dark' : 'light'); } catch { /* private mode */ }
    });
  }

  /* ---------- Subnet calculator ---------- */
  async function calculateIP(ip, subnet) {
    const resp = await fetch('/ip_calculator.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'ip=' + encodeURIComponent(ip) + '&subnet=' + encodeURIComponent(subnet) + '&lang=' + encodeURIComponent(LANG),
    });
    const text = await resp.text();
    let data;
    try { data = JSON.parse(text); } catch { throw new Error(T('Calc Invalid Response')); }
    if (!resp.ok || !data.ok) throw new Error(data.error || T('Calc Generic Error'));
    return data.result;
  }

  function renderCalcTable(r) {
    const rows = [
      [T('Calc Network Address'), r.network_address], [T('Calc Broadcast Address'), r.broadcast_address],
      [T('Calc First Usable'), r.first_usable], [T('Calc Last Usable'), r.last_usable],
      [T('Calc Subnet Mask'), r.subnet_mask], [T('Calc CIDR'), r.cidr],
      [T('Calc Total Addresses'), r.total_addresses], [T('Calc Usable Hosts'), r.usable_hosts],
      [T('Calc Host Bits'), r.host_bits],
    ];
    const tbody = rows.map(([k, v]) => `<tr><th scope="row">${escapeHtml(k)}</th><td>${escapeHtml(String(v))}</td></tr>`).join('');
    return `<table class="calc-table"><tbody>${tbody}</tbody></table>`;
  }

  function initCalculator() {
    const form = $('ipCalcForm');
    const out = $('ipCalcResult');
    if (!form || !out) return;
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const ip = $('ipAddress')?.value?.trim() || '';
      const subnet = $('subnet')?.value?.trim() || '';
      if (!ip || !subnet) { out.innerHTML = renderAlert('danger', T('Calc Missing Fields')); return; }
      out.innerHTML = `<div class="spinner" role="status" aria-label="${escapeHtml(T('Calculating'))}"></div>`;
      try { out.innerHTML = renderCalcTable(await calculateIP(ip, subnet)); }
      catch (err) { out.innerHTML = renderAlert('danger', err?.message || T('Calc Generic Error')); }
    });
  }

  /* ---------- Live clock at the IP's location ---------- */
  function initClock() {
    const el = $('localTime');
    const tz = el?.dataset.tz;
    if (!el || !tz) return;
    let f;
    try { f = new Intl.DateTimeFormat('en-GB', { timeZone: tz, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }); }
    catch { return; }
    const tick = () => { el.textContent = f.format(new Date()); };
    tick();
    setInterval(tick, 1000);
  }

  /* ---------- Device & browser card (read locally, never sent) ---------- */
  function parseUA() {
    const ua = navigator.userAgent || '';
    const uad = navigator.userAgentData;
    let browser = 'Unknown';
    const pick = (re) => { const m = ua.match(re); return m ? m[1].split('.')[0] : ''; };
    if (/Edg(e|A|iOS)?\//.test(ua)) browser = 'Edge ' + pick(/Edg(?:e|A|iOS)?\/([\d.]+)/);
    else if (/OPR\/|Opera/.test(ua)) browser = 'Opera ' + pick(/OPR\/([\d.]+)/);
    else if (/SamsungBrowser\//.test(ua)) browser = 'Samsung Internet ' + pick(/SamsungBrowser\/([\d.]+)/);
    else if (/UCBrowser\//.test(ua)) browser = 'UC Browser ' + pick(/UCBrowser\/([\d.]+)/);
    else if (/Vivaldi\//.test(ua)) browser = 'Vivaldi ' + pick(/Vivaldi\/([\d.]+)/);
    else if (/(Firefox|FxiOS)\//.test(ua)) browser = 'Firefox ' + pick(/(?:Firefox|FxiOS)\/([\d.]+)/);
    else if (/(Chrome|CriOS)\//.test(ua)) browser = 'Chrome ' + pick(/(?:Chrome|CriOS)\/([\d.]+)/);
    else if (/Safari\//.test(ua) && /Version\//.test(ua)) browser = 'Safari ' + pick(/Version\/([\d.]+)/);

    let os = 'Unknown';
    if (/Windows NT 10/.test(ua)) os = 'Windows 10/11';
    else if (/Windows NT 6\.3/.test(ua)) os = 'Windows 8.1';
    else if (/Windows NT 6\.[12]/.test(ua)) os = 'Windows 7/8';
    else if (/Windows/.test(ua)) os = 'Windows';
    else if (/Android/.test(ua)) os = 'Android ' + (ua.match(/Android ([\d.]+)/)?.[1]?.split('.')[0] || '');
    else if (/iPhone|iPad|iPod/.test(ua)) os = 'iOS ' + (ua.match(/OS (\d+)[_\d]*/)?.[1] || '');
    else if (/Mac OS X|Macintosh/.test(ua)) os = 'macOS';
    else if (/CrOS/.test(ua)) os = 'ChromeOS';
    else if (/Linux/.test(ua)) os = 'Linux';
    else if (uad?.platform) os = uad.platform;

    const touch = (navigator.maxTouchPoints || 0) > 1;
    let type = 'desktop';
    if (/iPad|Tablet/.test(ua) || (/Macintosh/.test(ua) && touch)) type = 'tablet';
    else if (/Android/.test(ua) && !/Mobile/.test(ua)) type = 'tablet';
    else if (/Mobi|iPhone|iPod|Android/.test(ua) || uad?.mobile) type = 'mobile';
    return { browser: browser.trim(), os: os.trim(), type };
  }

  function tzOffsetMinutes(tz) {
    try {
      const parts = new Intl.DateTimeFormat('en-US', { timeZone: tz, timeZoneName: 'longOffset' }).formatToParts(new Date());
      const name = parts.find((p) => p.type === 'timeZoneName')?.value || 'GMT';
      const m = name.match(/GMT([+-])(\d{2}):?(\d{2})?/);
      return m ? (m[1] === '-' ? -1 : 1) * (parseInt(m[2], 10) * 60 + parseInt(m[3] || '0', 10)) : 0;
    } catch { return null; }
  }

  function initDevice() {
    const list = $('deviceList');
    if (!list) return;
    const set = (k, v) => { const el = list.querySelector(`[data-dev="${k}"]`); if (el) el.textContent = v; };
    const info = parseUA();
    const types = { mobile: T('Device Mobile'), tablet: T('Device Tablet'), desktop: T('Device Desktop') };
    set('browser', info.browser);
    const nodeSub = document.querySelector('[data-node-device]');
    if (nodeSub) nodeSub.textContent = `${info.os} · ${info.browser}`;
    set('os', info.os);
    set('type', types[info.type]);
    const dpr = window.devicePixelRatio ? ` ×${Math.round(window.devicePixelRatio * 100) / 100}` : '';
    set('screen', screen.width && screen.height ? `${screen.width}×${screen.height}${dpr}` : `${window.innerWidth}×${window.innerHeight}${dpr}`);
    set('lang', (navigator.languages && navigator.languages.length ? navigator.languages.slice(0, 3) : [navigator.language]).join(', '));
    const tz = (() => { try { return Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch { return ''; } })();
    set('tz', tz || T('Unknown'));
    const c = navigator.connection;
    set('net', c ? [c.effectiveType, c.downlink ? c.downlink + ' Mbps' : '', c.rtt ? c.rtt + ' ms' : ''].filter(Boolean).join(' · ') || T('Unknown') : T('Unknown'));
    set('cookies', navigator.cookieEnabled ? T('Enabled') : T('Disabled'));

    // Does the browser's time zone agree with the IP's? A mismatch is the classic VPN tell.
    const ipTz = $('localTime')?.dataset.tz;
    const match = $('deviceList').querySelector('[data-dev="tzmatch"]');
    if (tz && ipTz && match) {
      const a = tzOffsetMinutes(tz);
      const b = tzOffsetMinutes(ipTz);
      const same = a !== null && b !== null ? a === b : tz === ipTz;
      match.textContent = same ? T('Tz Match') : T('Tz Mismatch');
      match.style.color = same ? 'var(--success)' : 'var(--warning)';
      if (!same) {
        const ul = $('insightList');
        if (ul) {
          const li = document.createElement('li');
          li.className = 'is-warn';
          li.innerHTML = '<span class="insight-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span><span></span>';
          const span = li.lastElementChild;
          span.append(fmt(T('Insight Tz Mismatch'), tz, ipTz) + ' ');
          const a2 = document.createElement('a');
          a2.href = T('vpnUrl');
          a2.textContent = T('Insight Learn VPN');
          span.append(a2);
          ul.insertBefore(li, ul.firstChild);
        }
      }
    } else if (match) {
      match.remove();
    }
  }

  /* ======================================================================
     MAPS
     Iran  → self-hosted SVG (province outlines + 150 cities), instant and
             independent of any external server — the old Leaflet/OSM tiles
             were slow or blocked for many visitors in Iran.
     World → Leaflet + OpenStreetMap, loaded only when the map scrolls into
             view (never render-blocking) with a graceful fallback.
     ====================================================================== */
  const NS = 'http://www.w3.org/2000/svg';
  const haversineKm = (a, b, c, d) => {
    const R = 6371, rad = Math.PI / 180;
    const dLat = (c - a) * rad, dLng = (d - b) * rad;
    const h = Math.sin(dLat / 2) ** 2 + Math.cos(a * rad) * Math.cos(c * rad) * Math.sin(dLng / 2) ** 2;
    return 2 * R * Math.asin(Math.sqrt(h));
  };

  const GEO_LABELS = {
    // [lat, lng, fa, en, kind]
    items: [
      [38.7, 51.2, 'دریای خزر', 'Caspian Sea', 'sea'],
      [27.3, 50.2, 'خلیج فارس', 'Persian Gulf', 'sea'],
      [24.85, 58.3, 'دریای عمان', 'Gulf of Oman', 'sea'],
      [32.9, 44.3, 'عراق', 'Iraq', 'nb'],
      [39.9, 43.45, 'ترکیه', 'Türkiye', 'nb'],
      [40.2, 47.9, 'آذربایجان', 'Azerbaijan', 'nb'],
      [38.95, 60.4, 'ترکمنستان', 'Turkmenistan', 'nb'],
      [33.4, 63.0, 'افغانستان', 'Afghanistan', 'nb'],
      [28.5, 63.2, 'پاکستان', 'Pakistan', 'nb'],
    ],
  };
  const LABEL_SIDE = { Karaj: 'l', Qazvin: 'l', Shahrekord: 'l', Bushehr: 'l', Zanjan: 'l', Hamadan: 'l' };

  async function initIranMap(frame, cfg) {
    const ver = encodeURIComponent(cfg.v || '1');
    const [mapData, cityData] = await Promise.all([
      fetch(`/assets/data/iran-map.json?v=${ver}`).then((r) => { if (!r.ok) throw new Error('map'); return r.json(); }),
      fetch(`/assets/data/iran-cities.json?v=${ver}`).then((r) => r.ok ? r.json() : { cities: [] }).catch(() => ({ cities: [] })),
    ]);
    const P = mapData.proj;
    const W = mapData.width, H = mapData.height;
    const cities = cityData.cities || [];
    const name = (o) => (LANG === 'fa' ? o.fa : o.en);
    const proj = (lat, lng) => [(lng - P.lngMin) * P.kx, (P.latMax - lat) * P.ky];
    const provByKey = Object.fromEntries(mapData.provinces.map((p) => [p.key, p]));
    const hasPin = typeof cfg.lat === 'number' && typeof cfg.lng === 'number';
    const countryOnly = cfg.precision === 'country';

    // ---- build SVG markup ----
    let g = '';
    for (let lng = 44; lng <= 64; lng += 2) { const [x] = proj(30, lng); g += `<line x1="${x.toFixed(1)}" y1="0" x2="${x.toFixed(1)}" y2="${H}"/>`; }
    for (let lat = 26; lat <= 40; lat += 2) { const [, y] = proj(lat, 50); g += `<line x1="0" y1="${y.toFixed(1)}" x2="${W}" y2="${y.toFixed(1)}"/>`; }
    let svg = `<svg class="iran-svg${countryOnly ? ' is-country' : ''}" viewBox="0 0 ${W} ${H}" preserveAspectRatio="xMidYMid meet" focusable="false" aria-hidden="true">`;
    svg += `<g class="grat">${g}</g><g class="provs">`;
    for (const p of mapData.provinces) {
      svg += `<path class="prov${p.key === cfg.province ? ' is-active' : ''}" data-k="${p.key}" d="${p.d}"/>`;
    }
    svg += '</g><g class="geo">';
    for (const [lat, lng, fa, en, kind] of GEO_LABELS.items) {
      const [x, y] = proj(lat, lng);
      svg += `<text class="${kind === 'sea' ? 'geo-lbl' : 'nb-lbl'}" x="${x.toFixed(1)}" y="${y.toFixed(1)}">${escapeHtml(LANG === 'fa' ? fa : en)}</text>`;
    }
    svg += '</g><g class="cities">';
    // draw minor cities first so capitals sit on top
    for (const c of [...cities].sort((a, b) => b.r - a.r)) {
      const [x, y] = proj(c.lat, c.lng);
      const left = LABEL_SIDE[c.en] === 'l';
      const r = c.r === 1 ? 4.6 : c.r === 2 ? 3.4 : 2.6;
      const lx = left ? -(r + 3) : (r + 3);
      svg += `<g class="city c${c.r}" transform="translate(${x.toFixed(1)} ${y.toFixed(1)})"><g class="s">`
        + `<circle class="dot" r="${r}"/>`
        + `<text class="lbl" x="${lx}" y="4.5" text-anchor="${left ? 'end' : 'start'}">${escapeHtml(name(c))}</text></g></g>`;
    }
    svg += '</g><g class="layer-ip"></g><g class="layer-gps"></g></svg>';
    frame.insertAdjacentHTML('beforeend', svg);
    const svgEl = frame.querySelector('svg.iran-svg');
    const layerIp = svgEl.querySelector('.layer-ip');
    const layerGps = svgEl.querySelector('.layer-gps');
    const el = (tag, attrs) => { const n = document.createElementNS(NS, tag); for (const k in attrs) n.setAttribute(k, attrs[k]); return n; };

    // ---- viewBox animation (focus a province / reset) ----
    let vb = { x: 0, y: 0, w: W, h: H };
    const applyVb = (v) => {
      vb = v;
      svgEl.setAttribute('viewBox', `${v.x.toFixed(1)} ${v.y.toFixed(1)} ${v.w.toFixed(1)} ${v.h.toFixed(1)}`);
      const kRaw = v.w / W;
      svgEl.style.setProperty('--k', Math.max(kRaw, 0.42).toFixed(4));   // markers: floor so they grow a little when zoomed in
      svgEl.style.setProperty('--kl', Math.max(kRaw, 0.5).toFixed(4));   // labels: slightly larger floor so they stay legible
      svgEl.classList.toggle('is-zoomed', v.w < W * 0.8);
    };
    let raf = 0;
    const animateTo = (t) => {
      cancelAnimationFrame(raf);
      if (reduceMotion) { applyVb(t); return; }
      const from = { ...vb }, start = performance.now(), dur = 550;
      const step = (now) => {
        const p = Math.min(1, (now - start) / dur), e = 1 - Math.pow(1 - p, 3);
        applyVb({ x: from.x + (t.x - from.x) * e, y: from.y + (t.y - from.y) * e, w: from.w + (t.w - from.w) * e, h: from.h + (t.h - from.h) * e });
        if (p < 1) raf = requestAnimationFrame(step);
      };
      raf = requestAnimationFrame(step);
    };
    const fit = (cx, cy, w) => { const h = w * (H / W); return { x: cx - w / 2, y: cy - h / 2, w, h }; };
    const clampVb = (v) => ({ ...v, x: Math.max(-20, Math.min(W - v.w + 20, v.x)), y: Math.max(-20, Math.min(H - v.h + 20, v.y)) });
    const provinceView = (key) => {
      const path = svgEl.querySelector(`.prov[data-k="${key}"]`);
      if (!path) return null;
      const b = path.getBBox();
      const w = Math.max(b.width * 1.25, (b.height * 1.25) * (W / H), 260);
      return clampVb(fit(b.x + b.width / 2, b.y + b.height / 2, Math.min(w, W)));
    };

    const toggle = $('mapToggle');
    let focusedKey = null;
    const setToggle = () => {
      if (!toggle) return;
      const label = focusedKey ? (LANG === 'fa' ? 'نمای کل ایران' : 'Whole of Iran') : (cfg.province ? (LANG === 'fa' ? 'نمای استان' : 'Province view') : '');
      toggle.hidden = !label;
      toggle.textContent = label;
    };
    const focusProvince = (key) => { const v = provinceView(key); if (v) { focusedKey = key; animateTo(v); setToggle(); } };
    const resetView = () => { focusedKey = null; animateTo({ x: 0, y: 0, w: W, h: H }); setToggle(); };
    toggle?.addEventListener('click', () => (focusedKey ? resetView() : focusProvince(cfg.province)));

    // ---- IP marker ----
    if (hasPin) {
      const [x, y] = proj(cfg.lat, cfg.lng);
      const label = escapeHtml(cfg.label || '');
      let pin = `<g class="pin" transform="translate(${x.toFixed(1)} ${y.toFixed(1)})"><g class="s">`;
      if (cfg.precision === 'region') pin += '<circle class="pin-area" r="30"/>';
      pin += '<circle class="pin-ring" r="9"/>'
        + '<path class="pin-body" d="M0 0C-9-13-14-19-14-26a14 14 0 1 1 28 0C14-19 9-13 0 0z"/><circle class="pin-dot" cx="0" cy="-26" r="5"/>';
      if (label) pin += `<g class="pin-label" transform="translate(0 -58)"><rect rx="9" ry="9"/><text>${label}</text></g>`;
      pin += '</g></g>';
      layerIp.insertAdjacentHTML('beforeend', pin);
      svgEl.querySelectorAll('.pin-label').forEach((gEl) => {
        const t = gEl.querySelector('text'), r = gEl.querySelector('rect');
        try { const b = t.getBBox(); r.setAttribute('x', b.x - 10); r.setAttribute('y', b.y - 5); r.setAttribute('width', b.width + 20); r.setAttribute('height', b.height + 10); } catch { /* not rendered */ }
      });
    }

    // ---- province hover / tap ----
    const tip = document.createElement('div');
    tip.className = 'map-tip'; tip.hidden = true;
    frame.appendChild(tip);
    let tipTimer = 0;
    const showTip = (path, ev) => {
      const p = provByKey[path.dataset.k];
      if (!p) return;
      const r = frame.getBoundingClientRect();
      tip.textContent = LANG === 'fa' ? `${p.fa}` : `${p.en}`;
      tip.style.left = `${ev.clientX - r.left}px`;
      tip.style.top = `${ev.clientY - r.top}px`;
      tip.hidden = false;
    };
    svgEl.addEventListener('pointermove', (ev) => { const p = ev.target.closest?.('.prov'); if (p) showTip(p, ev); else tip.hidden = true; });
    svgEl.addEventListener('pointerleave', () => { tip.hidden = true; });
    svgEl.addEventListener('click', (ev) => {
      const p = ev.target.closest?.('.prov');
      if (!p) return;
      if (ev.pointerType === 'touch') { showTip(p, ev); clearTimeout(tipTimer); tipTimer = setTimeout(() => { tip.hidden = true; }, 1800); }
      if (focusedKey === p.dataset.k) resetView(); else focusProvince(p.dataset.k);
    });

    // ---- precision chip ----
    if (countryOnly) {
      const chip = document.createElement('div');
      chip.className = 'map-chip';
      chip.textContent = T('Map Country Only');
      frame.appendChild(chip);
    }

    frame.classList.add('is-ready');
    // initial view: focus the province when we know it (the pin is then easy to read)
    if (cfg.province && cfg.precision !== 'country') focusProvince(cfg.province); else setToggle();

    // ---- GPS ----
    return {
      showGps(lat, lng, acc) {
        const [x, y] = proj(lat, lng);
        const [w, s, e, n] = [P.bbox[0], P.bbox[1], P.bbox[2], P.bbox[3]];
        const inIran = lng >= w && lng <= e && lat >= s && lat <= n;
        layerGps.replaceChildren();
        const gg = el('g', { class: 'gps', transform: `translate(${x.toFixed(1)} ${y.toFixed(1)})` });
        const accR = Math.max(6, (acc / 111320) * P.ky);
        gg.append(el('circle', { class: 'gps-acc', r: accR.toFixed(1) }));
        const s2 = el('g', { class: 's', style: 'transform:scale(var(--k,1))' });
        s2.append(el('circle', { class: 'gps-pulse', r: 9 }), el('circle', { class: 'gps-dot', r: 7 }));
        gg.append(s2);
        layerGps.append(gg);
        const out = { inIran };
        if (inIran) {
          const pt = new DOMPoint(x, y);
          const hit = [...svgEl.querySelectorAll('.prov')].find((p) => { try { return p.isPointInFill(pt); } catch { return false; } });
          out.province = hit ? provByKey[hit.dataset.k] : null;
          let best = null, bestD = Infinity;
          for (const c of cities) { const d = haversineKm(lat, lng, c.lat, c.lng); if (d < bestD) { bestD = d; best = c; } }
          if (best) { out.city = best; out.km = bestD; }
          if (!out.province && best && provByKey[best.p]) out.province = provByKey[best.p];
          animateTo(clampVb(fit(x, y, Math.max(W * 0.22, 240))));
          focusedKey = '__gps';
          setToggle();
        }
        return out;
      },
      cityName: name,
      provName: name,
    };
  }

  /* ---- World view (Leaflet, on demand) ---- */
  const PIN_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>';
  const GPS_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M22 12h-3M5 12H2"/><circle cx="12" cy="12" r="8"/></svg>';

  let leafletPromise = null;
  function loadLeaflet() {
    if (window.L && window.L.map) return Promise.resolve();
    if (leafletPromise) return leafletPromise;
    leafletPromise = new Promise((resolve, reject) => {
      const css = document.createElement('link');
      css.rel = 'stylesheet';
      css.href = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css';
      css.integrity = 'sha512-Zcn6bjR/8RZbLEpLIeOwNtzREBAJnUKESxces60Mpoj+2okopSAcSUIUOseddDm0cxnGQzxIR7vJgsLZbdLE3w==';
      css.crossOrigin = 'anonymous';
      css.referrerPolicy = 'no-referrer';
      document.head.appendChild(css);
      const js = document.createElement('script');
      js.src = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js';
      js.integrity = 'sha512-BwHfrr4c9kmRkLw6iXFdzcdWV/PGkVgiIyIWLLlTSXzWQzxuSg4DiQUCpauz/EWjgk5TYQqX/kvn9pG1NpYfqg==';
      js.crossOrigin = 'anonymous';
      js.referrerPolicy = 'no-referrer';
      const timer = setTimeout(() => { leafletPromise = null; reject(new Error('timeout')); }, 9000);
      js.onload = () => { clearTimeout(timer); resolve(); };
      js.onerror = () => { clearTimeout(timer); leafletPromise = null; reject(new Error('load')); };
      document.head.appendChild(js);
    });
    return leafletPromise;
  }

  function initWorldMap(frame, cfg) {
    const hasCenter = typeof cfg.wlat === 'number' && typeof cfg.wlng === 'number';
    const state = { map: null, gps: null, pending: null };
    const mkIcon = (gps) => window.L.divIcon({
      className: 'map-pin' + (gps ? ' gps' : ''), html: gps ? GPS_SVG : PIN_SVG,
      iconSize: [28, 28], iconAnchor: gps ? [14, 14] : [14, 28],
    });
    const showFallback = () => {
      frame.querySelector('.map-world-fallback')?.remove();
      const box = document.createElement('div');
      box.className = 'map-world-fallback';
      const msg = document.createElement('span');
      msg.textContent = (cfg.label ? cfg.label + ' — ' : '') + T('Map Unavailable');
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'btn btn-primary';
      btn.textContent = T('Load Detailed Map');
      btn.addEventListener('click', () => { box.remove(); build(); });
      box.append(msg, btn);
      frame.appendChild(box);
      frame.classList.add('is-ready');
    };
    let building = false;
    const build = () => {
      if (building) return;
      building = true;
      loadLeaflet().then(() => {
        const zoom = cfg.precision === 'city' ? 11 : cfg.precision === 'region' ? 8 : 4;
        const center = hasCenter ? [cfg.wlat, cfg.wlng] : [30, 20];
        frame.querySelector('.map-skeleton')?.remove();
        const map = window.L.map(frame, { attributionControl: true, scrollWheelZoom: false }).setView(center, hasCenter ? zoom : 2);
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
        }).addTo(map);
        if (cfg.lat !== null && cfg.lng !== null) {
          const m = window.L.marker([cfg.lat, cfg.lng], { icon: mkIcon(false) }).addTo(map);
          if (cfg.label) m.bindTooltip(cfg.label);
        } else if (cfg.precision === 'country') {
          const chip = document.createElement('div');
          chip.className = 'map-chip'; chip.textContent = T('Map Country Only');
          frame.appendChild(chip);
        }
        frame.classList.add('is-ready');
        state.map = map;
        setTimeout(() => map.invalidateSize(), 50);
        if (state.pending) { const run = state.pending; state.pending = null; run(); }
      }).catch(() => { building = false; showFallback(); });
    };
    if (cfg.world === false) {
      showFallback(); // online map switched off server-side: offer it on demand only
    } else if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        if (entries.some((e) => e.isIntersecting)) { io.disconnect(); build(); }
      }, { rootMargin: '300px' });
      io.observe(frame);
    } else {
      build();
    }
    return {
      showGps(lat, lng, acc) {
        const apply = () => {
          if (!state.map) return;
          if (state.gps) state.gps.setLatLng([lat, lng]);
          else state.gps = window.L.marker([lat, lng], { icon: mkIcon(true) }).addTo(state.map);
          state.gps.bindTooltip(fmt(T('Precise Location Title'), String(Math.round(acc))));
          state.map.setView([lat, lng], 14);
        };
        if (state.map) apply(); else { state.pending = apply; build(); }
        return { inIran: false, external: true };
      },
    };
  }

  function initMap() {
    const frame = $('mapWidget');
    const geoBtn = $('geoBtn');
    if (!frame) return;
    const cfg = window.APP_MAP || {};
    const status = $('geoStatus');
    const gpsLegend = $('gpsLegend');
    let api = null;

    const setStatus = (msg, isError, link) => {
      if (!status) return;
      if (!msg) { status.hidden = true; status.textContent = ''; return; }
      status.hidden = false;
      status.textContent = msg;
      status.classList.toggle('error', !!isError);
      if (link) {
        status.append(' ');
        const a = document.createElement('a');
        a.href = link; a.target = '_blank'; a.rel = 'noopener'; a.textContent = 'OpenStreetMap';
        status.append(a);
      }
    };

    const ready = cfg.mode === 'iran'
      ? initIranMap(frame, cfg).then((a) => { api = a; }).catch((err) => {
          if (window.console) console.error('[map]', err);
          frame.querySelector('.map-skeleton')?.remove();
          const p = document.createElement('p');
          p.className = 'map-unavailable';
          p.textContent = (cfg.label ? cfg.label + ' — ' : '') + T('Map Unavailable');
          frame.appendChild(p);
        })
      : Promise.resolve().then(() => { api = initWorldMap(frame, cfg); });

    if (!geoBtn) return;
    if (!('geolocation' in navigator)) { geoBtn.disabled = true; geoBtn.title = T('Geolocation Not Supported'); return; }
    geoBtn.addEventListener('click', () => {
      geoBtn.disabled = true;
      setStatus(T('Locating'), false);
      navigator.geolocation.getCurrentPosition(
        async (pos) => {
          await ready;
          const { latitude, longitude, accuracy } = pos.coords;
          const acc = Math.round(accuracy || 0);
          const res = api?.showGps(latitude, longitude, acc) || {};
          if (gpsLegend) gpsLegend.hidden = false;
          const lines = [fmt(T('Accuracy Message'), acc.toLocaleString(NUM_LOCALE))];
          if (res.city) lines.unshift(fmt(T('Nearest City'), api.cityName(res.city), Math.max(1, Math.round(res.km)).toLocaleString(NUM_LOCALE)));
          if (res.province) lines.splice(res.city ? 1 : 0, 0, fmt(T('Your Province'), api.provName(res.province)));
          const osm = `https://www.openstreetmap.org/?mlat=${latitude}&mlon=${longitude}#map=15/${latitude}/${longitude}`;
          if (res.inIran === false && !res.external) { lines.unshift(T('Outside Iran')); setStatus(lines.join(' · '), false, osm); }
          else setStatus(lines.join(' · '), false);
          geoBtn.disabled = false;
        },
        (err) => {
          setStatus({ 1: T('Permission Denied'), 2: T('Position Unavailable'), 3: T('Position Timeout') }[err.code] || T('Location Error'), true);
          geoBtn.disabled = false;
        },
        { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 }
      );
    });
  }

  /* ---------- Connection path: each node opens its panel ---------- */
  function initPath() {
    const nodes = document.querySelectorAll('.node[data-node]');
    nodes.forEach((node) => node.addEventListener('click', () => {
      nodes.forEach((n) => {
        const on = n === node;
        n.classList.toggle('is-active', on);
        n.setAttribute('aria-pressed', String(on));
        $('panel-' + n.dataset.node)?.classList.toggle('is-active', on);
      });
    }));
  }

  /* ---------- CGNAT test: router WAN address vs. the address the site sees ---------- */
  function ipv4ToInt(text) {
    const parts = text.split('.');
    if (parts.length !== 4 || !parts.every((p) => /^\d{1,3}$/.test(p) && Number(p) <= 255)) return null;
    return parts.reduce((n, p) => n * 256 + Number(p), 0);
  }

  function cgnatVerdict(wanText, publicText) {
    const L = (fa, en) => (LANG === 'en' ? en : fa);
    const wan = ipv4ToInt(wanText);
    if (wan === null) return ['warning', L('یک آدرس IPv4 معتبر وارد کنید.', 'Enter a valid IPv4 address.')];
    const inRange = (base, bits) => Math.floor(wan / 2 ** (32 - bits)) === Math.floor(ipv4ToInt(base) / 2 ** (32 - bits));
    if (inRange('100.64.0.0', 10)) return ['danger', L('بله، پشت CGNAT هستید: آدرس WAN در بازه مخصوص اپراتور است. پورت فورواردینگ از اینترنت کار نمی‌کند.', 'Yes, you are behind CGNAT: the WAN address is in the range reserved for operators. Port forwarding will not work from the internet.')];
    if (inRange('10.0.0.0', 8) || inRange('172.16.0.0', 12) || inRange('192.168.0.0', 16)) return ['danger', L('آدرس WAN خصوصی است: پشت یک NAT دیگر هستید (CGNAT اپراتور، یا یک مودم دیگر قبل از این مودم).', 'The WAN address is private: you are behind another NAT (operator CGNAT, or a second modem in front of this one).')];
    const seen = ipv4ToInt(publicText);
    if (seen === null) return ['warning', L('سایت شما را با IPv6 می‌بیند، پس مقایسه با آدرس IPv4 ممکن نیست.', 'The site sees you over IPv6, so it cannot be compared with an IPv4 address.')];
    if (wan === seen) return ['success', L('نه، پشت CGNAT نیستید: آدرس WAN همان آی‌پی عمومی شماست.', 'No CGNAT: the WAN address is your public IP.')];
    return ['warning', L('آدرس WAN با آی‌پی عمومی فرق دارد. احتمالاً پشت NAT اپراتور هستید، مگر اینکه VPN روشن باشد.', 'The WAN address differs from your public IP. You are probably behind operator NAT, unless a VPN is on.')];
  }

  function initCgnat() {
    document.querySelectorAll('.cgnat-check').forEach((form) => form.addEventListener('submit', (e) => {
      e.preventDefault();
      const [type, message] = cgnatVerdict(form.querySelector('input').value.trim(), form.dataset.public);
      form.querySelector('.cgnat-result').innerHTML = renderAlert(type, message);
    }));
  }

  document.addEventListener('DOMContentLoaded', () => {
    initPath();
    initCgnat();
    initTheme();
    initCopy();
    initCalculator();
    initClock();
    initDevice();
    initMap();
  });
})();
