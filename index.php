<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/includes/ipdata.php';
require_once __DIR__ . '/includes/iran.php';

/** @var array{countries:array<string,string>,continents:array<string,string>,places:array<string,string>} $geo */
$geo = require __DIR__ . '/includes/geo-fa.php';

$lang = resolveLang();
$htmlLang = $lang === 'en' ? 'en' : 'fa-IR';
$htmlDir = $lang === 'en' ? 'ltr' : 'rtl';
$paths = langPaths($lang);

/** @var array<string,string> $translations */
$translations = require __DIR__ . "/includes/i18n.$lang.php";
/** @var array<int,array{q:string,a:string}> $faqs */
$faqs = require __DIR__ . "/includes/faq.$lang.php";
// The homepage shows (and marks up) only the core questions; /faq has the full set.
// Structured data must match what is visible, so both use the same slice.
$faqs = array_slice($faqs, 0, 7);
$blogArticles = blogMeta($lang);
$blogTeaserSlugs = array_slice(array_keys($blogArticles), 0, 6);

$pageTitle = t('Home Meta Title', $translations) . ' | ' . APP_NAME;
$pageDescription = t('Home Meta Description', $translations);

$userIP = getClientIp();
// For local development override: $userIP = '8.8.8.8';

/* ───────── CLI mode (e.g. `curl show-ip.ir`) ─────────
   - curl/wget/scripts       -> plain-text IP (no API call, instant)
   - ?format=text  or  /ip   -> plain-text IP                        */
$format = strtolower((string)($_GET['format'] ?? ''));
if ($format === '' && isConsoleClient()) {
    $format = 'text';
}
if ($format === 'text' || $format === 'ip' || $format === 'plain') {
    header('Content-Type: text/plain; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('X-Robots-Tag: noindex');
    echo $userIP . "\n";
    exit;
}

/* ───────── Lookup ─────────
   Crawlers get the SAME page a visitor gets — never an error banner (that is
   what Googlebot used to see, and it is indexed as the page's content). They
   just don't spend ipdata.co quota: a crawler's own location is read from the
   free offline country index instead of the paid API. */
$isBot = isBotClient();
$ipData = $isBot
    ? withOfflineFallback($userIP, [])
    : fetchIpDataCached($userIP, IPDATA_API_KEYS, IPDATA_VERIFY_SSL, IPDATA_TIMEOUT, IPDATA_CACHE_TTL);
// `count` is the API account's own usage counter, `_cache` an internal flag: neither belongs on the page.
unset($ipData['_cache'], $ipData['count']);

$isOffline = ($ipData['offline'] ?? false) === true;
$lookupError = isset($ipData['error']) ? (string)$ipData['error'] : '';
$hasGeo = !empty($ipData['country_code']);
$state = (!$isOffline && $lookupError === '' && $hasGeo) ? 'full' : ($isOffline ? 'offline' : 'none');
$precision = $state === 'none' ? 'none' : geoPrecision($ipData);
$ipVersion = str_contains($userIP, ':') ? 'IPv6' : 'IPv4';

$urlFa = APP_URL . '/';
$urlEn = APP_URL . '/en';
$canonicalUrl = $lang === 'en' ? $urlEn : $urlFa;
$ogImage = APP_URL . ($lang === 'en' ? '/assets/img/og-image-en.png' : '/assets/img/og-image.png');
$altLangPath = $lang === 'en' ? '/' : '/en';
$navActive = 'home';

/* ───────── Location values (Persian names for Iran's provinces/cities) ───────── */
$cc = strtoupper((string)($ipData['country_code'] ?? ''));
$isIran = $cc === 'IR';
$provinces = iranProvinces();
$provKey = ($isIran && !empty($ipData['region'])) ? iranProvinceKey((string)$ipData['region']) : null;
$cityRow = ($isIran && !empty($ipData['city'])) ? iranCityMatch((string)$ipData['city'], $provKey) : null;
if ($provKey === null && $cityRow !== null) {
    $provKey = $cityRow['p'];
}

$emojiFlag = (string)($ipData['emoji_flag'] ?? '');
$countryNameDisplay = geoLocalize((string)($ipData['country_name'] ?? ''), $lang, $geo['countries'], $cc);
$continentNameDisplay = geoLocalize((string)($ipData['continent_name'] ?? ''), $lang, $geo['continents'], (string)($ipData['continent_code'] ?? ''));
$regionDisplay = $provKey !== null
    ? ($lang === 'fa' ? $provinces[$provKey][0] : $provinces[$provKey][1])
    : geoLocalize((string)($ipData['region'] ?? ''), $lang, $geo['places']);
$cityDisplay = $cityRow !== null
    ? ($lang === 'fa' ? $cityRow['fa'] : $cityRow['en'])
    : geoLocalize((string)($ipData['city'] ?? ''), $lang, $geo['places']);
$placeDisplay = $cityDisplay !== '' ? $cityDisplay : $regionDisplay;

$lat = is_numeric($ipData['latitude'] ?? null) ? (float)$ipData['latitude'] : null;
$lng = is_numeric($ipData['longitude'] ?? null) ? (float)$ipData['longitude'] : null;
if ($cityRow !== null && ($lat === null || $lng === null)) {
    [$lat, $lng] = [$cityRow['lat'], $cityRow['lng']];
}
// Coordinates are only a real "you are here" for city/province precision.
$coordsMeaningful = in_array($precision, ['city', 'region'], true) && $lat !== null && $lng !== null;
$osmLink = $coordsMeaningful
    ? 'https://www.openstreetmap.org/?mlat=' . rawurlencode((string)$lat) . '&mlon=' . rawurlencode((string)$lng)
      . '#map=' . ($precision === 'city' ? 12 : 8) . "/$lat/$lng"
    : null;
$gmapsLink = $coordsMeaningful ? 'https://www.google.com/maps?q=' . rawurlencode("$lat,$lng") : null;

/* ───────── Operator / network ───────── */
$asn = is_array($ipData['asn'] ?? null) ? $ipData['asn'] : [];
$asnName = (string)($asn['name'] ?? ($ipData['isp'] ?? ''));
$ispInfo = $isIran ? iranIspInfo($asnName, (string)($asn['domain'] ?? '')) : null;
$operatorName = $ispInfo !== null ? ($lang === 'fa' ? $ispInfo['fa'] : $ispInfo['en']) : $asnName;
$kind = $ispInfo['kind'] ?? '';
$asnType = strtolower((string)($asn['type'] ?? ''));
$cidr = !empty($asn['route']) ? cidrInfo((string)$asn['route']) : null;
$numLocale = static fn(string $s): string => $lang === 'fa' ? faDigits($s) : $s;

/* ───────── Security checks ───────── */
$th = is_array($ipData['threat'] ?? null) ? $ipData['threat'] : [];
$blocklistCount = is_array($th['blocklists'] ?? null) ? count($th['blocklists']) : 0;
$threatList = [
    ['Is Tor', ($th['is_tor'] ?? null) === true, 'shield'],
    ['Is Proxy', ($th['is_proxy'] ?? null) === true, 'server'],
    ['Is VPN / Datacenter', ($th['is_datacenter'] ?? null) === true, 'cloud'],
    ['Is iCloud Relay', ($th['is_icloud_relay'] ?? null) === true, 'cloud'],
    ['Is Anonymous', ($th['is_anonymous'] ?? null) === true, 'lock'],
    ['Is Known Attacker', ($th['is_known_attacker'] ?? null) === true, 'alert'],
    ['Is Known Abuser', ($th['is_known_abuser'] ?? null) === true, 'alert'],
    ['Is Threat', ($th['is_threat'] ?? null) === true, 'shield'],
    ['Is Bogon', ($th['is_bogon'] ?? null) === true, 'alert'],
    ['Blocklists', $blocklistCount > 0, 'list'],
];
$flaggedCount = 0;
foreach ($threatList as $tl) {
    if ($tl[1]) {
        $flaggedCount++;
    }
}
$isClean = $state === 'full' && $flaggedCount === 0;
$checksTotal = count($threatList);
$checksPassed = $checksTotal - $flaggedCount;
$securityPct = $checksTotal > 0 ? (int)round($checksPassed / $checksTotal * 100) : 100;
$securitySummaryText = $isClean
    ? sprintf(t('Security Summary Clean', $translations), $checksTotal)
    : sprintf(t('Security Summary Flagged', $translations), $flaggedCount, $checksTotal);

/* ───────── Time zone / language / currency ───────── */
$tzName = (string)($ipData['time_zone']['name'] ?? '');
$localTimeDisplay = '';
if (!empty($ipData['time_zone']['current_time'])) {
    // DateTime (not strtotime()+date()) keeps the offset embedded in the API's ISO-8601 string.
    try {
        $localTimeDisplay = (new DateTime((string)$ipData['time_zone']['current_time']))->format('H:i:s');
    } catch (Exception $e) {
        $localTimeDisplay = '';
    }
}
$languages = array_values(array_filter(
    array_map(static fn($l) => is_array($l) ? (string)($l['native'] ?? $l['name'] ?? '') : '', (array)($ipData['languages'] ?? [])),
    static fn($s) => $s !== ''
));

/* ───────── Insights (context that makes the numbers useful) ───────── */
$insights = [];
if ($state !== 'none' && $precision === 'country') {
    $insights[] = ['pin', t('Insight Country Only', $translations), $paths['blog'] . '/ip-geolocation-accuracy', t('Insight Learn Accuracy', $translations)];
}
if ($kind === 'mobile') {
    $insights[] = ['sim', sprintf(t('Insight Mobile', $translations), $operatorName), $paths['blog'] . '/what-is-cgnat', t('Insight Learn CGNAT', $translations)];
}
if ($isIran && in_array($kind, ['mobile', 'fixed'], true)) {
    $insights[] = ['network', t('Insight Iran Static', $translations), $paths['blog'] . '/get-static-ip-iran', t('Insight Learn Static', $translations)];
}
if ($state === 'full' && (($th['is_datacenter'] ?? false) === true || ($th['is_proxy'] ?? false) === true || ($th['is_tor'] ?? false) === true)) {
    $insights[] = ['shield', t('Insight Datacenter', $translations), $paths['blog'] . '/check-vpn-ip-dns-webrtc-leak', t('Insight Learn VPN', $translations)];
}
$insights[] = ['router', t('Insight Private', $translations), $paths['blog'] . '/router-login-192-168-1-1', t('Insight Learn Router', $translations)];

/* ───────── Map configuration handed to the browser ───────── */
$mapMode = ($isIran || $cc === '') ? 'iran' : 'world';
$dataVer = (string)max((int)@filemtime(__DIR__ . '/assets/data/iran-map.json'), (int)@filemtime(__DIR__ . '/assets/data/iran-cities.json'));
$mapCfg = [
    'mode' => $mapMode,
    'precision' => $precision,
    'lat' => $coordsMeaningful ? $lat : null,
    'lng' => $coordsMeaningful ? $lng : null,
    'wlat' => $lat,   // raw coordinates (country centre when only the country is known), for the world view
    'wlng' => $lng,
    'province' => $provKey,
    'label' => $placeDisplay !== '' ? $placeDisplay : $countryNameDisplay,
    'cc' => $cc,
    'world' => ONLINE_MAP_ENABLED,   // false: the OSM/Leaflet world map is offered on demand only
    'v' => $dataVer,
    'osm' => $osmLink,
];

// Small translation subset exposed to client-side JS.
$jsI18nKeys = [
    'Geolocation Not Supported', 'Locating', 'Accuracy Message', 'Permission Denied',
    'Position Unavailable', 'Position Timeout', 'Location Error', 'Precise Location Title',
    'IP Copied', 'Copied', 'Calc Missing Fields', 'Calc Generic Error', 'Calc Invalid Response',
    'Calc Network Address', 'Calc Broadcast Address', 'Calc First Usable', 'Calc Last Usable',
    'Calc Subnet Mask', 'Calc CIDR', 'Calc Total Addresses', 'Calc Usable Hosts', 'Calc Host Bits',
    'Calculating', 'Map Unavailable', 'Load Detailed Map', 'Nearest City', 'Your Province', 'Outside Iran',
    'Map Country Only', 'IP-based location', 'Your precise location', 'Map Sea Caspian', 'Map Sea Gulf', 'Map Sea Oman',
    'Device Mobile', 'Device Tablet', 'Device Desktop', 'Enabled', 'Disabled', 'Tz Match', 'Tz Mismatch',
    'Insight Tz Mismatch', 'Unknown', 'Insight Learn VPN',
];
$jsI18n = [];
foreach ($jsI18nKeys as $k) {
    $jsI18n[$k] = t($k, $translations);
}
$jsI18n['vpnUrl'] = $paths['blog'] . '/check-vpn-ip-dns-webrtc-leak';

$flag = flagHtml($cc, $emojiFlag, $countryNameDisplay);
$assetVer = (string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'));
$iconKinds = ['mobile' => 'smartphone', 'fixed' => 'wifi', 'infra' => 'server', 'hosting' => 'cloud', 'edu' => 'building'];
?><!DOCTYPE html>
<html lang="<?= e($htmlLang) ?>" dir="<?= e($htmlDir) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/includes/partials/theme-init.php'; ?>
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="keywords" content="<?= e(t('Home Meta Keywords', $translations)) ?>">
    <meta name="author" content="<?= e(APP_AUTHOR) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#4f46e5">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="fa-IR">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="fa">
    <link rel="alternate" href="<?= e($urlEn) ?>" hreflang="en">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="x-default">
    <link rel="alternate" type="application/rss+xml" title="<?= e(APP_NAME) ?> Blog" href="<?= e(APP_URL . $paths['feed']) ?>">

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= $lang === 'en' ? 'en_US' : 'fa_IR' ?>">
    <meta property="og:locale:alternate" content="<?= $lang === 'en' ? 'fa_IR' : 'en_US' ?>">
    <meta property="og:site_name" content="<?= e(APP_NAME) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e(sprintf(t('Logo Alt', $translations), APP_NAME)) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Only the fonts used above the fold are preloaded -->
    <link rel="preload" href="/assets/fonts/Vazirmatn-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/Vazirmatn-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <?php if ($mapMode === 'iran'): ?>
    <!-- Self-hosted Iran map data: start the (cacheable) download before the script runs -->
    <link rel="preload" href="/assets/data/iran-map.json?v=<?= e($dataVer) ?>" as="fetch" type="application/json" crossorigin>
    <?php endif; ?>

    <!-- No third-party CSS/JS in the critical path: everything above the fold is self-hosted -->
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= e($assetVer) ?>">

    <!-- Structured data: WebSite + WebApplication + FAQ -->
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => APP_URL . '/#website',
                'name'  => APP_NAME,
                'url'   => $canonicalUrl,
                'inLanguage' => $htmlLang,
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => APP_NAME,
                    'url' => APP_URL,
                    'logo' => ['@type' => 'ImageObject', 'url' => APP_URL . '/assets/img/logo.svg'],
                ],
            ],
            [
                '@type' => 'WebApplication',
                'name'  => APP_NAME,
                'url'   => $canonicalUrl,
                'softwareVersion' => APP_VERSION,
                'applicationCategory' => 'UtilityApplication',
                'operatingSystem' => 'Web',
                'description' => $pageDescription,
                'inLanguage' => $htmlLang,
                'isPartOf' => ['@id' => APP_URL . '/#website'],
                'author' => ['@type' => 'Person', 'name' => APP_AUTHOR, 'url' => APP_AUTHOR_URL],
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'IRR'],
            ],
            [
                '@type' => 'FAQPage',
                'url'   => APP_URL . $paths['faq'],
                'mainEntity' => array_map(static fn($f) => [
                    '@type' => 'Question',
                    'name'  => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                ], $faqs),
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    </script>
</head>

<body class="page-home">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="container" id="main">

    <!-- ─────────────── HERO: the answer first ─────────────── -->
    <section class="hero path-hero" aria-labelledby="heroTitle">
        <h1 class="hero-title" id="heroTitle"><?= e(t('Hero Heading', $translations)) ?></h1>
        <div class="path-ip" aria-label="<?= e(t('IP Section Aria', $translations)) ?>">
            <span class="path-ip-label"><?= $flag !== '' ? $flag : icon('network') ?> <?= e(t('Your public IP address', $translations)) ?> <span class="chip chip-soft"><?= e($ipVersion) ?></span></span>
            <span class="path-ip-value" id="ipValue" dir="ltr"><?= e($userIP) ?></span>
            <button class="ip-copy-btn" id="copyIpBtn" type="button" data-ip="<?= e($userIP) ?>"><?= icon('copy') ?><span><?= e(t('Copy', $translations)) ?></span></button>
        </div>
        <p class="hero-lead"><?= e(t('Hero Lead', $translations)) ?></p>
        <?php if ($state === 'offline'): ?>
            <p class="lookup-note"><?= icon('info') ?> <?= e($isBot ? t('Lookup Note Bot', $translations) : t('Lookup Note Offline', $translations)) ?></p>
        <?php elseif ($state === 'none'): ?>
            <p class="lookup-note"><?= icon('info') ?> <?= e($isBot ? t('Lookup Note Bot', $translations) : t('Lookup Note None', $translations)) ?><?php if (!$isBot && $lookupError !== ''): ?> <span class="lookup-error">(<?= e($lookupError) ?>)</span><?php endif; ?></p>
        <?php endif; ?>
        <?php if (IPDATA_API_KEYS === [] && !$isBot): ?>
            <p class="lookup-note"><?= icon('info') ?> <strong><?= e(t('Note', $translations)) ?>:</strong> <?= sprintf(e(t('Env Key Missing Note', $translations)), '<code>.env</code>') ?></p>
        <?php endif; ?>
    </section>

    <!-- ─────────────── CONNECTION PATH ─────────────── -->
    <?php
    $L = static fn(string $fa, string $en): string => $lang === 'en' ? $en : $fa;
    $isMobileNet = $kind === 'mobile';
    $hidden = ($th['is_datacenter'] ?? false) === true || ($th['is_proxy'] ?? false) === true || ($th['is_tor'] ?? false) === true;
    // Never claim "no VPN" unless the security data was really fetched.
    $netStatus = $state !== 'full' ? $L('امنیت بررسی نشد', 'Security not checked')
        : ($hidden ? $L('VPN / دیتاسنتر دیده شد', 'VPN / datacenter seen')
        : ($isClean ? $L('بدون VPN ✓', 'No VPN ✓') : $L('نیاز به بررسی', 'Needs a look')));
    $nodes = [
        'device' => ['laptop', $L('دستگاه شما', 'Your device'), $L('مرورگر و سیستم', 'Browser and system')],
        'modem' => $isMobileNet
            ? ['sim', $L('شبکه موبایل', 'Mobile network'), 'CGNAT']
            : ['router', $L('مودم', 'Router'), $L('معمولاً ', 'Usually ') . '192.168.1.1'],
        'isp' => ['building', $operatorName !== '' ? $operatorName : $L('اپراتور', 'Provider'), $placeDisplay !== '' ? $placeDisplay : $countryNameDisplay],
        'web' => ['globe', $L('اینترنت', 'Internet'), $netStatus],
    ];
    ?>
    <nav class="journey" aria-label="<?= e($L('مسیر اتصال شما', 'Your connection path')) ?>">
        <?php $n = 0; foreach ($nodes as $key => [$ic, $name, $sub]): ?>
        <?php if ($n++ > 0): ?><span class="journey-link" aria-hidden="true"></span><?php endif; ?>
        <button type="button" class="node node-<?= e($key) ?><?= $key === 'isp' ? ' is-active' : '' ?>" data-node="<?= e($key) ?>" aria-controls="panel-<?= e($key) ?>" aria-pressed="<?= $key === 'isp' ? 'true' : 'false' ?>">
            <span class="node-orb"><?= icon($ic) ?></span>
            <span class="node-text"><span class="node-name"><?= e($name) ?></span><span class="node-sub" dir="auto"<?= $key === 'device' ? ' data-node-device' : '' ?>><?= e($sub) ?></span></span>
        </button>
        <?php endforeach; ?>
    </nav>

    <div class="path-detail" id="details">
        <div class="path-panels">
            <div class="node-panel" id="panel-device">
        <section class="card" aria-labelledby="devTitle">
            <h2 class="card-head" id="devTitle"><span class="card-head-icon"><?= icon('laptop') ?></span><?= e(t('Device Card Title', $translations)) ?></h2>
            <dl class="kv" id="deviceList">
                <div><dt><?= icon('globe') ?><?= e(t('Browser', $translations)) ?></dt><dd data-dev="browser">—</dd></div>
                <div><dt><?= icon('laptop') ?><?= e(t('Operating System', $translations)) ?></dt><dd data-dev="os">—</dd></div>
                <div><dt><?= icon('smartphone') ?><?= e(t('Device Type', $translations)) ?></dt><dd data-dev="type">—</dd></div>
                <div><dt><?= icon('crosshair') ?><?= e(t('Screen Size', $translations)) ?></dt><dd data-dev="screen" class="mono">—</dd></div>
                <div><dt><?= icon('languages') ?><?= e(t('Browser Language', $translations)) ?></dt><dd data-dev="lang" class="mono">—</dd></div>
                <div><dt><?= icon('clock') ?><?= e(t('Browser Time Zone', $translations)) ?></dt>
                    <dd class="stack"><span data-dev="tz" class="mono">—</span><small data-dev="tzmatch"></small></dd></div>
                <div><dt><?= icon('wifi') ?><?= e(t('Network Quality', $translations)) ?></dt><dd data-dev="net" class="mono">—</dd></div>
                <div><dt><?= icon('lock') ?><?= e(t('Cookies', $translations)) ?></dt><dd data-dev="cookies">—</dd></div>
            </dl>
            <p class="card-foot"><?= icon('info') ?> <?= e(t('Device Note', $translations)) ?></p>
        </section>
            </div>
            <div class="node-panel" id="panel-modem">
                <section class="card" aria-labelledby="modemTitle">
                    <h2 class="card-head" id="modemTitle"><span class="card-head-icon"><?= icon($nodes['modem'][0]) ?></span><?= e($nodes['modem'][1]) ?></h2>
                    <div class="card-pad">
                        <?php if ($isMobileNet): ?>
                        <p><?= e($L('در اینترنت موبایل، اپراتور معمولاً یک آی‌پی عمومی را بین چند مشترک تقسیم می‌کند (CGNAT). برای همین پورت فورواردینگ کار نمی‌کند و ممکن است شهر اشتباه نمایش داده شود.', 'On mobile internet the operator usually shares one public IP between many subscribers (CGNAT), so port forwarding does not work and the city may be wrong.')) ?></p>
                        <?php else: ?>
                        <p><?= e($L('دستگاه‌های خانه شما آدرس خصوصی دارند و مودم آن‌ها را با یک آی‌پی عمومی به اینترنت می‌برد. صفحه تنظیمات مودم معمولاً روی 192.168.1.1 یا 192.168.0.1 است.', 'Devices at home have private addresses, and the router takes them online through one public IP. Its settings page is usually at 192.168.1.1 or 192.168.0.1.')) ?></p>
                        <?php endif; ?>
                        <?php include __DIR__ . '/includes/partials/cgnat-check.php'; ?>
                        <div class="panel-links">
                            <a class="btn btn-primary" href="<?= e($paths['tools'] . '/router-finder') ?>"><?= icon('router') ?> <?= e($L('آدرس ورود به مودم', 'Router login address')) ?></a>
                            <a class="btn" href="<?= e($paths['blog'] . ($isMobileNet ? '/what-is-cgnat' : '/private-vs-public-ip')) ?>"><?= icon('book') ?> <?= e($isMobileNet ? $L('CGNAT چیست؟', 'What is CGNAT?') : $L('آی‌پی خصوصی و عمومی', 'Private vs public IP')) ?></a>
                        </div>
                    </div>
                </section>
            </div>
            <div class="node-panel is-active" id="panel-isp">
        <section class="card" aria-labelledby="netTitle">
            <h2 class="card-head" id="netTitle"><span class="card-head-icon"><?= icon('network') ?></span><?= e(t('Network Information', $translations)) ?></h2>
            <dl class="kv">
                <div><dt><?= icon('globe') ?><?= e(t('IP Version', $translations)) ?></dt><dd><span class="code-chip"><?= e($ipVersion) ?></span></dd></div>
                <div><dt><?= icon('building') ?><?= e(t('Operator', $translations)) ?></dt>
                    <dd><?= e($operatorName !== '' ? $operatorName : t('N/A', $translations)) ?></dd></div>
                <?php if ($ispInfo !== null && $asnName !== ''): ?>
                <div><dt><?= icon('code') ?><?= e(t('Operator English', $translations)) ?></dt><dd><?= e($asnName) ?></dd></div>
                <?php endif; ?>
                <?php if ($kind !== ''): ?>
                <div><dt><?= icon($iconKinds[$kind] ?? 'network') ?><?= e(t('Connection Type', $translations)) ?></dt><dd><?= e(t('Kind ' . $kind, $translations)) ?></dd></div>
                <?php endif; ?>
                <?php if ($asnType !== ''): ?>
                <div><dt><?= icon('server') ?><?= e(t('Network Type', $translations)) ?></dt>
                    <dd><?= e(t('Asn Type ' . $asnType, $translations) !== 'Asn Type ' . $asnType ? t('Asn Type ' . $asnType, $translations) : $asnType) ?></dd></div>
                <?php endif; ?>
                <div><dt><?= icon('branch') ?><?= e(t('ASN', $translations)) ?></dt>
                    <dd><span class="code-chip" data-copy="<?= e((string)($asn['asn'] ?? '')) ?>"><?= e((string)($asn['asn'] ?? t('N/A', $translations))) ?></span></dd></div>
                <div><dt><?= icon('share') ?><?= e(t('Organization', $translations)) ?></dt>
                    <dd><?= e((string)($asn['domain'] ?? t('N/A', $translations))) ?></dd></div>
                <div><dt><?= icon('server') ?><?= e(t('Route', $translations)) ?></dt>
                    <dd><span class="code-chip" data-copy="<?= e((string)($asn['route'] ?? '')) ?>"><?= e((string)($asn['route'] ?? t('N/A', $translations))) ?></span></dd></div>
                <?php if ($cidr !== null): ?>
                <div><dt><?= icon('list') ?><?= e(t('Address Range', $translations)) ?></dt>
                    <dd class="stack"><span><?= e($cidr['first']) ?> – <?= e($cidr['last']) ?></span>
                        <small><?= e(sprintf(t('Address Count', $translations), $numLocale($cidr['count']))) ?></small></dd></div>
                <?php endif; ?>
                <?php if (!empty($ipData['carrier']['name'])): ?>
                <div><dt><?= icon('sim') ?><?= e(t('Carrier', $translations)) ?></dt><dd><?= e((string)$ipData['carrier']['name']) ?></dd></div>
                <?php endif; ?>
                <div><dt><?= icon('clock') ?><?= e(t('Time Zone', $translations)) ?></dt>
                    <dd class="stack"><span><?= e($tzName !== '' ? $tzName : t('N/A', $translations)) ?></span>
                        <?php if (!empty($ipData['time_zone']['offset'])): ?><small>UTC<?= e(substr_replace((string)$ipData['time_zone']['offset'], ':', 3, 0)) ?><?= ($ipData['time_zone']['is_dst'] ?? false) ? ' · DST' : '' ?></small><?php endif; ?></dd></div>
                <?php if ($localTimeDisplay !== ''): ?>
                <div><dt><?= icon('sun') ?><?= e(t('Local Time', $translations)) ?></dt>
                    <dd><span id="localTime" class="mono" data-tz="<?= e($tzName) ?>"><?= e($localTimeDisplay) ?></span></dd></div>
                <?php endif; ?>
            </dl>
        </section>
            </div>
            <div class="node-panel" id="panel-web">
        <section class="card" aria-labelledby="locTitle">
            <h2 class="card-head" id="locTitle"><span class="card-head-icon"><?= icon('pin') ?></span><?= e(t('Location Information', $translations)) ?></h2>
            <dl class="kv">
                <div><dt><?= icon('flag') ?><?= e(t('Country', $translations)) ?></dt>
                    <dd><?= $countryNameDisplay !== '' ? e($countryNameDisplay) : e(t('N/A', $translations)) ?> <?php if ($cc !== ''): ?><span class="code-chip"><?= e($cc) ?></span><?php endif; ?></dd></div>
                <div><dt><?= icon('compass') ?><?= e(t('Continent', $translations)) ?></dt>
                    <dd><?= e($continentNameDisplay !== '' ? $continentNameDisplay : t('N/A', $translations)) ?></dd></div>
                <div><dt><?= icon('map') ?><?= e(t('Region', $translations)) ?></dt>
                    <dd><?= e($regionDisplay !== '' ? $regionDisplay : t('N/A', $translations)) ?></dd></div>
                <div><dt><?= icon('building') ?><?= e(t('City', $translations)) ?></dt>
                    <dd><?= e($cityDisplay !== '' ? $cityDisplay : t('N/A', $translations)) ?></dd></div>
                <div><dt><?= icon('mail') ?><?= e(t('Postal Code', $translations)) ?></dt>
                    <dd><?= e((string)($ipData['postal'] ?? '') !== '' ? (string)$ipData['postal'] : t('N/A', $translations)) ?></dd></div>
                <div><dt><?= icon('crosshair') ?><?= e(t('Coordinates', $translations)) ?></dt>
                    <dd><?= e($coordsMeaningful ? "$lat, $lng" : t('N/A', $translations)) ?></dd></div>
                <div><dt><?= icon('target') ?><?= e(t('Location Precision', $translations)) ?></dt>
                    <dd><span class="chip chip-soft prec-<?= e($precision) ?>"><?= e(t('Precision ' . ucfirst($precision), $translations)) ?></span></dd></div>
                <div><dt><?= icon('phone') ?><?= e(t('Calling Code', $translations)) ?></dt>
                    <dd><?= !empty($ipData['calling_code']) ? '+' . e((string)$ipData['calling_code']) : '—' ?></dd></div>
                <?php if ($languages !== []): ?>
                <div><dt><?= icon('languages') ?><?= e(t('Language', $translations)) ?></dt>
                    <dd><?= e(implode('، ', $languages)) ?></dd></div>
                <?php endif; ?>
                <?php if (!empty($ipData['currency']['name'])): ?>
                <div><dt><?= icon('coins') ?><?= e(t('Currency', $translations)) ?></dt>
                    <dd><?= e($lang === 'fa' ? currencyNameFa((string)($ipData['currency']['code'] ?? ''), (string)$ipData['currency']['name']) : (string)$ipData['currency']['name']) ?> <span class="code-chip"><?= e((string)($ipData['currency']['code'] ?? '')) ?></span> <?= e((string)($ipData['currency']['native'] ?? '')) ?></dd></div>
                <?php endif; ?>
                <?php if (($ipData['is_eu'] ?? false) === true): ?>
                <div><dt><?= icon('flag') ?><?= e(t('EU Member', $translations)) ?></dt><dd><?= e(t('Yes', $translations)) ?></dd></div>
                <?php endif; ?>
            </dl>
        </section>
        <section class="card" aria-labelledby="secTitle">
            <h2 class="card-head" id="secTitle"><span class="card-head-icon"><?= icon('shield') ?></span><?= e(t('Threat Information', $translations)) ?></h2>
            <div class="card-pad">
                <?php if ($state === 'full'): ?>
                <div class="sec-summary <?= $isClean ? 'clean' : 'flagged' ?>">
                    <div class="sec-ring <?= $isClean ? '' : 'flagged' ?>" style="--pct:<?= $securityPct ?>">
                        <span class="sec-ring-value"><?= e($numLocale("$checksPassed/$checksTotal")) ?></span>
                    </div>
                    <div>
                        <div class="sec-summary-title"><?= $isClean ? icon('check') : icon('alert') ?>
                            <?= e(t('Security Status', $translations)) ?>:
                            <?= $isClean ? e(t('Clean', $translations)) : e(t('Flagged', $translations)) . ' (' . e($numLocale((string)$flaggedCount)) . ')' ?></div>
                        <p class="sec-summary-text"><?= e($securitySummaryText) ?></p>
                    </div>
                </div>
                <div class="threat-grid">
                    <?php foreach ($threatList as [$label, $isDanger, $ic]): ?>
                    <div class="threat-item" title="<?= e(t($label . ' Desc', $translations) !== $label . ' Desc' ? t($label . ' Desc', $translations) : t($label, $translations)) ?>">
                        <span class="threat-dot <?= $isDanger ? 'danger' : 'safe' ?>"></span>
                        <div class="threat-info">
                            <div class="threat-text"><?= e(t($label, $translations)) ?></div>
                            <div class="threat-status <?= $isDanger ? 'danger' : 'safe' ?>">
                                <?php if ($label === 'Blocklists'): ?>
                                    <?= $isDanger ? e(sprintf(t('Blocklists Count', $translations), $numLocale((string)$blocklistCount))) : e(t('Blocklists None', $translations)) ?>
                                <?php else: ?>
                                    <?= $isDanger ? e(t('Yes', $translations)) : e(t('No', $translations)) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="muted"><?= e(t('Lookup Note None', $translations)) ?></p>
                <?php endif; ?>

                <?php if ($state === 'full'): ?>
                <details class="raw-details">
                    <summary class="raw-toggle"><?= icon('code') ?> <?= e(t('Raw API Response', $translations)) ?></summary>
                    <pre class="raw-json" dir="ltr"><?= e(json_encode($ipData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?></pre>
                </details>
                <?php endif; ?>
            </div>
        </section>
            </div>
        </div>
        <div class="path-map">
        <section class="card map-card" id="map" aria-labelledby="mapTitle">
            <h2 class="card-head" id="mapTitle"><span class="card-head-icon"><?= icon('map') ?></span><?= e(t('Map Title', $translations)) ?>
                <button type="button" class="map-toggle" id="mapToggle" hidden></button></h2>
            <div class="map-body">
                <div class="map-frame map-<?= e($mapMode) ?>" id="mapWidget" role="img"
                     aria-label="<?= e(t($mapMode === 'iran' ? 'Map Aria Iran' : 'Map Aria World', $translations)) ?>">
                    <div class="map-skeleton" aria-hidden="true"><?= icon('pin') ?></div>
                    <noscript><p class="map-unavailable"><?= e(t('Map Unavailable', $translations)) ?> — <?= e($placeDisplay !== '' ? $placeDisplay : $countryNameDisplay) ?></p></noscript>
                </div>
                <div class="map-legend">
                    <?php if ($coordsMeaningful): ?>
                    <span class="map-legend-item"><span class="map-legend-swatch ip"></span> <?= e($isOffline ? t('Approximate country location', $translations) : t('IP-based location', $translations)) ?></span>
                    <?php endif; ?>
                    <?php if ($mapMode === 'iran' && $provKey !== null): ?>
                    <span class="map-legend-item"><span class="map-legend-swatch prov"></span> <?= e(t('Legend Province', $translations)) ?></span>
                    <?php endif; ?>
                    <span class="map-legend-item" id="gpsLegend" hidden><span class="map-legend-swatch gps"></span> <?= e(t('Your precise location', $translations)) ?></span>
                </div>
                <div class="map-actions">
                    <button type="button" class="btn btn-primary" id="geoBtn"><?= icon('crosshair-gps') ?> <?= e(t('Use my precise location', $translations)) ?></button>
                    <?php if ($osmLink !== null): ?>
                    <a class="btn" href="<?= e($osmLink) ?>" target="_blank" rel="noopener"><?= icon('external') ?> OpenStreetMap</a>
                    <?php endif; ?>
                    <?php if ($gmapsLink !== null): ?>
                    <a class="btn" href="<?= e($gmapsLink) ?>" target="_blank" rel="noopener"><?= icon('external') ?> Google Maps</a>
                    <?php endif; ?>
                </div>
                <p class="geo-status" id="geoStatus" role="status" aria-live="polite" hidden></p>
                <p class="map-note"><?= icon('info') ?>
                    <?= e($mapMode === 'iran'
                        ? t('Map is self-hosted; nothing is loaded from external map servers. Precise location uses your browser only and is never sent anywhere.', $translations)
                        : t('Map tiles are loaded from OpenStreetMap. Precise location uses your browser only and is never sent anywhere.', $translations)) ?>
                    <?php if ($mapMode === 'iran'): ?><span class="map-credit"> · <?= e(t('Map Credit Iran', $translations)) ?></span><?php endif; ?>
                </p>
            </div>
        </section>
        </div>
    </div>

    <!-- ─────────────── INSIGHTS ─────────────── -->
    <section class="insights card" id="insights" aria-labelledby="insightsTitle">
        <h2 class="card-head" id="insightsTitle"><span class="card-head-icon"><?= icon('lightbulb') ?></span><?= e(t('Insights Title', $translations)) ?></h2>
        <ul class="insight-list" id="insightList">
            <?php foreach ($insights as [$ic, $text, $href, $linkLabel]): ?>
            <li>
                <span class="insight-icon"><?= icon($ic) ?></span>
                <span><?= e($text) ?> <a href="<?= e($href) ?>"><?= e($linkLabel) ?></a></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ─────────────── TOOLS ─────────────── -->
    <section class="home-tools" id="calculator" aria-labelledby="toolsTitle">
        <div class="section-head-row">
            <h2 id="toolsTitle"><?= $lang === 'en' ? 'Network tools' : 'ابزارهای شبکه' ?></h2>
            <a href="<?= e($paths['tools']) ?>"><?= $lang === 'en' ? 'All tools' : 'همه ابزارها' ?></a>
        </div>
        <?php include __DIR__ . '/includes/partials/tool-cards.php'; ?>
    </section>

    <section aria-label="<?= e(t('Footer Guides', $translations)) ?>">
        <nav class="quick-links" aria-label="<?= e(t('Footer Guides', $translations)) ?>">
            <a href="<?= e($paths['blog'] . '/router-login-192-168-1-1') ?>"><?= icon('router') ?> <?= e($lang === 'fa' ? 'ورود به مودم (192.168.1.1)' : 'Router login (192.168.1.1)') ?></a>
            <a href="<?= e($paths['blog'] . '/get-static-ip-iran') ?>"><?= icon('network') ?> <?= e($lang === 'fa' ? 'آی‌پی ثابت ایران' : 'Static IP in Iran') ?></a>
            <a href="<?= e($paths['blog'] . '/how-to-change-your-ip-address') ?>"><?= icon('refresh') ?> <?= e($lang === 'fa' ? 'تغییر آی‌پی' : 'Change your IP') ?></a>
            <a href="<?= e($paths['blog'] . '/check-vpn-ip-dns-webrtc-leak') ?>"><?= icon('shield') ?> <?= e($lang === 'fa' ? 'تست نشت VPN' : 'VPN leak test') ?></a>
        </nav>
    </section>

    <!-- ─────────────── CLI / TERMINAL ─────────────── -->
    <section class="card tool-card" id="cli" aria-labelledby="cliTitle">
        <h2 class="card-head" id="cliTitle"><span class="card-head-icon"><?= icon('terminal') ?></span><?= e(t('CLI Heading', $translations)) ?></h2>
        <div class="card-pad">
            <p class="muted"><?= sprintf(e(t('CLI Description', $translations)), '<code>ifconfig.me</code>') ?></p>
            <div class="term">
                <div class="term-bar"><span></span><span></span><span></span></div>
                <?php
                $host = preg_replace('~^https?://~', '', APP_URL);
                $cmds = [
                    ['curl ' . $host,          t('CLI Desc Plain', $translations)],
                    ['curl ' . $host . '/ip',   t('CLI Desc IP', $translations)],
                ];
                foreach ($cmds as [$cmd, $desc]): ?>
                <div class="term-line">
                    <code class="term-cmd"><span class="term-prompt">$</span> <?= e($cmd) ?></code>
                    <button class="term-copy" type="button" data-copy="<?= e($cmd) ?>" title="<?= e(t('Copy', $translations)) ?>" aria-label="<?= e(t('Copy', $translations)) ?>"><?= icon('copy') ?></button>
                    <span class="term-desc"><?= e($desc) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ─────────────── GUIDE (crawlable explainer + internal links) ─────────────── -->
    <section class="card guide-card" id="guide" aria-label="<?= e(t('Home Guide Aria', $translations)) ?>">
        <div class="card-pad article-prose">
            <?= require __DIR__ . "/includes/partials/home-guide.$lang.php" ?>
        </div>
    </section>

    <!-- ─────────────── FAQ ─────────────── -->
    <section id="faq" aria-labelledby="faqTitle">
        <div class="section-head">
            <h2 id="faqTitle"><?= e(t('Frequently Asked Questions', $translations)) ?></h2>
            <p><?= e(t('FAQ Teaser Subtitle', $translations)) ?></p>
        </div>
        <div class="faq-list">
            <?php foreach ($faqs as $i => $f): ?>
            <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
                <summary class="faq-q"><span class="num"><?= e($numLocale((string)($i + 1))) ?></span> <span><?= e($f['q']) ?></span> <?= icon('chevron') ?></summary>
                <div class="faq-a"><?= e($f['a']) ?></div>
            </details>
            <?php endforeach; ?>
        </div>
        <div class="section-more">
            <a class="btn" href="<?= e($paths['faq']) ?>"><?= icon('help') ?> <?= e(t('View All FAQ', $translations)) ?></a>
        </div>
    </section>

    <!-- ─────────────── BLOG TEASER ─────────────── -->
    <section aria-labelledby="blogTitle">
        <div class="section-head">
            <h2 id="blogTitle"><?= e(t('All Articles', $translations)) ?></h2>
            <p><?= e(t('Blog Intro', $translations)) ?></p>
        </div>
        <div class="blog-grid">
            <?php foreach ($blogTeaserSlugs as $s): $a = $blogArticles[$s]; ?>
            <a class="blog-card" href="<?= e($paths['blog'] . '/' . $s) ?>">
                <?php if (!empty($a['section'])): ?><span class="blog-card-section"><?= e($a['section']) ?></span><?php endif; ?>
                <h3 class="blog-card-title"><?= e($a['title']) ?></h3>
                <p class="blog-card-excerpt"><?= e($a['excerpt']) ?></p>
                <span class="blog-card-link"><?= e(t('Read Article', $translations)) ?> <?= icon('arrow') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="section-more">
            <a class="btn" href="<?= e($paths['blog']) ?>"><?= icon('book') ?> <?= e(t('All Articles', $translations)) ?></a>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script>
window.APP_LANG = <?= json_encode($lang) ?>;
window.APP_I18N = <?= json_encode($jsI18n, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.APP_MAP = <?= json_encode($mapCfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="/assets/js/site.js?v=<?= e($assetVer) ?>" defer></script>
</body>
</html>
