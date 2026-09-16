(() => {
  'use strict';

  const $ = (id) => document.getElementById(id);
  const LANG = window.APP_LANG === 'en' ? 'en' : 'fa';
  const I18N = window.APP_I18N || {};
  const T = (key, fallback) => I18N[key] || fallback || key;
  const NUM_LOCALE = LANG === 'en' ? 'en-US' : 'fa-IR';
  const fmt = (n, ...args) => {
    let i = 0;
    return n.replace(/%s/g, () => args[i++]);
  };

  function escapeHtml(str) {
    return String(str)
      .replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;').replaceAll("'", '&#039;');
  }

  function renderAlert(type, message) {
    return `<div class="alert alert-${type}" role="alert"><span>${escapeHtml(message)}</span></div>`;
  }

  /* ---------- Subnet calculator ---------- */
  async function calculateIP(ip, subnet) {
    const resp = await fetch('ip_calculator.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'ip=' + encodeURIComponent(ip) + '&subnet=' + encodeURIComponent(subnet) + '&lang=' + encodeURIComponent(LANG)
    });
    const text = await resp.text();
    let data;
    try { data = JSON.parse(text); } catch { throw new Error(T('Calc Invalid Response')); }
    if (!resp.ok || !data.ok) throw new Error(data.error || T('Calc Generic Error'));
    return data.result;
  }

  function renderCalcTable(r) {
    const rows = [
      [T('Calc Network Address'), r.network_address],
      [T('Calc Broadcast Address'), r.broadcast_address],
      [T('Calc First Usable'), r.first_usable],
      [T('Calc Last Usable'), r.last_usable],
      [T('Calc Subnet Mask'), r.subnet_mask],
      [T('Calc CIDR'), r.cidr],
      [T('Calc Total Addresses'), r.total_addresses],
      [T('Calc Usable Hosts'), r.usable_hosts],
      [T('Calc Host Bits'), r.host_bits],
    ];
    const tbody = rows.map(([k, v]) =>
      `<tr><th scope="row">${escapeHtml(k)}</th><td dir="ltr">${escapeHtml(String(v))}</td></tr>`
    ).join('');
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
      if (!ip || !subnet) {
        out.innerHTML = renderAlert('danger', T('Calc Missing Fields'));
        return;
      }
      out.innerHTML = `<div class="spinner" role="status" aria-label="${escapeHtml(T('Calculating'))}"></div>`;
      try {
        out.innerHTML = renderCalcTable(await calculateIP(ip, subnet));
      } catch (err) {
        out.innerHTML = renderAlert('danger', err?.message || T('Calc Generic Error'));
      }
    });
  }

  /* ---------- Theme toggle (light default, optional dark) ---------- */
  function initTheme() {
    const btn = $('themeToggle');
    if (!btn) return;
    btn.addEventListener('click', () => {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      if (isDark) {
        document.documentElement.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
      } else {
        document.documentElement.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
      }
    });
  }

  /* ---------- Map: online (Leaflet + OpenStreetMap) with a self-hosted static fallback ---------- */
  function placeMarker(el, lat, lon) {
    if (!el) return;
    const left = ((lon + 180) / 360) * 100;
    const top = ((90 - lat) / 180) * 100;
    el.style.left = left + '%';
    el.style.top = top + '%';
  }

  const PIN_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>';
  const GPS_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M22 12h-3M5 12H2"/><circle cx="12" cy="12" r="8"/></svg>';

  function makeDivIcon(kind) {
    const isGps = kind === 'gps';
    return window.L.divIcon({
      className: 'map-pin' + (isGps ? ' gps' : ''),
      html: (isGps ? '<span class="pulse" aria-hidden="true"></span>' : '') + (isGps ? GPS_SVG : PIN_SVG),
      iconSize: [26, 26],
      iconAnchor: isGps ? [13, 13] : [13, 26],
    });
  }

  /* Iran's rough geographic centre — used when no IP location is available. */
  const IRAN_CENTER = [32.4279, 53.688];

  function initLeafletMap(widget, cfg) {
    const hasIp = typeof cfg.lat === 'number' && typeof cfg.lng === 'number';
    const center = hasIp ? [cfg.lat, cfg.lng] : IRAN_CENTER;

    const map = window.L.map(widget, { attributionControl: true }).setView(center, hasIp ? 12 : 5);
    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
    }).addTo(map);

    if (hasIp) {
      const ipMarker = window.L.marker(center, { icon: makeDivIcon('ip') }).addTo(map);
      if (cfg.title) ipMarker.bindTooltip(cfg.title);
    }

    return map;
  }

  function initMap() {
    const widget = $('mapWidget');
    const geoBtn = $('geoBtn');
    const gpsLegend = $('gpsLegend');
    const status = $('geoStatus');
    if (!widget || !geoBtn) return;

    const cfg = window.APP_MAP || {};
    const wantsOnline = widget.dataset.onlineMap === '1' && !!cfg.online;
    const leafletReady = wantsOnline && window.L && typeof window.L.map === 'function';

    let map = null;
    let gpsMarkerEl = null; // fallback (static map) GPS marker element
    let gpsMarkerLL = null; // Leaflet GPS marker instance

    if (wantsOnline && !leafletReady) {
      // Leaflet didn't load (blocked/offline) — degrade to a simple message
      // rather than a blank box; the disabled-online-map path below still
      // fully covers the "map disabled" case server-side.
      widget.innerHTML = '<p class="map-unavailable">' + escapeHtml(T('Map Unavailable')) + '</p>';
    } else if (leafletReady) {
      map = initLeafletMap(widget, cfg);
    } else {
      gpsMarkerEl = $('gpsMarker');
    }

    const setStatus = (msg, isError) => {
      if (!status) return;
      if (!msg) { status.hidden = true; status.textContent = ''; return; }
      status.hidden = false;
      status.textContent = msg;
      status.classList.toggle('error', !!isError);
    };

    if (!('geolocation' in navigator)) {
      geoBtn.disabled = true;
      geoBtn.title = T('Geolocation Not Supported');
      return;
    }

    geoBtn.addEventListener('click', () => {
      geoBtn.disabled = true;
      setStatus(T('Locating'), false);
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          const { latitude, longitude, accuracy } = pos.coords;
          const acc = Math.round(accuracy || 0);

          if (map) {
            if (gpsMarkerLL) {
              gpsMarkerLL.setLatLng([latitude, longitude]);
            } else {
              gpsMarkerLL = window.L.marker([latitude, longitude], { icon: makeDivIcon('gps') }).addTo(map);
            }
            gpsMarkerLL.bindTooltip(fmt(T('Precise Location Title'), String(acc)));
            map.panTo([latitude, longitude]);
          } else if (gpsMarkerEl) {
            placeMarker(gpsMarkerEl, latitude, longitude);
            gpsMarkerEl.hidden = false;
            gpsMarkerEl.title = fmt(T('Precise Location Title'), String(acc));
          }

          if (gpsLegend) gpsLegend.hidden = false;
          setStatus(fmt(T('Accuracy Message'), acc.toLocaleString(NUM_LOCALE)), false);
          geoBtn.disabled = false;
        },
        (err) => {
          const messages = {
            1: T('Permission Denied'),
            2: T('Position Unavailable'),
            3: T('Position Timeout'),
          };
          setStatus(messages[err.code] || T('Location Error'), true);
          geoBtn.disabled = false;
        },
        { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 }
      );
    });
  }

  /* ---------- Live clock at the IP's location ----------
     Uses Intl.DateTimeFormat with the destination's IANA zone name so the
     clock always shows time there, regardless of the visitor's own system
     timezone (plain `new Date(...).getHours()` would report the *viewer's*
     local time, not the destination's — that was the bug). Formatting the
     real current instant fresh each tick also avoids any drift from
     setInterval throttling in backgrounded tabs. */
  function initClock() {
    const el = $('localTime');
    const tz = el?.dataset.tz;
    if (!el || !tz) return;
    let fmt;
    try {
      fmt = new Intl.DateTimeFormat('en-GB', { timeZone: tz, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
    } catch {
      return; // unrecognized zone name — keep the server-rendered value as-is
    }
    const tick = () => { el.textContent = fmt.format(new Date()); };
    tick();
    setInterval(tick, 1000);
  }

  /* ---------- Copy IP ---------- */
  function showToast(msg) {
    let toast = document.querySelector('.copy-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'copy-toast';
      document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2000);
  }

  function initCopy() {
    const btn = $('copyIpBtn');
    if (!btn) return;
    btn.addEventListener('click', () => {
      const ip = btn.dataset.ip || '';
      navigator.clipboard?.writeText(ip)
        .then(() => showToast(T('IP Copied')))
        .catch(() => {});
    });
  }

  function initCopyButtons() {
    document.querySelectorAll('[data-copy]').forEach((el) => {
      if (el.tagName !== 'BUTTON') return;
      el.addEventListener('click', () => {
        navigator.clipboard?.writeText(el.dataset.copy || '')
          .then(() => showToast(T('Copied')))
          .catch(() => {});
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initCalculator();
    initMap();
    initClock();
    initCopy();
    initCopyButtons();
  });
})();
