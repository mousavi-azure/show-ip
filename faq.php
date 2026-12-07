<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/icons.php';

$lang = resolveLang();
$htmlLang = $lang === 'en' ? 'en' : 'fa-IR';
$htmlDir = $lang === 'en' ? 'ltr' : 'rtl';

/** @var array<string,string> $translations */
$translations = require __DIR__ . "/includes/i18n.$lang.php";
/** @var array<int,array{q:string,a:string}> $faqs */
$faqs = require __DIR__ . "/includes/faq.$lang.php";
/** @var array<string,array{title:string,description:string,excerpt:string,date:string}> $blogArticles */
$blogArticles = require __DIR__ . "/includes/blog-meta.$lang.php";
$relatedFaqSlugs = [
    'what-is-an-ip-address', 'private-vs-public-ip', 'what-is-cgnat',
    'how-to-change-your-ip-address', 'how-vpn-changes-your-ip', 'check-vpn-ip-dns-webrtc-leak',
];

$pageTitle = t('FAQ Meta Title', $translations) . ' | ' . APP_NAME;
$pageDescription = t('FAQ Meta Description', $translations);

$urlFa = APP_URL . '/faq';
$urlEn = APP_URL . '/en/faq';
$canonicalUrl = $lang === 'en' ? $urlEn : $urlFa;
$homeUrl = $lang === 'en' ? APP_URL . '/en' : APP_URL . '/';
$ogImage = APP_URL . ($lang === 'en' ? '/assets/img/og-image-en.png' : '/assets/img/og-image.png');
?><!DOCTYPE html>
<html lang="<?= e($htmlLang) ?>" dir="<?= e($htmlDir) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/includes/partials/theme-init.php'; ?>
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e(APP_AUTHOR) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#4f46e5">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="fa-IR">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="fa">
    <link rel="alternate" href="<?= e($urlEn) ?>" hreflang="en">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="x-default">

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
    <link rel="preload" href="/assets/fonts/Vazirmatn-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/Vazirmatn-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= e((string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'))) ?>">

    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => t('Home', $translations), 'item' => $homeUrl],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => t('Frequently Asked Questions', $translations), 'item' => $canonicalUrl],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'inLanguage' => $htmlLang,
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

<body>

<?php
$navActive = 'faq';
$altLangPath = $lang === 'en' ? '/faq' : '/en/faq';
include __DIR__ . '/includes/partials/header.php';
?>

<main class="container" id="main">

    <div class="hero">
        <span class="hero-eyebrow"><?= icon('list') ?> <?= e(t('Guide', $translations)) ?></span>
        <h1 class="hero-title"><?= e(t('Frequently Asked Questions', $translations)) ?></h1>
        <p class="hero-subtitle"><?= e($pageDescription) ?></p>
    </div>

    <section aria-label="<?= e(t('FAQ Section Aria', $translations)) ?>">
        <div class="faq-list">
            <?php foreach ($faqs as $i => $f): ?>
            <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
                <summary class="faq-q"><span class="num"><?= $i + 1 ?>.</span> <span><?= e($f['q']) ?></span> <?= icon('chevron') ?></summary>
                <div class="faq-a"><?= e($f['a']) ?></div>
            </details>
            <?php endforeach; ?>
        </div>

        <div class="section-head">
            <a class="btn btn-primary" href="<?= e($homeUrl) ?>"><?= icon('globe') ?> <?= e(t('Back To Home CTA', $translations)) ?></a>
        </div>
    </section>

    <section class="section-head-left" aria-label="<?= e(t('Related Articles', $translations)) ?>">
        <h2 class="related-heading"><?= icon('list') ?> <?= e(t('Related Articles', $translations)) ?></h2>
        <div class="blog-grid">
            <?php $blogBase = $lang === 'en' ? '/en/blog' : '/blog'; ?>
            <?php foreach ($relatedFaqSlugs as $s): $a = $blogArticles[$s]; ?>
            <a class="blog-card" href="<?= e($blogBase . '/' . $s) ?>">
                <h3 class="blog-card-title"><?= e($a['title']) ?></h3>
                <p class="blog-card-excerpt"><?= e($a['excerpt']) ?></p>
                <span class="blog-card-link"><?= e(t('Read Article', $translations)) ?> <?= icon('external') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </section>


</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/site.js?v=<?= e((string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'))) ?>" defer></script>
</body>
</html>
