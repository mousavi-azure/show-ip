<?php
declare(strict_types=1);
/**
 * Shared site footer (also a sitewide internal-link block to the guides that
 * answer the site's highest-demand searches). Expects: $lang, $translations.
 *
 * @var string $lang
 * @var array<string,string> $translations
 */
$_p = langPaths($lang);
$_meta = blogMeta($lang);
$_popular = ['router-login-192-168-1-1', 'whats-my-ip-iran', 'get-static-ip-iran', 'how-to-change-your-ip-address', 'check-vpn-ip-dns-webrtc-leak', 'can-ip-reveal-your-location'];
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a class="brand" href="<?= e($_p['home']) ?>">
                    <img src="/assets/img/logo.svg" width="36" height="36" alt="" loading="lazy">
                    <span class="brand-title"><?= e(APP_NAME) ?></span>
                </a>
                <p><?= e(t('Footer About', $translations)) ?></p>
            </div>
            <nav class="footer-col" aria-label="<?= e(t('Footer Tools', $translations)) ?>">
                <h2><?= e(t('Footer Tools', $translations)) ?></h2>
                <ul>
                    <li><a href="<?= e($_p['home']) ?>"><?= e(t('Show My IP Nav', $translations)) ?></a></li>
                    <?php foreach (require __DIR__ . '/../tools-meta.php' as $_slug => $_tool): ?>
                    <li><a href="<?= e($_p['tools'] . '/' . $_slug) ?>"><?= e($_tool['name'][$lang === 'en' ? 1 : 0]) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= e($_p['faq']) ?>"><?= e(t('Frequently Asked Questions', $translations)) ?></a></li>
                    <li><a href="<?= e($_p['about']) ?>"><?= $lang === 'en' ? 'About &amp; privacy' : 'درباره و حریم خصوصی' ?></a></li>
                </ul>
            </nav>
            <nav class="footer-col footer-col-wide" aria-label="<?= e(t('Footer Guides', $translations)) ?>">
                <h2><?= e(t('Footer Guides', $translations)) ?></h2>
                <ul>
                    <?php foreach ($_popular as $_s): if (!isset($_meta[$_s])) { continue; } ?>
                    <li><a href="<?= e($_p['blog'] . '/' . $_s) ?>"><?= e($_meta[$_s]['title']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a class="footer-all" href="<?= e($_p['blog']) ?>"><?= e(t('All Articles', $translations)) ?> ←</a></li>
                </ul>
            </nav>
        </div>
        <div class="footer-bottom">
            <p class="footer-credit">
                <?= e(t('Footer Credit Prefix', $translations)) ?> <?= icon('heart') ?> <?= e(t('Footer Credit Suffix', $translations)) ?>
                <a href="<?= e(APP_AUTHOR_URL) ?>" target="_blank" rel="noopener"><?= e(APP_AUTHOR) ?></a>
            </p>
            <p class="footer-meta">© <?= date('Y') ?> <a href="<?= e($_p['home']) ?>"><?= e(APP_NAME) ?></a> — <?= e(t('All Rights Reserved', $translations)) ?>
                · <a href="<?= e($_p['feed']) ?>">RSS</a> · <span class="footer-version">v<?= e(APP_VERSION) ?></span></p>
        </div>
    </div>
</footer>
