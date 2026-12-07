<?php
declare(strict_types=1);

require_once __DIR__ . '/offline-geoip.php';

/**
 * Attaches a best-effort offline country lookup to an error result so the
 * page can still show *something* (country + flag) instead of a bare "not
 * available" banner whenever ipdata.co can't be reached — kill switch on,
 * rate budget hit, all keys exhausted, or a network failure. The original
 * error/status is kept, so callers can still tell this was a degraded
 * response; 'offline' => true marks the extra fields as coming from the
 * local NirSoft-based index rather than a live lookup.
 *
 * @param array<string,mixed> $errorResult
 * @return array<string,mixed>
 */
function withOfflineFallback(string $ip, array $errorResult): array {
    $offline = offlineCountryLookup($ip);
    if ($offline !== null) {
        $errorResult['offline'] = true;
        $errorResult += $offline;
    }
    return $errorResult;
}

/**
 * Fetch IP info from ipdata.co (single API key).
 *
 * @return array<string,mixed>
 */
function fetchIpData(string $ip, string $apiKey, bool $verifySSL = true, int $timeout = 15): array {
    if ($apiKey === '') {
        return ['error' => 'کلید API تنظیم نشده است.'];
    }

    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return ['error' => 'آدرس IP نامعتبر است.'];
    }

    $url = "https://api.ipdata.co/" . rawurlencode($ip) . "?api-key=" . rawurlencode($apiKey);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_CONNECTTIMEOUT => min(5, $timeout),
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        CURLOPT_SSL_VERIFYPEER => $verifySSL,
        CURLOPT_SSL_VERIFYHOST => $verifySSL ? 2 : 0,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'User-Agent: show-ip/1.0 (+'.APP_URL.')'
        ],
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        return ['error' => 'درخواست به سرویس آی‌پی با خطا مواجه شد: ' . $err, 'status' => 0];
    }

    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);
    if (!is_array($data)) {
        return ['error' => 'پاسخ نامعتبر از سرویس آی‌پی دریافت شد.', 'status' => $status];
    }

    // normalize common errors
    if ($status >= 400) {
        $message = $data['message'] ?? $data['error'] ?? ('HTTP ' . $status);
        return ['error' => (string)$message, 'status' => $status];
    }

    return $data;
}

/**
 * Whether an error result from fetchIpData() means "this key is spent" —
 * quota exceeded, key disabled/invalid, or rate-limited. In every one of
 * these cases the very next key in the pool may still work, so we rotate.
 *
 * @param array<string,mixed> $result
 */
function ipKeyExhausted(array $result): bool {
    if (!isset($result['error'])) {
        return false;
    }
    $status = (int)($result['status'] ?? 0);
    if (in_array($status, [401, 403, 429], true)) {
        return true;
    }
    $msg = mb_strtolower((string)$result['error']);
    foreach (['quota', 'exceeded', 'upgrade to a paid plan', 're-activate', 'forbidden', 'unauthorized', 'rate limit'] as $needle) {
        if (str_contains($msg, $needle)) {
            return true;
        }
    }
    return false;
}

/**
 * Fetch IP info trying each API key in turn. As soon as one key is rejected
 * for a quota/auth/rate-limit reason we immediately fall through to the next
 * one — no delay, no extra round-trip. Any other kind of error (invalid IP,
 * network failure, bad JSON) is returned straight away because rotating keys
 * would not help.
 *
 * @param array<int,string> $apiKeys
 * @return array<string,mixed>
 */
function fetchIpDataMulti(string $ip, array $apiKeys, bool $verifySSL = true, int $timeout = 15): array {
    $apiKeys = array_values(array_unique(array_filter(array_map('trim', $apiKeys), static fn($k) => $k !== '')));
    if ($apiKeys === []) {
        return ['error' => 'کلید API تنظیم نشده است.'];
    }

    $last = ['error' => 'کلید API تنظیم نشده است.'];
    foreach ($apiKeys as $i => $key) {
        $result = fetchIpData($ip, $key, $verifySSL, $timeout);
        if (!isset($result['error'])) {
            return $result;
        }
        $last = $result;
        if (!ipKeyExhausted($result)) {
            return $result; // not a key problem — more keys won't help
        }
        // else: try the next key
    }
    return $last;
}

/**
 * Delete on-disk ipdata cache entries older than $maxAgeSeconds, so the
 * cache directory doesn't grow forever (every unique visitor IP gets its own
 * file, and files were never cleaned up before — this self-heals that).
 * Gated by a marker file so the directory scan only runs about once per
 * hour, no matter how many requests come in — the scan itself is cheap
 * relative to that, but there's no reason to pay it on every single miss.
 */
function gcIpDataCache(string $dir, int $maxAgeSeconds, int $minIntervalSeconds = 3600): void {
    if (!is_dir($dir)) {
        return;
    }
    $marker = $dir . '/.gc-marker';
    $now = time();
    if (is_file($marker) && ($now - (int)@filemtime($marker)) < $minIntervalSeconds) {
        return;
    }
    if (!@touch($marker)) {
        return; // another request is (or just was) doing this — skip
    }

    $dh = @opendir($dir);
    if (!$dh) {
        return;
    }
    while (($file = readdir($dh)) !== false) {
        if ($file === '.' || $file === '..' || $file[0] === '.') {
            continue;
        }
        $path = $dir . '/' . $file;
        if (is_file($path) && ($now - (int)@filemtime($path)) > $maxAgeSeconds) {
            @unlink($path);
        }
    }
    closedir($dh);
}

/**
 * Site-wide circuit breaker on fresh (cache-miss) ipdata.co calls: at most
 * $limitPerMinute per rolling minute. This is a last line of defense — the
 * per-IP disk cache and the trusted-proxy check in getClientIp() should
 * already stop most waste, but a traffic spike or a scraper working from
 * many real IPs could still burn through the whole key pool otherwise.
 */
function apiCallBudgetAvailable(string $dir, int $limitPerMinute): bool {
    if ($limitPerMinute <= 0) {
        return true; // 0/negative = no limit configured
    }
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $file = $dir . '/budget.json';
    $fh = @fopen($file, 'c+');
    if (!$fh) {
        return true; // can't track it — fail open rather than blocking real lookups
    }

    $allowed = true;
    if (flock($fh, LOCK_EX)) {
        $raw = stream_get_contents($fh);
        $state = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
        $windowStart = is_array($state) ? (int)($state['windowStart'] ?? 0) : 0;
        $count = is_array($state) ? (int)($state['count'] ?? 0) : 0;

        $now = time();
        if ($now - $windowStart >= 60) {
            $windowStart = $now;
            $count = 0;
        }

        if ($count >= $limitPerMinute) {
            $allowed = false;
        } else {
            $count++;
            ftruncate($fh, 0);
            rewind($fh);
            fwrite($fh, json_encode(['windowStart' => $windowStart, 'count' => $count]));
            fflush($fh);
        }
        flock($fh, LOCK_UN);
    }
    fclose($fh);

    return $allowed;
}

/**
 * Same as fetchIpDataMulti(), but backed by a short-lived on-disk cache keyed
 * by IP. Repeat visitors and page reloads are served from disk in well under a
 * millisecond and never touch the ipdata.co quota at all — this is the single
 * biggest lever on both speed and API-credit consumption.
 *
 * @param array<int,string> $apiKeys
 * @return array<string,mixed>
 */
function fetchIpDataCached(string $ip, array $apiKeys, bool $verifySSL = true, int $timeout = 15, int $ttl = 1800): array {
    $killSwitchOn = defined('IPDATA_LOOKUP_ENABLED') && !IPDATA_LOOKUP_ENABLED;

    if ($ttl <= 0 || !filter_var($ip, FILTER_VALIDATE_IP)) {
        if ($killSwitchOn) {
            return withOfflineFallback($ip, ['error' => 'سرویس موقعیت‌یابی موقتاً غیرفعال است.', 'status' => 503]);
        }
        $result = fetchIpDataMulti($ip, $apiKeys, $verifySSL, $timeout);
        return isset($result['error']) ? withOfflineFallback($ip, $result) : $result;
    }

    $dir = dirname(__DIR__) . '/.cache/ipdata';
    $file = $dir . '/' . sha1($ip) . '.json';

    if (is_readable($file) && (time() - filemtime($file)) < $ttl) {
        $cached = json_decode((string)file_get_contents($file), true);
        if (is_array($cached) && !isset($cached['error'])) {
            $cached['_cache'] = 'hit';
            return $cached;
        }
    }

    gcIpDataCache($dir, max($ttl * 2, 3600));

    // Emergency stop: no fresh call is made at all while the kill switch is
    // on, whatever the rate budget says — already-cached results above are
    // unaffected.
    if ($killSwitchOn) {
        return withOfflineFallback($ip, ['error' => 'سرویس موقعیت‌یابی موقتاً غیرفعال است.', 'status' => 503]);
    }

    $budgetDir = dirname(__DIR__) . '/.cache/ratelimit';
    if (defined('IPDATA_CALL_BUDGET_PER_MIN') && !apiCallBudgetAvailable($budgetDir, IPDATA_CALL_BUDGET_PER_MIN)) {
        return withOfflineFallback($ip, ['error' => 'سرویس موقتاً شلوغ است، لطفاً کمی بعد دوباره تلاش کنید.', 'status' => 429]);
    }

    $result = fetchIpDataMulti($ip, $apiKeys, $verifySSL, $timeout);

    if (!isset($result['error'])) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        if (is_dir($dir) && is_writable($dir)) {
            @file_put_contents(
                $file,
                json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                LOCK_EX
            );
        }
        return $result;
    }

    return withOfflineFallback($ip, $result);
}
