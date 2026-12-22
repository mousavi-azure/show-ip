<?php
declare(strict_types=1);

/** /tools (hub) and /tools/{slug} (one page per tool), in both languages. */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/icons.php';

$lang = resolveLang();
$i = $lang === 'en' ? 1 : 0;
/** @var array<string,string> $translations */
$translations = require __DIR__ . "/includes/i18n.$lang.php";
$tools = require __DIR__ . '/includes/tools-meta.php';
$paths = langPaths($lang);
$L = static fn(string $fa, string $en): string => $lang === 'en' ? $en : $fa;

// Same fallback as resolveBlogSlug(): read the path if the rewrite rule did not set ?tool=.
$slug = strtolower((string)($_GET['tool'] ?? ''));
if ($slug === '' && preg_match('#/tools/([a-z0-9-]+)/?$#', (string)parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), $m)) {
    $slug = $m[1];
}
$tool = $tools[$slug] ?? null;
$notFound = $slug !== '' && $tool === null;
if ($notFound) {
    http_response_code(404);
}

$hubName = $L('ابزارهای شبکه', 'Network tools');
$suffix = $tool !== null ? '/' . $slug : '';
$pathFa = '/tools' . $suffix;
$pathEn = '/en/tools' . $suffix;
$heading = $tool !== null ? $tool['name'][$i] : $hubName;
$pageTitle = $tool !== null ? $tool['title'][$i] : $L('ابزارهای آنلاین آی‌پی و شبکه', 'Free Online IP and Network Tools');
$pageDescription = $tool !== null ? $tool['description'][$i]
    : $L('استعلام آی‌پی، آدرس ورود به مودم، محاسبه ساب‌نت، تست پورت و پینگ، بررسی بلک‌لیست، DNS و WHOIS — رایگان.', 'IP lookup, router addresses, subnet calculator, port and ping tests, blacklist check, DNS and WHOIS. Free.');
if (mb_strlen($pageTitle) + mb_strlen(APP_NAME) + 3 <= 65) {
    $pageTitle .= ' | ' . APP_NAME;
}

$crumbs = [[$L('خانه', 'Home'), $paths['home']], [$hubName, $paths['tools']]];
if ($tool !== null) {
    $crumbs[] = [$heading, $paths['tools'] . '/' . $slug];
}
$jsonLd = [['@type' => 'BreadcrumbList', 'itemListElement' => array_map(static fn($c, $n) => [
    '@type' => 'ListItem', 'position' => $n + 1, 'name' => $c[0], 'item' => APP_URL . $c[1],
], $crumbs, array_keys($crumbs))]];
if ($tool !== null) {
    $jsonLd[] = [
        '@type' => 'WebApplication', 'name' => $heading, 'url' => APP_URL . $paths['tools'] . '/' . $slug,
        'applicationCategory' => 'UtilityApplication', 'operatingSystem' => 'Web',
        'description' => $pageDescription, 'inLanguage' => $lang === 'en' ? 'en' : 'fa-IR',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'IRR'],
    ];
}

include __DIR__ . '/includes/partials/page-head.php';
?>
<body>
<?php
$navActive = 'tools';
$altLangPath = $lang === 'en' ? $pathFa : $pathEn;
include __DIR__ . '/includes/partials/header.php';
?>
<main class="container" id="main">
    <nav class="article-breadcrumb" aria-label="breadcrumb">
        <?php foreach ($crumbs as $n => [$name, $href]): ?>
            <?php if ($n > 0): ?><span>/</span><?php endif; ?>
            <a href="<?= e($href) ?>"><?= e($name) ?></a>
        <?php endforeach; ?>
    </nav>

<?php if ($notFound): ?>
    <div class="hero"><h1 class="hero-title"><?= e(t('Page Not Found', $translations)) ?></h1></div>
    <?php include __DIR__ . '/includes/partials/tool-cards.php'; ?>

<?php elseif ($tool === null): ?>
    <div class="hero tool-hero">
        <h1 class="hero-title"><?= e($heading) ?></h1>
        <p class="hero-subtitle"><?= e($pageDescription) ?></p>
    </div>
    <?php include __DIR__ . '/includes/partials/tool-cards.php'; ?>

<?php else: ?>
    <div class="hero tool-hero">
        <h1 class="hero-title"><?= e($heading) ?></h1>
        <p class="hero-subtitle"><?= e($pageDescription) ?></p>
    </div>

    <section class="card tool-panel" data-tool="<?= e($slug) ?>"<?= $slug === 'webrtc-leak' ? ' data-ip="' . e(getClientIp()) . '"' : '' ?>>
        <div class="card-pad">
        <?php if ($slug === 'subnet-calculator'): ?>
            <form id="ipCalcForm" novalidate>
                <div class="form-row">
                    <div>
                        <label for="ipAddress" class="form-label"><?= e(t('IP Address', $translations)) ?></label>
                        <input type="text" class="form-control" id="ipAddress" dir="ltr" placeholder="192.168.1.10" autocomplete="off" inputmode="decimal">
                    </div>
                    <div>
                        <label for="subnet" class="form-label"><?= e(t('Subnet Mask or CIDR', $translations)) ?></label>
                        <input type="text" class="form-control" id="subnet" dir="ltr" placeholder="/24  |  255.255.255.0" autocomplete="off">
                    </div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary btn-lg"><?= icon('zap') ?> <?= e(t('Calculate', $translations)) ?></button></div>
            </form>
            <div id="ipCalcResult" class="calc-result" aria-live="polite"></div>

        <?php elseif ($slug === 'cgnat-test'): include __DIR__ . '/includes/partials/cgnat-check.php'; ?>

        <?php elseif ($slug === 'router-finder'): $brands = require __DIR__ . '/includes/router-brands.php'; ?>
            <label for="brandFilter" class="form-label"><?= e($L('جستجوی برند', 'Filter by brand')) ?></label>
            <input type="search" class="form-control" id="brandFilter" dir="auto" autocomplete="off" placeholder="TP-Link">
            <div class="table-scroll">
                <table class="data-table stack-mobile" id="brandTable">
                    <thead><tr>
                        <th><?= e($L('برند', 'Brand')) ?></th>
                        <th><?= e($L('آدرس تنظیمات', 'Admin address')) ?></th>
                        <th><?= e($L('نام کاربری / رمز رایج', 'Common login')) ?></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($brands as [$en, $fa, $addresses, $user, $pass]): ?>
                        <tr data-search="<?= e(mb_strtolower("$en $fa")) ?>">
                            <th scope="row"><?= e($lang === 'en' ? $en : "$fa ($en)") ?></th>
                            <td data-label="<?= e($L('آدرس', 'Address')) ?>"><?php foreach ($addresses as $a): ?><a class="code-chip" href="http://<?= e($a) ?>" target="_blank" rel="nofollow noopener"><?= e($a) ?></a> <?php endforeach; ?></td>
                            <td data-label="<?= e($L('ورود', 'Login')) ?>"><?php if ($user === null): ?><?= e($L('روی برچسب دستگاه', 'On the device label')) ?><?php else: ?><span class="mono"><?= e($user) ?> / <?= e($pass === '' ? $L('(خالی)', '(blank)') : $pass) ?></span><?php endif; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="muted"><?= e($L('مقادیر اولیه به مدل و نسخه فریمور بستگی دارد؛ همیشه اول برچسب دستگاه را ببینید. بعد از ورود، رمز را عوض کنید.', 'Factory values depend on model and firmware, so check the label first. Change the password after signing in.')) ?></p>

        <?php else: ?>
            <form id="toolForm" novalidate>
                <?php if (isset($tool['field'])): ?>
                    <label for="toolInput" class="form-label"><?= e($tool['field'][$i]) ?></label>
                <?php endif; ?>
                <div class="tool-row">
                    <?php if (isset($tool['field'])): ?>
                    <input type="text" class="form-control" id="toolInput" dir="ltr" placeholder="<?= e($tool['placeholder']) ?>" autocomplete="off" autocapitalize="off" spellcheck="false"<?= $slug === 'port-checker' ? ' inputmode="numeric"' : '' ?>>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary btn-lg"><?= icon('zap') ?> <?= e($tool['button'][$i]) ?></button>
                </div>
                <?php if ($slug === 'port-checker'): ?>
                    <p class="muted"><?= e($L('آی‌پی شما:', 'Your IP:')) ?> <span class="code-chip"><?= e(getClientIp()) ?></span></p>
                    <div class="preset-row">
                        <?php foreach ([80 => 'HTTP', 443 => 'HTTPS', 8080 => 'Camera/Web', 554 => 'RTSP', 3389 => 'RDP', 22 => 'SSH', 25565 => 'Minecraft'] as $port => $label): ?>
                        <button type="button" class="btn preset" data-value="<?= $port ?>"><span class="mono"><?= $port ?></span> <?= e($label) ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <noscript><p class="alert alert-warning"><?= e($L('برای استفاده از این ابزار جاوااسکریپت را فعال کنید.', 'Enable JavaScript to use this tool.')) ?></p></noscript>
            </form>
            <div id="toolResult" class="calc-result" aria-live="polite"></div>
        <?php endif; ?>
        </div>
    </section>

    <section class="card"><div class="card-pad article-prose"><?= $tool['body'][$i] ?></div></section>

    <section class="section-head-left">
        <h2 class="related-heading"><?= icon('calculator') ?> <?= e($L('ابزارهای دیگر', 'More tools')) ?></h2>
        <?php $skipTool = $slug; include __DIR__ . '/includes/partials/tool-cards.php'; ?>
    </section>
<?php endif; ?>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<?php
$jsI18n = [];
foreach (['IP Copied', 'Copied', 'Calc Missing Fields', 'Calc Generic Error', 'Calc Invalid Response', 'Calc Network Address',
          'Calc Broadcast Address', 'Calc First Usable', 'Calc Last Usable', 'Calc Subnet Mask', 'Calc CIDR',
          'Calc Total Addresses', 'Calc Usable Hosts', 'Calc Host Bits', 'Calculating'] as $k) {
    $jsI18n[$k] = t($k, $translations);
}
?>
<script>
window.APP_LANG = <?= json_encode($lang) ?>;
window.APP_I18N = <?= json_encode($jsI18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
</script>
<script src="/assets/js/site.js?v=<?= e($assetVer) ?>" defer></script>
<script src="/assets/js/tools.js?v=<?= e($assetVer) ?>" defer></script>
</body>
</html>
