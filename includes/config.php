<?php
declare(strict_types=1);

/**
 * Minimal .env loader (KEY=VALUE per line, '#' comments, optional quotes).
 * Avoids pulling in a Composer dependency for something this small.
 */
function loadEnvFile(string $path): void {
    if (!is_readable($path)) {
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

loadEnvFile(dirname(__DIR__) . '/.env');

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
 * and the trusted-proxy check below, a traffic spike or scraper burst can't
 * drain the whole key pool in one go — extra requests get a graceful
 * "try again shortly" response instead of hitting the API.
 */
define('IPDATA_CALL_BUDGET_PER_MIN', (int)(getenv('IPDATA_CALL_BUDGET_PER_MIN') ?: '60'));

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
    // Source: https://github.com/arvancloud/ar-ngxrealip — re-check periodically,
    // ArvanCloud can add edge ranges over time.
    '185.143.232.0/22', '92.114.16.80/28', '2.146.0.0/28', '46.224.2.32/29',
    '83.123.255.56/31', '188.229.116.16/29', '164.138.128.28/31', '94.182.182.28/30',
    '185.17.115.176/30', '5.213.255.36/31', '185.228.238.0/28', '94.182.153.24/29',
    '94.101.182.0/27', '158.255.77.238/31', '81.12.28.16/29', '176.65.192.202/31',
    '2.144.3.128/28', '89.45.48.64/28', '37.32.16.0/27', '37.32.17.0/27',
    '37.32.18.0/27', '37.32.19.0/27', '185.215.232.0/22',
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
 * Online map widget (Leaflet + OpenStreetMap tiles, no API key needed).
 * Set to false to always use the old self-hosted static SVG map instead —
 * e.g. if OSM tiles turn out to be slow/unreachable for enough visitors.
 * Either way, the static map remains the automatic client-side fallback if
 * the online map's JS fails to load.
 */
define('ONLINE_MAP_ENABLED', (getenv('ONLINE_MAP_ENABLED') ?: 'true') === 'true');
