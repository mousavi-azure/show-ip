(() => {
  'use strict';

  const panel = document.querySelector('.tool-panel');
  if (!panel) return;

  const tool = panel.dataset.tool;
  const lang = window.APP_LANG === 'en' ? 'en' : 'fa';
  const L = (fa, en) => (lang === 'en' ? en : fa);

  /* Results are built with DOM nodes and textContent only: nothing from a
     server or a WHOIS record is ever parsed as HTML. */
  const el = (tag, props = {}, ...children) => {
    const node = Object.assign(document.createElement(tag), props);
    node.append(...children.filter((c) => c !== null && c !== undefined && c !== ''));
    return node;
  };
  const alertBox = (type, text) => el('div', { className: `alert alert-${type}`, role: 'alert' }, text);
  const copyChip = (value) => {
    const chip = el('button', { type: 'button', className: 'code-chip', title: L('کپی', 'Copy') }, value);
    chip.dataset.copy = value;
    return chip;
  };
  const rows = (pairs) => el('dl', { className: 'kv result-box' }, ...pairs
    .filter(([, v]) => v)
    .map(([k, v]) => el('div', {}, el('dt', {}, k), el('dd', {}, v))));

  async function api(action, q) {
    const resp = await fetch('/api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'fetch' },
      body: new URLSearchParams({ action, q, lang }),
    });
    let data = null;
    try { data = await resp.json(); } catch { /* handled below */ }
    if (!data || !data.ok) throw new Error(data?.error || L('پاسخ سرور معتبر نیست.', 'The server sent an invalid response.'));
    return data.result;
  }

  /* ---------- renderers ---------- */
  const render = {
    'ip-lookup': (r) => [
      r.partial ? alertBox('warning', L('اطلاعات کامل در دسترس نبود؛ نتیجه در حد کشور است.', 'Full data was unavailable; this is a country-level result.')) : null,
      el('div', { className: 'result-ip', dir: 'ltr' }, r.ip),
      rows([
        ['IP', copyChip(r.ip)],
        [L('دامنه', 'Domain'), r.host],
        [L('کشور', 'Country'), r.country && `${r.flag} ${r.country} (${r.countryCode})`.trim()],
        [L('استان', 'Region'), r.region],
        [L('شهر', 'City'), r.city],
        [L('اپراتور', 'ISP'), r.operator],
        ['ASN', r.asn && copyChip(r.asn)],
        [L('بازه آدرس', 'Route'), r.route && copyChip(r.route)],
        [L('منطقه زمانی', 'Time zone'), r.timezone],
        [L('امنیت', 'Security'), r.securityChecked ? (r.flags.join(', ') || L('موردی یافت نشد', 'Nothing flagged')) : ''],
      ]),
    ],

    'dns-lookup': (r) => {
      const types = Object.entries(r.records);
      if (!types.length) return [alertBox('warning', L('رکوردی پیدا نشد.', 'No records found.'))];
      return [rows(types.map(([type, values]) => [type, el('div', { className: 'record-list' }, ...values.map(copyChip))]))];
    },

    whois: (r) => [
      el('p', { className: 'muted' }, `${r.query} — ${r.server}`),
      el('pre', { className: 'raw-json tall' }, r.text || L('پاسخی ثبت نشده است.', 'Empty response.')),
    ],

    'blacklist-check': (r) => {
      const listed = r.lists.filter((x) => x.status === 'listed').length;
      const checked = r.lists.filter((x) => x.status !== 'unknown').length;
      const summary = !checked
        ? alertBox('warning', L('هیچ لیستی پاسخ نداد؛ نتیجه‌ای در دست نیست.', 'No list answered, so there is no result.'))
        : listed
          ? alertBox('danger', L(`${r.ip} در ${listed} لیست از ${checked} لیست دیده شد.`, `${r.ip} is listed on ${listed} of ${checked} lists.`))
          : alertBox('success', L(`${r.ip} در هیچ‌کدام از ${checked} لیست پاسخ‌دهنده نبود.`, `${r.ip} is not listed on the ${checked} lists that answered.`));
      const names = { listed: L('در لیست', 'Listed'), clean: L('پاک', 'Clean'), unknown: L('بدون پاسخ', 'No answer') };
      return [summary, rows(r.lists.map((x) => [x.name, el('span', { className: `status status-${x.status}` }, names[x.status])]))];
    },

    'port-checker': (r) => [r.open
      ? alertBox('success', L(`پورت ${r.port} روی ${r.ip} باز است.`, `Port ${r.port} on ${r.ip} is open.`))
      : alertBox('danger', L(`پورت ${r.port} روی ${r.ip} بسته یا فیلتر شده است.`, `Port ${r.port} on ${r.ip} is closed or filtered.`))],
  };

  const actions = { 'ip-lookup': 'lookup', 'dns-lookup': 'dns', whois: 'whois', 'blacklist-check': 'blacklist', 'port-checker': 'port' };

  /* ---------- ping: HTTPS round trips measured in the browser ---------- */
  const PING_TARGETS = [
    [L('همین سایت', 'This site'), '/api.php?action=ping'],
    ['Cloudflare', 'https://1.1.1.1/cdn-cgi/trace'],
    ['Google', 'https://www.google.com/generate_204'],
    ['Aparat', 'https://www.aparat.com/favicon.ico'],
    ['Digikala', 'https://www.digikala.com/favicon.ico'],
  ];

  async function timeOnce(url) {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 5000);
    const start = performance.now();
    try {
      await fetch(`${url}${url.includes('?') ? '&' : '?'}t=${Math.random()}`, { mode: 'no-cors', cache: 'no-store', signal: ctrl.signal, referrerPolicy: 'no-referrer' });
      return performance.now() - start;
    } catch {
      return null;
    } finally {
      clearTimeout(timer);
    }
  }

  async function runPing(out) {
    const cells = PING_TARGETS.map(() => el('span', { className: 'mono' }, '…'));
    out.replaceChildren(rows(PING_TARGETS.map(([name], i) => [name, cells[i]])));
    for (const [i, [, url]] of PING_TARGETS.entries()) {
      await timeOnce(url); // warm up DNS and TLS so they are not counted
      const times = [];
      for (let n = 0; n < 5; n++) {
        const t = await timeOnce(url);
        if (t !== null) times.push(t);
      }
      times.sort((a, b) => a - b);
      cells[i].textContent = times.length
        ? `${Math.round(times[Math.floor(times.length / 2)])} ms (${Math.round(times[0])}–${Math.round(times[times.length - 1])})`
        : L('در دسترس نیست', 'unreachable');
    }
  }

  /* ---------- WebRTC ---------- */
  function webrtcAddresses() {
    return new Promise((resolve) => {
      const found = new Set();
      const pc = new RTCPeerConnection({ iceServers: [{ urls: ['stun:stun.l.google.com:19302', 'stun:stun.cloudflare.com:3478'] }] });
      const done = () => { pc.close(); resolve([...found]); };
      const timer = setTimeout(done, 6000);
      pc.onicecandidate = (e) => {
        if (!e.candidate) { clearTimeout(timer); done(); return; }
        const parts = e.candidate.candidate.split(' ');
        if (parts[7] === 'srflx') found.add(parts[4]); // public address as seen by the STUN server
      };
      pc.createDataChannel('probe');
      pc.createOffer().then((o) => pc.setLocalDescription(o)).catch(done);
    });
  }

  async function runWebrtc(out) {
    if (!window.RTCPeerConnection) {
      out.replaceChildren(alertBox('success', L('WebRTC در این مرورگر غیرفعال است؛ نشتی ممکن نیست.', 'WebRTC is disabled in this browser, so it cannot leak.')));
      return;
    }
    const seen = await webrtcAddresses();
    const siteIp = panel.dataset.ip || '';
    if (!seen.length) {
      out.replaceChildren(alertBox('warning', L('WebRTC هیچ آدرس عمومی‌ای نشان نداد (مسدود است یا STUN در دسترس نیست).', 'WebRTC showed no public address (it is blocked, or STUN is unreachable).')));
      return;
    }
    const sameFamily = seen.filter((ip) => ip.includes(':') === siteIp.includes(':'));
    const leak = siteIp && sameFamily.some((ip) => ip !== siteIp);
    out.replaceChildren(
      !siteIp ? alertBox('warning', L('آی‌پی دیده‌شده توسط سایت مشخص نشد؛ نمی‌توان مقایسه کرد.', 'The address the site sees is unknown, so nothing can be compared.'))
        : leak ? alertBox('danger', L('آدرس WebRTC با آدرس دیده‌شده توسط سایت فرق دارد؛ احتمال نشت.', 'WebRTC shows a different address from the one the site sees: possible leak.'))
          : sameFamily.length ? alertBox('success', L('نشتی دیده نشد: آدرس‌ها یکسان هستند.', 'No leak found: the addresses match.'))
            : alertBox('warning', L('WebRTC فقط آدرسی از نوع دیگر (IPv4/IPv6) نشان داد؛ خودتان بررسی کنید.', 'WebRTC only showed an address of the other family (IPv4/IPv6); check it yourself.')),
      rows([[L('آی‌پی از دید سایت', 'IP the site sees'), siteIp], ['WebRTC', el('div', { className: 'record-list' }, ...seen.map(copyChip))]]),
    );
  }

  /* ---------- router table filter ---------- */
  const filter = document.getElementById('brandFilter');
  filter?.addEventListener('input', () => {
    const q = filter.value.trim().toLowerCase();
    document.querySelectorAll('#brandTable tbody tr').forEach((tr) => { tr.hidden = !tr.dataset.search.includes(q); });
  });

  /* ---------- form ---------- */
  const form = document.getElementById('toolForm');
  if (!form) return;
  const input = document.getElementById('toolInput');
  const out = document.getElementById('toolResult');
  const button = form.querySelector('button[type="submit"]');

  async function run() {
    const q = input ? input.value.trim() : '';
    if (input && !q && tool !== 'ip-lookup' && tool !== 'blacklist-check') { input.focus(); return; }
    button.disabled = true;
    out.replaceChildren(el('div', { className: 'spinner', role: 'status' }));
    try {
      if (tool === 'ping-test') await runPing(out);
      else if (tool === 'webrtc-leak') await runWebrtc(out);
      else out.replaceChildren(...render[tool](await api(actions[tool], q)).filter(Boolean));
    } catch (err) {
      out.replaceChildren(alertBox('danger', err.message));
    } finally {
      button.disabled = false;
    }
  }

  form.addEventListener('submit', (e) => { e.preventDefault(); run(); });
  form.querySelectorAll('.preset').forEach((b) => b.addEventListener('click', () => { input.value = b.dataset.value; run(); }));

  // Shareable links: /tools/dns-lookup?q=example.com
  const preset = new URLSearchParams(location.search).get('q');
  if (preset && input) { input.value = preset; run(); }
})();
