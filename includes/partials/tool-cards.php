<?php
declare(strict_types=1);
/**
 * Grid of tool cards. Expects $lang; optional $skipTool (slug to leave out).
 *
 * @var string $lang
 */
$_tools = require __DIR__ . '/../tools-meta.php';
$_i = $lang === 'en' ? 1 : 0;
$_base = langPaths($lang)['tools'];
?>
<div class="tool-grid">
    <?php foreach ($_tools as $_slug => $_t): if (($skipTool ?? '') === $_slug) { continue; } ?>
    <a class="tool-link" href="<?= e($_base . '/' . $_slug) ?>">
        <span class="tool-link-icon"><?= icon($_t['icon']) ?></span>
        <span class="tool-link-text">
            <span class="tool-link-name"><?= e($_t['name'][$_i]) ?></span>
            <span class="tool-link-desc"><?= e($_t['short'][$_i]) ?></span>
        </span>
    </a>
    <?php endforeach; ?>
</div>
