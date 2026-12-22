<?php
declare(strict_types=1);
/**
 * Small cookie-free visit counter. One JSON file per day. No IP address is ever
 * stored: a visitor is a keyed hash of IP + browser, using a random salt that
 * changes every month and is deleted afterwards, so hashes cannot be traced back
 * or linked across months.
 */

const STATS_TIMEZONE = 'Asia/Tehran';

/** On the server this is beside public_html, so uploads never wipe it and the web cannot reach it. */
function statsDir(): ?string {
    $root = dirname(__DIR__);
    $candidates = basename($root) === 'public_html' ? [dirname($root) . '/showip-stats'] : [];
    $candidates[] = $root . '/.cache/stats';
    foreach ($candidates as $dir) {
        if ((@is_dir($dir) || @mkdir($dir, 0700, true)) && @is_writable($dir)) {
            return $dir;
        }
    }
    return null;
}

function statsNow(): DateTimeImmutable {
    return new DateTimeImmutable('now', new DateTimeZone(STATS_TIMEZONE));
}

function statsSalt(string $dir, string $month): ?string {
    $file = "$dir/salt-$month";
    if (!is_file($file)) {
        foreach (glob("$dir/salt-*") ?: [] as $old) {
            @unlink($old);
        }
        $fh = @fopen($file, 'x'); // fails if another request just created it
        if ($fh) {
            fwrite($fh, bin2hex(random_bytes(32)));
            fclose($fh);
        }
    }
    $salt = (string)@file_get_contents($file);
    return strlen($salt) === 64 ? $salt : null;
}

/** Counts one human page view. Never allowed to break the page. */
function recordVisit(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || http_response_code() === 404) {
        return;
    }
    $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '' || isBotClient() || isConsoleClient()) {
        return;
    }
    $dir = statsDir();
    if ($dir === null) {
        return;
    }
    $now = statsNow();
    $salt = statsSalt($dir, $now->format('Y-m'));
    if ($salt === null) {
        return;
    }
    $id = substr(hash_hmac('sha256', getClientIp() . '|' . $ua, $salt), 0, 16);

    $path = (string)parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $path = mb_substr(rtrim($path, '/') ?: '/', 0, 100);
    if ($path === '/index.php') {
        $path = '/';
    }
    $ref = strtolower((string)parse_url((string)($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_HOST));
    $ref = preg_replace('/^www\./', '', $ref) ?? '';
    $own = preg_replace('/^www\.|:\d+$/', '', strtolower((string)($_SERVER['HTTP_HOST'] ?? '')));
    $device = preg_match('/Mobi|Android|iPhone|iPad/i', $ua) ? 'mobile' : 'desktop';

    $fh = @fopen($dir . '/' . $now->format('Y-m-d') . '.json', 'c+');
    if (!$fh) {
        return;
    }
    if (flock($fh, LOCK_EX)) {
        $day = json_decode((string)stream_get_contents($fh), true);
        if (!is_array($day)) {
            $day = ['views' => 0, 'visitors' => [], 'pages' => [], 'refs' => []];
        }
        $day['views']++;
        if (!isset($day['visitors'][$id]) && count($day['visitors']) < 50000) {
            $day['visitors'][$id] = $device;
        }
        // Key caps keep a flood of odd URLs or referrers from growing the file.
        if (isset($day['pages'][$path]) || count($day['pages']) < 300) {
            $day['pages'][$path] = ($day['pages'][$path] ?? 0) + 1;
        }
        if ($ref !== '' && $ref !== $own && (isset($day['refs'][$ref]) || count($day['refs']) < 100)) {
            $day['refs'][$ref] = ($day['refs'][$ref] ?? 0) + 1;
        }
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, (string)json_encode($day, JSON_INVALID_UTF8_SUBSTITUTE));
        flock($fh, LOCK_UN);
    }
    fclose($fh);
}

/**
 * @return array{days:array<string,array{visitors:int,views:int}>,
 *               months:array<string,array{visitors:int,views:int,mobile:int}>,
 *               pages:array<string,int>,refs:array<string,int>}
 *         pages/refs cover the last 30 days.
 */
function statsSummary(): array {
    $out = ['days' => [], 'months' => [], 'pages' => [], 'refs' => []];
    $dir = statsDir();
    if ($dir === null) {
        return $out;
    }
    $since = statsNow()->modify('-29 days')->format('Y-m-d');
    $ids = [];
    $files = glob("$dir/????-??-??.json") ?: [];
    sort($files);
    foreach ($files as $file) {
        $date = basename($file, '.json');
        $day = json_decode((string)file_get_contents($file), true);
        if (!is_array($day)) {
            continue;
        }
        $month = substr($date, 0, 7);
        $visitors = (array)($day['visitors'] ?? []);
        $out['days'][$date] = ['visitors' => count($visitors), 'views' => (int)($day['views'] ?? 0)];
        $out['months'][$month] ??= ['visitors' => 0, 'views' => 0, 'mobile' => 0];
        $out['months'][$month]['views'] += (int)($day['views'] ?? 0);
        $ids[$month] = ($ids[$month] ?? []) + $visitors; // union: a returning visitor counts once a month
        if ($date >= $since) {
            foreach (['pages', 'refs'] as $k) {
                foreach ((array)($day[$k] ?? []) as $name => $n) {
                    $out[$k][$name] = ($out[$k][$name] ?? 0) + (int)$n;
                }
            }
        }
    }
    foreach ($ids as $month => $all) {
        $out['months'][$month]['visitors'] = count($all);
        $out['months'][$month]['mobile'] = count(array_keys($all, 'mobile', true));
    }
    arsort($out['pages']);
    arsort($out['refs']);
    return $out;
}
