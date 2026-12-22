<?php
declare(strict_types=1);

/**
 * Minimal .env loader (KEY=VALUE per line, '#' comments, optional quotes).
 * Avoids pulling in a Composer dependency for something this small.
 */
function loadEnvFile(string $path): void {
    if (!@is_readable($path)) { // @: open_basedir may forbid probing parent folders
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if ($key === '') {
            continue;
        }
        if (strlen($value) >= 2 && $value[0] === $value[-1] && ($value[0] === '"' || $value[0] === "'")) {
            $value = substr($value, 1, -1);
        }
        if (getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

/*
 * Secrets live OUTSIDE the web root on the server, so no web server setting can
 * ever expose them. First file to define a value wins.
 *   DirectAdmin: /home/USER/domains/DOMAIN/.env  (next to public_html)
 *            or: /home/USER/.env
 * The last line is for local development only.
 */
loadEnvFile(dirname(__DIR__, 2) . '/.env');
loadEnvFile(dirname(__DIR__, 4) . '/.env');
loadEnvFile(dirname(__DIR__) . '/.env');

/*
 * Security headers are sent from PHP because the production server ignores the
 * mod_headers block in .htaccess.
 */
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(self), microphone=(), camera=()');
    if ((($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

define('APP_VERSION', '1.0.0');
define('APP_NAME', getenv('APP_NAME') ?: 'Show-IP.ir');
define('APP_URL', rtrim(getenv('APP_URL') ?: 'https://show-ip.ir', '/'));
define('APP_AUTHOR', getenv('APP_AUTHOR') ?: 'Mostafa Mousavi');
define('APP_AUTHOR_URL', getenv('APP_AUTHOR_URL') ?: 'https://mousavi.dev');

/*
 * API keys. ipdata.co free keys burn through their daily quota quickly, so the
 * site accepts a pool of them and rotates to the next one the moment a key is
 * rejected (quota exceeded / disabled / rate-limited). Provide them either as a
 * comma- or whitespace-separated list in IPDATA_API_KEYS, or the single legacy
 * API_KEY / IPDATA_API_KEY — all sources are merged and de-duplicated.
 */
$keyPool = [];
foreach ([getenv('IPDATA_API_KEYS'), getenv('API_KEY'), getenv('IPDATA_API_KEY')] as $raw) {
    if (!$raw) {
        continue;
    }
    foreach (preg_split('/[\s,]+/', (string)$raw) ?: [] as $k) {
        $k = trim($k);
        if ($k !== '') {
            $keyPool[] = $k;
        }
    }
}
$keyPool = array_values(array_unique($keyPool));

define('IPDATA_API_KEYS', $keyPool);
define('IPDATA_API_KEY', $keyPool[0] ?? ''); // kept for backward compatibility
define('IPDATA_VERIFY_SSL', (getenv('IPDATA_VERIFY_SSL') ?: 'true') === 'true');
define('IPDATA_TIMEOUT', (int)(getenv('IPDATA_TIMEOUT') ?: '15'));
define('IPDATA_CACHE_TTL', (int)(getenv('IPDATA_CACHE_TTL') ?: '1800'));

/*
 * Max fresh (cache-miss) ipdata.co calls allowed per rolling minute, site-wide.
 * A last-resort circuit breaker: even if something slips past the bot filter
 * and the trusted-proxy check below, a traffic spike or a distributed
 * scraper (many genuinely-different source IPs, so the per-IP cache alone
 * can't stop it) can't drain the whole key pool in one go — extra requests
 * get a graceful "try again shortly" response instead of hitting the API.
 * Default is deliberately low; raise it in .env if real traffic needs more.
 */
define('IPDATA_CALL_BUDGET_PER_MIN', (int)(getenv('IPDATA_CALL_BUDGET_PER_MIN') ?: '15'));

/*
 * Emergency kill switch: set IPDATA_LOOKUP_ENABLED=false in .env to stop
 * ALL fresh ipdata.co calls instantly, site-wide (already-cached results
 * still serve normally) — no code change or redeploy needed, just edit
 * .env on the server. Use this to immediately stop quota bleeding from an
 * ongoing attack while investigating, then flip back to true once mitigated.
 */
define('IPDATA_LOOKUP_ENABLED', (getenv('IPDATA_LOOKUP_ENABLED') ?: 'true') === 'true');

/*
 * Reverse proxies / CDNs allowed to hand us the real visitor IP via
 * X-Forwarded-For, X-Real-IP, Ar-Real-Ip (ArvanCloud) or CF-Connecting-IP
 * (Cloudflare). These headers are attacker-controlled on any request that
 * reaches PHP directly, so they are ONLY trusted when the immediate TCP
 * peer (REMOTE_ADDR) is one of these known proxies — otherwise anyone could
 * send a different fake IP on every request, defeat the per-IP disk cache,
 * and burn through the whole ipdata.co key pool for free. See getClientIp()
 * in helpers.php. Extend via TRUSTED_PROXIES in .env (comma/space-separated
 * CIDRs) if you sit behind another proxy too.
 */
$defaultTrustedProxies = [
    // Loopback — local dev / a reverse proxy on the same host.
    '127.0.0.1/32', '::1/128',
    // ArvanCloud edge network (show-ip.ir currently runs behind it).
    // Sources: https://github.com/arvancloud/ar-ngxrealip and the official
    // https://www.arvancloud.ir/en/ips.txt — re-check periodically, ArvanCloud
    // adds edge ranges over time. A range missing here makes that edge node's
    // visitors show up with ArvanCloud's IP instead of their own (the proxy
    // headers are ignored when the peer isn't listed).
    '185.143.232.0/22', '92.114.16.80/28', '2.146.0.0/28', '46.224.2.32/29',
    '83.123.255.56/31', '188.229.116.16/29', '164.138.128.28/31', '94.182.182.28/30',
    '185.17.115.176/30', '5.213.255.36/31', '185.228.238.0/28', '94.182.153.24/29',
    '94.101.182.0/27', '158.255.77.238/31', '81.12.28.16/29', '176.65.192.202/31',
    '2.144.3.128/28', '89.45.48.64/28', '37.32.16.0/27', '37.32.17.0/27',
    '37.32.18.0/27', '37.32.19.0/27', '185.215.232.0/22',
    // Added from ips.txt (were missing -> visitors behind these edges got Arvan's IP).
    '178.131.120.48/28', '94.101.183.0/28', '78.157.36.112/28', '95.38.61.80/28',
    '193.24.119.0/29',
];
$envTrustedProxies = [];
foreach (preg_split('/[\s,]+/', (string)(getenv('TRUSTED_PROXIES') ?: '')) ?: [] as $cidr) {
    $cidr = trim($cidr);
    if ($cidr !== '') {
        $envTrustedProxies[] = $cidr;
    }
}
define('APP_TRUSTED_PROXIES', array_values(array_unique(array_merge($defaultTrustedProxies, $envTrustedProxies))));

/*
 * World map (Leaflet + OpenStreetMap tiles, no API key). It is only used for
 * visitors OUTSIDE Iran — Iranian IPs get the self-hosted province/city SVG
 * map (assets/data/iran-*.json), which never touches a third party. Leaflet is
 * loaded lazily when the map scrolls into view, never as a render-blocking
 * asset. Set ONLINE_MAP_ENABLED=false to stop auto-loading it (visitors then
 * get a "load detailed map" button instead).
 */
define('ONLINE_MAP_ENABLED', (getenv('ONLINE_MAP_ENABLED') ?: 'true') === 'true');
