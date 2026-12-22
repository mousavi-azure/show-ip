<?php
declare(strict_types=1);

/**
 * JSON endpoint behind the tool pages: POST action=lookup|dns|whois|blacklist|port|ping
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/ipdata.php';
require_once __DIR__ . '/includes/iran.php';
require_once __DIR__ . '/includes/tools-lib.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function reply(array $payload, int $status = 200): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

// Latency probe for the ping tool: no work, no limit beyond the web server's.
if (($_GET['action'] ?? '') === 'ping') {
    http_response_code(204);
    exit;
}

$lang = ($_POST['lang'] ?? '') === 'en' ? 'en' : 'fa';
$errors = [
    'method' => ['روش درخواست مجاز نیست.', 'Method not allowed.'],
    'rate_day' => ['به سقف روزانه تست پورت رسیده‌اید؛ فردا دوباره امتحان کنید.', 'You have reached today\'s port test limit. Please try again tomorrow.'],
    'rate' => ['تعداد درخواست‌ها زیاد شد؛ کمی بعد دوباره امتحان کنید.', 'Too many requests. Please try again shortly.'],
    'bad_host' => ['یک دامنه یا آدرس IP معتبر وارد کنید.', 'Enter a valid domain or IP address.'],
    'not_resolved' => ['این دامنه به آدرس عمومی معتبری ترجمه نشد.', 'That name does not resolve to a public address.'],
    'private_ip' => ['این آدرس خصوصی یا رزرو شده است و از اینترنت قابل بررسی نیست.', 'That is a private or reserved address; it cannot be checked from the internet.'],
    'ipv4_only' => ['این ابزار فعلاً فقط IPv4 را بررسی می‌کند.', 'This tool currently supports IPv4 only.'],
    'bad_port' => ['شماره پورت باید بین ۱ تا ۶۵۵۳۵ باشد.', 'The port must be between 1 and 65535.'],
    'whois_unreachable' => ['سرور WHOIS پاسخ نداد؛ کمی بعد دوباره امتحان کنید.', 'The WHOIS server did not respond. Please try again.'],
    'unknown' => ['خطایی رخ داد.', 'Something went wrong.'],
];
$fail = static function (string $key, int $status) use ($errors, $lang): never {
    reply(['ok' => false, 'error' => ($errors[$key] ?? $errors['unknown'])[$lang === 'en' ? 1 : 0]], $status);
};

// The custom header forces a CORS preflight, so other sites cannot call this from their visitors' browsers.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') {
    $fail('method', 405);
}

$visitor = getClientIp();
$action = (string)($_POST['action'] ?? '');
$q = mb_substr(trim((string)($_POST['q'] ?? '')), 0, 300);

$limits = ['lookup' => [10, 60], 'dns' => [20, 60], 'whois' => [8, 60], 'blacklist' => [6, 60], 'port' => [10, 60]];
if (!isset($limits[$action])) {
    $fail('unknown', 400);
}
if (!visitorWithinLimit($action, $visitor, ...$limits[$action])) {
    $fail('rate', 429);
}

try {
    switch ($action) {
        case 'lookup':
            $host = null;
            if ($q === '') {
                $ip = $visitor;
            } elseif (filter_var($q, FILTER_VALIDATE_IP)) {
                $ip = $q;
            } else {
                $host = normalizeHost($q);
                $ip = resolvePublicIp($host);
            }
            if (!isPublicIp($ip)) {
                throw new ToolError('private_ip');
            }
            // Protect the paid API quota: after 40 lookups a day a visitor gets the offline (country) database.
            $data = visitorWithinLimit('lookup-day', $visitor, 40, 86400)
                ? fetchIpDataCached($ip, IPDATA_API_KEYS, IPDATA_VERIFY_SSL, IPDATA_TIMEOUT, IPDATA_CACHE_TTL)
                : withOfflineFallback($ip, []);

            $geo = require __DIR__ . '/includes/geo-fa.php';
            $cc = strtoupper((string)($data['country_code'] ?? ''));
            $asn = is_array($data['asn'] ?? null) ? $data['asn'] : [];
            $asnName = (string)($asn['name'] ?? ($data['isp'] ?? ''));
            $isp = $cc === 'IR' ? iranIspInfo($asnName, (string)($asn['domain'] ?? '')) : null;
            $th = is_array($data['threat'] ?? null) ? $data['threat'] : [];
            $flags = array_keys(array_filter([
                'Tor' => ($th['is_tor'] ?? false) === true,
                'Proxy' => ($th['is_proxy'] ?? false) === true,
                'VPN / Datacenter' => ($th['is_datacenter'] ?? false) === true,
                'Attacker / Abuser' => ($th['is_known_attacker'] ?? false) === true || ($th['is_known_abuser'] ?? false) === true,
            ]));
            reply(['ok' => true, 'result' => [
                'ip' => $ip,
                'host' => $host,
                'country' => geoLocalize((string)($data['country_name'] ?? ''), $lang, $geo['countries'], $cc),
                'countryCode' => $cc,
                'flag' => (string)($data['emoji_flag'] ?? ''),
                'region' => geoLocalize((string)($data['region'] ?? ''), $lang, $geo['places']),
                'city' => geoLocalize((string)($data['city'] ?? ''), $lang, $geo['places']),
                'operator' => $isp !== null ? $isp[$lang] : $asnName,
                'asn' => (string)($asn['asn'] ?? ''),
                'route' => (string)($asn['route'] ?? ''),
                'timezone' => (string)($data['time_zone']['name'] ?? ''),
                'flags' => $flags,
                'securityChecked' => isset($data['threat']),
                'partial' => isset($data['offline']) || isset($data['error']),
            ]]);

        case 'dns':
            $host = normalizeHost($q);
            reply(['ok' => true, 'result' => ['host' => $host, 'records' => (object)dnsRecords($host)]]);

        case 'whois':
            reply(['ok' => true, 'result' => whoisLookup($q)]);

        case 'blacklist':
            $ip = $q === '' ? $visitor : $q;
            if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                $ip = resolvePublicIp(normalizeHost($ip));
            }
            reply(['ok' => true, 'result' => ['ip' => $ip, 'lists' => blacklistCheck($ip)]]);

        case 'port':
            $port = filter_var($q, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
            if ($port === false) {
                throw new ToolError('bad_port');
            }
            // Only ever the visitor's own address. The loopback exception exists for `php -S` testing.
            $local = PHP_SAPI === 'cli-server' && $visitor === '127.0.0.1';
            if (!$local && !isPublicIp($visitor)) {
                throw new ToolError('private_ip');
            }
            // IPs are often shared (VPN, CGNAT), so also cap how much of one address can be probed per day.
            if (!visitorWithinLimit('port-day', $visitor, 30, 86400)) {
                $fail('rate_day', 429);
            }
            reply(['ok' => true, 'result' => ['ip' => $visitor, 'port' => $port, 'open' => tcpPortOpen($visitor, $port)]]);
    }
} catch (ToolError $e) {
    $fail($e->key, $e->status);
} catch (Throwable $e) {
    error_log('[show-ip api] ' . $e->getMessage());
    $fail('unknown', 500);
}
