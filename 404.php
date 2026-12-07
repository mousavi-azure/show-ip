<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/icons.php';

http_response_code(404);

$lang = resolveLang();
$htmlLang = $lang === 'en' ? 'en' : 'fa-IR';
$htmlDir = $lang === 'en' ? 'ltr' : 'rtl';

/** @var array<string,string> $translations */
$translations = require __DIR__ . "/includes/i18n.$lang.php";

$homeUrl = $lang === 'en' ? APP_URL . '/en' : APP_URL . '/';
$blogUrl = $lang === 'en' ? APP_URL . '/en/blog' : APP_URL . '/blog';
$faqUrl  = $lang === 'en' ? APP_URL . '/en/faq' : APP_URL . '/faq';

$pageTitle = t('Page Not Found', $translations) . ' | ' . APP_NAME;
?><!DOCTYPE html>
<html lang="<?= e($htmlLang) ?>" dir="<?= e($htmlDir) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/includes/partials/theme-init.php'; ?>
    <title><?= e($pageTitle) ?></title>
    <meta name="robots" content="noindex, follow">
    <meta name="theme-color" content="#4f46e5">
    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= e((string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'))) ?>">
</head>

<body>

<?php
$navActive = '';
$altLangPath = $lang === 'en' ? '/' : '/en';
include __DIR__ . '/includes/partials/header.php';
?>

<main class="container" id="main">

    <div class="hero">
        <span class="hero-eyebrow"><?= icon('alert') ?> 404</span>
        <h1 class="hero-title"><?= e(t('Page Not Found', $translations)) ?></h1>
        <p class="hero-subtitle"><?= e(t('Page Not Found Body', $translations)) ?></p>
    </div>

    <div class="section-head">
        <a class="btn btn-primary" href="<?= e($homeUrl) ?>"><?= icon('globe') ?> <?= e(t('Back To Home CTA', $translations)) ?></a>
        <a class="btn" href="<?= e($blogUrl) ?>"><?= icon('list') ?> <?= e(t('Blog', $translations)) ?></a>
        <a class="btn" href="<?= e($faqUrl) ?>"><?= icon('list') ?> <?= e(t('Frequently Asked Questions', $translations)) ?></a>
    </div>


</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/site.js?v=<?= e((string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'))) ?>" defer></script>
</body>
</html>
