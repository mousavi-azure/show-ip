<?php
declare(strict_types=1);
/**
 * <head> for the tool and about pages. Expects: $lang, $translations,
 * $pageTitle, $pageDescription, $pathFa, $pathEn, $jsonLd (array), $notFound.
 */
$_urlFa = APP_URL . $pathFa;
$_urlEn = APP_URL . $pathEn;
$_canonical = $lang === 'en' ? $_urlEn : $_urlFa;
$_og = APP_URL . ($lang === 'en' ? '/assets/img/og-image-en.png' : '/assets/img/og-image.png');
$assetVer = (string)max(array_map(
    static fn(string $f): int => (int)@filemtime(__DIR__ . '/../../assets/' . $f),
    ['css/site.css', 'js/site.js', 'js/tools.js']
));
?><!DOCTYPE html>
<html lang="<?= $lang === 'en' ? 'en' : 'fa-IR' ?>" dir="<?= $lang === 'en' ? 'ltr' : 'rtl' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/theme-init.php'; ?>
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="<?= !empty($notFound) ? 'noindex, follow' : 'index, follow, max-image-preview:large' ?>">
    <meta name="theme-color" content="#4f46e5">
    <link rel="canonical" href="<?= e($_canonical) ?>">
    <link rel="alternate" href="<?= e($_urlFa) ?>" hreflang="fa-IR">
    <link rel="alternate" href="<?= e($_urlFa) ?>" hreflang="fa">
    <link rel="alternate" href="<?= e($_urlEn) ?>" hreflang="en">
    <link rel="alternate" href="<?= e($_urlFa) ?>" hreflang="x-default">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= $lang === 'en' ? 'en_US' : 'fa_IR' ?>">
    <meta property="og:site_name" content="<?= e(APP_NAME) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($_canonical) ?>">
    <meta property="og:image" content="<?= e($_og) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="preload" href="/assets/fonts/Vazirmatn-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/Vazirmatn-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= e($assetVer) ?>">
    <script type="application/ld+json">
    <?= json_encode(['@context' => 'https://schema.org', '@graph' => $jsonLd], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
    </script>
</head>
