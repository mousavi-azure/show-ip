<?php
declare(strict_types=1);
/**
 * Shared site header. Expects: $lang, $translations, and optionally
 * $altLangPath (same page in the other language), $navActive ('home'|'blog'|'faq').
 *
 * @var string $lang
 * @var array<string,string> $translations
 */
require_once __DIR__ . '/../stats-lib.php';
recordVisit();

$_p = langPaths($lang);
$_active = $navActive ?? '';
$_alt = $altLangPath ?? ($lang === 'en' ? '/' : '/en');
$_nav = [
    ['home', $_p['home'], t('Nav IP', $translations), 'globe'],
    ['tools', $_p['tools'], t('Nav Tools', $translations), 'calculator'],
    ['blog', $_p['blog'], t('Blog', $translations), 'book'],
    ['faq', $_p['faq'], t('Nav FAQ', $translations), 'help'],
];
?>
<a class="skip-link" href="#main"><?= e(t('Skip To Content', $translations)) ?></a>
<header class="site-header">
    <div class="container header-bar">
        <a class="brand" href="<?= e($_p['home']) ?>">
            <img src="/assets/img/logo.svg" width="40" height="40" alt="<?= e(sprintf(t('Logo Alt', $translations), APP_NAME)) ?>">
            <span class="brand-text">
                <span class="brand-title"><?= e(APP_NAME) ?></span>
                <span class="brand-subtitle"><?= e(t('Brand Subtitle', $translations)) ?></span>
            </span>
        </a>
        <nav class="main-nav" aria-label="<?= e(t('Main Navigation', $translations)) ?>">
            <?php foreach ($_nav as [$_k, $_href, $_label, $_ic]): ?>
            <a class="nav-link<?= $_active === $_k ? ' is-active' : '' ?>" href="<?= e($_href) ?>"<?= $_active === $_k ? ' aria-current="page"' : '' ?>><?= icon($_ic) ?><span><?= e($_label) ?></span></a>
            <?php endforeach; ?>
        </nav>
        <div class="header-tools">
            <?php if ($lang === 'en'): ?>
                <a class="lang-switch" href="<?= e($_alt) ?>" hreflang="fa-IR" lang="fa" dir="rtl">فارسی</a>
            <?php else: ?>
                <a class="lang-switch" href="<?= e($_alt) ?>" hreflang="en" lang="en" dir="ltr">English</a>
            <?php endif; ?>
            <button type="button" class="theme-toggle" id="themeToggle" title="<?= e(t('Toggle theme', $translations)) ?>" aria-label="<?= e(t('Toggle theme', $translations)) ?>">
                <?= icon('moon', 'ic ic-moon') ?><?= icon('sun', 'ic ic-sun') ?>
            </button>
        </div>
    </div>
</header>
