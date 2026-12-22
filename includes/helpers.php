<?php
declare(strict_types=1);

/**
 * Escape HTML safely.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Whether $ip falls inside the given CIDR block (IPv4 or IPv6).
 */
function ipInCidr(string $ip, string $cidr): bool {
    if (!str_contains($cidr, '/')) {
        return $ip === $cidr;
    }
    [$subnet, $maskBits] = explode('/', $cidr, 2);
    $ipBin = @inet_pton($ip);
    $subnetBin = @inet_pton($subnet);
    if ($ipBin === false || $subnetBin === false || strlen($ipBin) !== strlen($subnetBin)) {
        return false;
    }
    $maskBits = (int)$maskBits;
    $bytes = intdiv($maskBits, 8);
    $remainderBits = $maskBits % 8;
    if ($bytes > 0 && substr($ipBin, 0, $bytes) !== substr($subnetBin, 0, $bytes)) {
        return false;
    }
    if ($remainderBits === 0) {
        return true;
    }
    $mask = chr((0xFF << (8 - $remainderBits)) & 0xFF);
    return (substr($ipBin, $bytes, 1) & $mask) === (substr($subnetBin, $bytes, 1) & $mask);
}

/**
 * @param array<int,string> $trustedCidrs
 */
function isTrustedProxy(string $ip, array $trustedCidrs): bool {
    foreach ($trustedCidrs as $cidr) {
        if (ipInCidr($ip, $cidr)) {
            return true;
        }
    }
    return false;
}

/**
 * Best-effort client IP detection (supports reverse proxies/CDNs).
 *
 * Proxy headers (X-Forwarded-For, X-Real-IP, Ar-Real-Ip, CF-Connecting-IP)
 * are trusted ONLY when the direct TCP peer (REMOTE_ADDR) is a known proxy
 * from $trustedProxies. Anyone can send arbitrary values in these headers,
 * so trusting them unconditionally would let a client claim a different
 * fake IP on every single request — defeating the per-IP ipdata.co cache
 * and burning through the whole API key pool for free.
 *
 * @param array<int,string> $trustedProxies CIDR blocks (defaults to APP_TRUSTED_PROXIES if defined)
 */
function getClientIp(array $trustedProxies = []): string {
    if ($trustedProxies === [] && defined('APP_TRUSTED_PROXIES')) {
        $trustedProxies = APP_TRUSTED_PROXIES;
    }

    $remote = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    $remoteIsValid = filter_var($remote, FILTER_VALIDATE_IP) !== false;

    if ($remoteIsValid && $trustedProxies !== [] && isTrustedProxy($remote, $trustedProxies)) {
        $candidates = [];
        if (!empty($_SERVER['HTTP_AR_REAL_IP'])) {
            $candidates[] = (string)$_SERVER['HTTP_AR_REAL_IP']; // ArvanCloud
        }
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $candidates[] = (string)$_SERVER['HTTP_CF_CONNECTING_IP']; // Cloudflare
        }
        if (!empty($_SERVER['HTTP_X_REAL_IP'])) {
            $candidates[] = (string)$_SERVER['HTTP_X_REAL_IP'];
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = array_map('trim', explode(',', (string)$_SERVER['HTTP_X_FORWARDED_FOR']));
            $candidates = array_merge($candidates, $parts);
        }

        foreach ($candidates as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
    }

    return $remoteIsValid ? $remote : '0.0.0.0';
}

/**
 * Detect search/SEO crawlers, uptime monitors, preview bots, etc. by
 * User-Agent substring. They get the full HTML page (good for SEO) but the
 * geolocation lookup for *their own* IP is skipped — nobody needs a crawler's
 * geolocation, and every crawler IP hitting the live API is pure quota waste.
 */
function isBotClient(): bool {
    $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if ($ua === '') {
        return false; // handled as a console/script client instead, see isConsoleClient()
    }
    foreach ([
        'bot', 'spider', 'crawl', 'slurp', 'facebookexternalhit', 'embedly',
        'archiver', 'pingdom', 'gtmetrix', 'uptime', 'monitor',
        'yandex', 'baidu', 'headlesschrome', 'phantomjs',
    ] as $needle) {
        if (str_contains($ua, $needle)) {
            return true;
        }
    }
    return false;
}

/**
 * Detect command-line / script HTTP clients (curl, wget, etc.) so we can
 * answer them with a plain-text IP instead of the full HTML page.
 * SEO crawlers (Googlebot, Bingbot…) are intentionally excluded -> they get HTML.
 */
function isConsoleClient(): bool {
    $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if ($ua === '') {
        return true; // no User-Agent => almost always a script
    }
    // Never treat known web/search crawlers as console clients.
    if (isBotClient()) {
        return false;
    }
    foreach (['curl', 'wget', 'httpie', 'python-requests', 'go-http', 'libwww',
              'powershell', 'lwp', 'okhttp', 'java/', 'ruby', 'axios', 'got ('] as $tool) {
        if (str_contains($ua, $tool)) {
            return true;
        }
    }
    return false;
}

/**
 * Translation helper.
 * @param array<string,string> $translations
 */
function t(string $text, array $translations): string {
    return $translations[$text] ?? $text;
}

/**
 * Resolve the active UI language. Prefers the `lang` query param (set by the
 * .htaccess rewrite rules for /en and /en/faq), but also recognizes an /en
 * URL path directly — so language switching still works even on servers
 * where .htaccess rewrites aren't applied (AllowOverride off, no mod_rewrite,
 * a different web server, a custom router, etc.). Persian is always the default.
 */
function resolveLang(): string {
    if (strtolower((string)($_GET['lang'] ?? '')) === 'en') {
        return 'en';
    }
    $path = (string)parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    if (preg_match('#(^|/)en(/|$)#', $path)) {
        return 'en';
    }
    return 'fa';
}

/**
 * Convert boolean-ish value into Persian Yes/No.
 */
function yesNo(?bool $value, array $translations): string {
    if ($value === null) return t('N/A', $translations);
    return $value ? t('Yes', $translations) : t('No', $translations);
}

/**
 * Localize a geo display value (country/continent/region/city) into Persian
 * using the tables from includes/geo-fa.php. ipdata.co always returns these
 * in English; on the English site (or values it has no translation for) the
 * original string passes through unchanged.
 *
 * @param array<string,string> $table looked up by ISO code first (countries/
 *   continents), then by lowercase English name (region/city, which have no
 *   reliable global code) — pass $code only when the table is code-keyed.
 */
function geoLocalize(string $value, string $lang, array $table, string $code = ''): string {
    if ($lang !== 'fa' || $value === '') {
        return $value;
    }
    if ($code !== '' && isset($table[$code])) {
        return $table[$code];
    }
    return $table[mb_strtolower($value)] ?? $value;
}

/**
 * Convert Western digits in a string to Persian (Eastern Arabic) digits.
 */
function faDigits(string $value): string {
    return strtr($value, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);
}

/**
 * Convert a Gregorian Y-m-d date to a Jalali (Shamsi) date string in Persian,
 * e.g. "2026-09-03" -> "۱۳ شهریور ۱۴۰۵". Pure arithmetic, no ext/intl or
 * database needed. Returns the input unchanged if it cannot be parsed.
 */
function jalaliDate(string $iso): string {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $iso, $m)) {
        return $iso;
    }
    [$gy, $gm, $gd] = [(int)$m[1], (int)$m[2], (int)$m[3]];

    $gDaysCum = [0,31,59,90,120,151,181,212,243,273,304,334];
    $gy2 = $gm > 2 ? $gy + 1 : $gy;
    $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100)
          + intdiv($gy2 + 399, 400) + $gd + $gDaysCum[$gm - 1];

    $jy = -1595 + (33 * intdiv($days, 12053));
    $days %= 12053;
    $jy += 4 * intdiv($days, 1461);
    $days %= 1461;
    if ($days > 365) {
        $jy += intdiv($days - 1, 365);
        $days = ($days - 1) % 365;
    }
    if ($days < 186) {
        $jm = 1 + intdiv($days, 31);
        $jd = 1 + ($days % 31);
    } else {
        $jm = 7 + intdiv($days - 186, 30);
        $jd = 1 + (($days - 186) % 30);
    }

    $months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور',
               'مهر','آبان','آذر','دی','بهمن','اسفند'];
    return faDigits($jd . ' ' . $months[$jm - 1] . ' ' . $jy);
}

/**
 * Human-facing publish/update date: Jalali + Persian digits on the Persian
 * site, ISO on the English one.
 */
function displayDate(string $iso, string $lang): string {
    return $lang === 'fa' ? jalaliDate($iso) : $iso;
}

/**
 * Whitespace-separated word count of an HTML fragment. Unlike str_word_count()
 * this also works for Persian (which str_word_count() treats as non-letters).
 */
function countWords(string $html): int {
    $text = html_entity_decode(preg_replace('/<[^>]+>/', ' ', $html) ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);
    return $words === false ? 0 : count($words);
}

/**
 * Estimated reading time in whole minutes (at least 1).
 */
function readingMinutes(string $html, string $lang): int {
    return max(1, (int)ceil(countWords($html) / ($lang === 'fa' ? 180 : 200)));
}

/**
 * Give every <h2> of an article body a stable id (an id already present in the
 * markup is kept) and collect the headings for a table of contents.
 *
 * @return array{0:string,1:array<int,array{id:string,text:string}>} [html with ids, toc entries]
 */
function addHeadingAnchors(string $html): array {
    $toc = [];
    $n = 0;
    $out = preg_replace_callback('#<h2(\s[^>]*)?>(.*?)</h2>#su', static function (array $m) use (&$toc, &$n): string {
        $n++;
        $attrs = $m[1] ?? '';
        $text = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if (preg_match('/\sid="([^"]+)"/', $attrs, $im)) {
            $id = $im[1];
        } else {
            $id = 'section-' . $n;
            $attrs .= ' id="' . $id . '"';
        }
        $toc[] = ['id' => $id, 'text' => $text];
        return '<h2' . $attrs . '>' . $m[2] . '</h2>';
    }, $html);
    return [$out ?? $html, $toc];
}

/**
 * Pick the articles to suggest under $current: first its hand-picked `related`
 * slugs (a topical cluster, in the order given), then the rest of its `section`,
 * then everything else — each group in registry order (newest first).
 *
 * @param array<string,array<string,mixed>> $articles
 * @return array<int,string>
 */
function relatedArticleSlugs(array $articles, string $current, int $limit = 3): array {
    if (!isset($articles[$current])) {
        return [];
    }
    $cur = $articles[$current];
    $picked = [];
    foreach ((array)($cur['related'] ?? []) as $s) {
        if ($s !== $current && isset($articles[$s]) && !in_array($s, $picked, true)) {
            $picked[] = $s;
        }
    }
    $sameSection = [];
    $others = [];
    foreach ($articles as $s => $a) {
        if ($s === $current || in_array($s, $picked, true)) {
            continue;
        }
        if (isset($cur['section'], $a['section']) && $cur['section'] === $a['section']) {
            $sameSection[] = $s;
        } else {
            $others[] = $s;
        }
    }
    return array_slice(array_merge($picked, $sameSection, $others), 0, $limit);
}

/**
 * Resolve the requested blog article slug, if any. Prefers the `slug` query
 * param (set by the .htaccess rewrite rules), but also parses it straight
 * out of the URL path as a fallback — same resilience reasoning as
 * resolveLang(): it must keep working even if .htaccess rewrites for
 * /blog/{slug} aren't applied on a given server.
 */
function resolveBlogSlug(): ?string {
    $slug = strtolower((string)($_GET['slug'] ?? ''));
    if ($slug !== '' && preg_match('/^[a-z0-9-]+$/', $slug)) {
        return $slug;
    }
    $path = (string)parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    if (preg_match('#/blog/([a-z0-9-]+)/?$#', $path, $m)) {
        return $m[1];
    }
    return null;
}

/**
 * Blog registry for a language, loaded once per request (used by the page
 * body, the footer link lists and the sitemap).
 * @return array<string,array<string,mixed>>
 */
function blogMeta(string $lang): array {
    static $cache = [];
    $lang = $lang === 'en' ? 'en' : 'fa';
    return $cache[$lang] ??= require __DIR__ . "/blog-meta.$lang.php";
}

/**
 * Relative URL helpers so every page links within the same language without
 * hard-coding the production host (keeps local/staging working too).
 * @return array{home:string,blog:string,faq:string,feed:string,tools:string,about:string}
 */
function langPaths(string $lang): array {
    return $lang === 'en'
        ? ['home' => '/en', 'blog' => '/en/blog', 'faq' => '/en/faq', 'feed' => '/en/feed', 'tools' => '/en/tools', 'about' => '/en/about']
        : ['home' => '/', 'blog' => '/blog', 'faq' => '/faq', 'feed' => '/feed', 'tools' => '/tools', 'about' => '/about'];
}
