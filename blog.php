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
/** @var array<string,array{title:string,description:string,excerpt:string,date:string}> $articles */
$articles = require __DIR__ . "/includes/blog-meta.$lang.php";

$slugsInOrder = array_keys($articles);
$slug = resolveBlogSlug();
$article = ($slug !== null && isset($articles[$slug])) ? $articles[$slug] : null;

$blogUrlFa = APP_URL . '/blog';
$blogUrlEn = APP_URL . '/en/blog';
$blogUrl = $lang === 'en' ? $blogUrlEn : $blogUrlFa;
$homeUrl = $lang === 'en' ? APP_URL . '/en' : APP_URL . '/';
$ogImage = APP_URL . ($lang === 'en' ? '/assets/img/og-image-en.png' : '/assets/img/og-image.png');

$notFound = ($slug !== null && $article === null);
if ($notFound) {
    http_response_code(404);
}

if ($article !== null) {
    // Brand suffix only while the whole title still fits a search-result line
    // (~65 chars); a longer title keeps its full wording instead of being cut off.
    $pageTitle = $article['title'];
    if (mb_strlen($pageTitle) + mb_strlen(APP_NAME) + 3 <= 65) {
        $pageTitle .= ' | ' . APP_NAME;
    }
    $pageDescription = $article['description'];
    $urlFa = APP_URL . '/blog/' . $slug;
    $urlEn = APP_URL . '/en/blog/' . $slug;
    $articlePublished = $article['date'];
    $articleModified = $article['modified'] ?? $article['date'];
    $articleKeywords = $article['keywords'] ?? '';
    $articleSection = $article['section'] ?? t('Blog', $translations);
} else {
    $pageTitle = t('Blog Meta Title', $translations) . ' | ' . APP_NAME;
    $pageDescription = t('Blog Meta Description', $translations);
    $urlFa = $blogUrlFa;
    $urlEn = $blogUrlEn;
}
$canonicalUrl = $lang === 'en' ? $urlEn : $urlFa;

$bodyHtml = null;
$toc = [];
$readMinutes = 0;
if ($article !== null) {
    $bodyHtml = require __DIR__ . "/includes/blog/$slug.$lang.php";
    // <h2> ids + table of contents (jump links), and a reading-time estimate.
    [$bodyHtml, $toc] = addHeadingAnchors((string)$bodyHtml);
    $readMinutes = readingMinutes($bodyHtml, $lang);
}

// Up to 3 related articles: the article's hand-picked cluster first, then its section.
$relatedSlugs = ($slug !== null && $article !== null) ? relatedArticleSlugs($articles, $slug, 3) : [];
?><!DOCTYPE html>
<html lang="<?= e($htmlLang) ?>" dir="<?= e($htmlDir) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/includes/partials/theme-init.php'; ?>
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e(APP_AUTHOR) ?>">
    <?php if ($article !== null && $articleKeywords !== ''): ?>
    <meta name="keywords" content="<?= e($articleKeywords) ?>">
    <?php endif; ?>
    <meta name="robots" content="<?= $notFound ? 'noindex, follow' : 'index, follow, max-image-preview:large' ?>">
    <meta name="theme-color" content="#4f46e5">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="fa-IR">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="fa">
    <link rel="alternate" href="<?= e($urlEn) ?>" hreflang="en">
    <link rel="alternate" href="<?= e($urlFa) ?>" hreflang="x-default">
    <link rel="alternate" type="application/rss+xml" title="<?= e(APP_NAME) ?> Blog" href="<?= e(APP_URL . ($lang === 'en' ? '/en/feed' : '/feed')) ?>">

    <meta property="og:type" content="<?= $article !== null ? 'article' : 'website' ?>">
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
    <?php if ($article !== null): ?>
    <meta property="article:published_time" content="<?= e($articlePublished) ?>">
    <meta property="article:modified_time" content="<?= e($articleModified) ?>">
    <meta property="article:author" content="<?= e(APP_AUTHOR) ?>">
    <meta property="article:section" content="<?= e($articleSection) ?>">
    <?php if ($articleKeywords !== ''): foreach (array_map('trim', explode(',', $articleKeywords)) as $tag): ?>
    <meta property="article:tag" content="<?= e($tag) ?>">
    <?php endforeach; endif; ?>
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="preload" href="/assets/fonts/Vazirmatn-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/Vazirmatn-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= e((string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'))) ?>">

    <?php if (!$notFound): ?>
    <script type="application/ld+json">
    <?php
    $breadcrumbItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => t('Home', $translations), 'item' => $homeUrl],
        ['@type' => 'ListItem', 'position' => 2, 'name' => t('Blog', $translations), 'item' => $blogUrl],
    ];
    if ($article !== null) {
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $article['title'], 'item' => $canonicalUrl];
    }
    $graph = [
        ['@type' => 'BreadcrumbList', 'itemListElement' => $breadcrumbItems],
    ];
    if ($article !== null) {
        $wordCount = countWords((string)$bodyHtml) ?: null;
        $articleNode = [
            '@type' => 'Article',
            'headline' => $article['title'],
            'description' => $article['description'],
            'datePublished' => $articlePublished,
            'dateModified' => $articleModified,
            'inLanguage' => $htmlLang,
            'url' => $canonicalUrl,
            'articleSection' => $articleSection,
            'author' => ['@type' => 'Person', 'name' => APP_AUTHOR, 'url' => APP_AUTHOR_URL],
            'publisher' => [
                '@type' => 'Organization',
                'name' => APP_NAME,
                'url' => APP_URL,
                'logo' => ['@type' => 'ImageObject', 'url' => APP_URL . '/assets/img/logo.svg'],
            ],
            'image' => ['@type' => 'ImageObject', 'url' => $ogImage, 'width' => 1200, 'height' => 630],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonicalUrl],
            'isAccessibleForFree' => true,
            'timeRequired' => 'PT' . $readMinutes . 'M',
        ];
        if ($articleKeywords !== '') {
            $articleNode['keywords'] = $articleKeywords;
        }
        if ($wordCount) {
            $articleNode['wordCount'] = $wordCount;
        }
        $graph[] = $articleNode;

        // HowTo rich result for step-by-step guides that opt in via a `howto` key.
        if (!empty($article['howto']) && is_array($article['howto'])) {
            $graph[] = [
                '@type' => 'HowTo',
                'name' => $article['howto']['name'] ?? $article['title'],
                'description' => $article['description'],
                'inLanguage' => $htmlLang,
                'totalTime' => $article['howto']['totalTime'] ?? 'PT3M',
                'step' => array_map(static fn($s, $i) => [
                    '@type' => 'HowToStep',
                    'position' => $i + 1,
                    'name' => $s['name'],
                    'text' => $s['text'],
                    'url' => $canonicalUrl . '#step-' . ($i + 1),
                ], $article['howto']['steps'], array_keys($article['howto']['steps'])),
            ];
        }
    } else {
        $listItems = [];
        $pos = 0;
        foreach ($articles as $s => $a) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => ++$pos,
                'url' => $blogUrl . '/' . $s,
                'name' => $a['title'],
            ];
        }
        $graph[] = [
            '@type' => 'CollectionPage',
            'name' => t('Blog Meta Title', $translations),
            'description' => $pageDescription,
            'url' => $canonicalUrl,
            'inLanguage' => $htmlLang,
            'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($listItems), 'itemListElement' => $listItems],
        ];
    }
    echo json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    ?>
    </script>
    <?php endif; ?>
</head>

<body>

<?php
$navActive = 'blog';
$altLangPath = $slug !== null && $article !== null ? (($lang === 'en' ? '' : '/en') . '/blog/' . $slug) : ($lang === 'en' ? '/blog' : '/en/blog');
include __DIR__ . '/includes/partials/header.php';
?>

<main class="container" id="main">

    <?php if ($notFound): ?>

        <div class="hero">
            <span class="hero-eyebrow"><?= icon('list') ?> <?= e(t('Blog', $translations)) ?></span>
            <h1 class="hero-title"><?= e(t('Article Not Found', $translations)) ?></h1>
            <p class="hero-subtitle"><?= e(t('Article Not Found Body', $translations)) ?></p>
        </div>
        <div class="section-head">
            <a class="btn btn-primary" href="<?= e($blogUrl) ?>"><?= icon('list') ?> <?= e(t('Back to Articles', $translations)) ?></a>
        </div>

    <?php elseif ($article !== null): ?>

        <nav class="article-breadcrumb" aria-label="breadcrumb">
            <a href="<?= e($homeUrl) ?>"><?= e(t('Home', $translations)) ?></a>
            <span>/</span>
            <a href="<?= e($blogUrl) ?>"><?= e(t('Blog', $translations)) ?></a>
        </nav>

        <div class="hero article-hero">
            <h1 class="hero-title"><?= e($article['title']) ?></h1>
            <p class="article-meta">
                <span><?= icon('clock') ?> <?= e(t('Published', $translations)) ?>:
                    <time datetime="<?= e($articlePublished) ?>"><?= e(displayDate($articlePublished, $lang)) ?></time></span>
                <?php if ($articleModified !== $articlePublished): ?>
                <span><?= e(t('Updated', $translations)) ?>:
                    <time datetime="<?= e($articleModified) ?>"><?= e(displayDate($articleModified, $lang)) ?></time></span>
                <?php endif; ?>
                <span><?= icon('user') ?> <?= e(t('By Author', $translations)) ?>
                    <a href="<?= e(APP_AUTHOR_URL) ?>" target="_blank" rel="noopener author"><?= e(APP_AUTHOR) ?></a></span>
                <span><?= e(sprintf(t('Reading Time', $translations), $lang === 'fa' ? faDigits((string)$readMinutes) : (string)$readMinutes)) ?></span>
            </p>
        </div>

        <article class="card article-card">
            <div class="card-body article-prose">
                <?php if (count($toc) >= 3): ?>
                <nav class="article-toc" aria-label="<?= e(t('Table of Contents', $translations)) ?>">
                    <div class="article-toc-title"><?= icon('list') ?> <?= e(t('Table of Contents', $translations)) ?></div>
                    <ol>
                        <?php foreach ($toc as $item): ?>
                        <li><a href="#<?= e($item['id']) ?>"><?= e($item['text']) ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                </nav>
                <?php endif; ?>
                <?= $bodyHtml ?>
            </div>
        </article>

        <?php
        $toolMap = [
            'router-login-192-168-1-1' => ['router-finder', 'port-checker'], 'what-is-cgnat' => ['cgnat-test', 'port-checker'],
            'get-static-ip-iran' => ['cgnat-test', 'port-checker'], 'what-is-port-forwarding' => ['port-checker', 'cgnat-test'],
            'subnet-mask-cidr-explained' => ['subnet-calculator'], 'private-vs-public-ip' => ['subnet-calculator', 'cgnat-test'],
            'what-is-dns' => ['dns-lookup', 'whois'], 'check-vpn-ip-dns-webrtc-leak' => ['webrtc-leak', 'ip-lookup'],
            'how-vpn-changes-your-ip' => ['webrtc-leak', 'ip-lookup'], 'how-to-hide-your-ip' => ['webrtc-leak', 'ip-lookup'],
            'check-ip-blacklist' => ['blacklist-check'], 'what-is-asn' => ['whois', 'ip-lookup'],
            'ping-and-traceroute-guide' => ['ping-test', 'dns-lookup'], 'reduce-ping-online-games' => ['ping-test'],
        ];
        $toolsMeta = require __DIR__ . '/includes/tools-meta.php';
        $li = $lang === 'en' ? 1 : 0;
        ?>
        <nav class="card" aria-label="<?= $lang === 'en' ? 'Related tools' : 'ابزارهای مرتبط' ?>">
            <div class="card-pad preset-row">
                <strong><?= $lang === 'en' ? 'Related tools:' : 'ابزارهای مرتبط:' ?></strong>
                <?php foreach ($toolMap[$slug] ?? ['ip-lookup'] as $ts): ?>
                <a class="btn" href="<?= e(langPaths($lang)['tools'] . '/' . $ts) ?>"><?= e($toolsMeta[$ts]['name'][$li]) ?></a>
                <?php endforeach; ?>
            </div>
        </nav>

        <div class="card cta-card">
            <div class="card-body cta-card-body">
                <div class="cta-icon"><?= icon('network') ?></div>
                <div>
                    <div class="cta-title"><?= e(APP_NAME) ?></div>
                    <div class="cta-text"><?= e(t('Home Meta Description', $translations)) ?></div>
                </div>
                <a class="btn btn-primary" href="<?= e($homeUrl) ?>"><?= icon('zap') ?> <?= e(t('Try The Tool', $translations)) ?></a>
            </div>
        </div>

        <?php if (!empty($relatedSlugs)): ?>
        <section class="section-head-left" aria-label="<?= e(t('Related Articles', $translations)) ?>">
            <h2 class="related-heading"><?= icon('list') ?> <?= e(t('Related Articles', $translations)) ?></h2>
            <div class="blog-grid">
                <?php foreach ($relatedSlugs as $rs): $ra = $articles[$rs]; ?>
                <a class="blog-card" href="<?= e($blogUrl . '/' . $rs) ?>">
                    <h3 class="blog-card-title"><?= e($ra['title']) ?></h3>
                    <p class="blog-card-excerpt"><?= e($ra['excerpt']) ?></p>
                    <span class="blog-card-link"><?= e(t('Read Article', $translations)) ?> <?= icon('external') ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <div class="section-head">
            <a class="btn" href="<?= e($blogUrl) ?>"><?= icon('list') ?> <?= e(t('Back to Articles', $translations)) ?></a>
        </div>

    <?php else: ?>

        <div class="hero">
            <span class="hero-eyebrow"><?= icon('list') ?> <?= e(APP_NAME) ?></span>
            <h1 class="hero-title"><?= e(t('All Articles', $translations)) ?></h1>
            <p class="hero-subtitle"><?= e(t('Blog Intro', $translations)) ?></p>
        </div>

        <div class="blog-grid">
            <?php foreach ($articles as $s => $a): ?>
            <a class="blog-card" href="<?= e($blogUrl . '/' . $s) ?>">
                <?php if (!empty($a['section'])): ?><span class="blog-card-section"><?= e($a['section']) ?></span><?php endif; ?>
                <h2 class="blog-card-title"><?= e($a['title']) ?></h2>
                <p class="blog-card-excerpt"><?= e($a['excerpt']) ?></p>
                <time class="blog-card-date" datetime="<?= e($a['modified'] ?? $a['date']) ?>"><?= e(displayDate($a['modified'] ?? $a['date'], $lang)) ?></time>
                <span class="blog-card-link"><?= e(t('Read Article', $translations)) ?> <?= icon('external') ?></span>
            </a>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>


</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/site.js?v=<?= e((string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'))) ?>" defer></script>
</body>
</html>
