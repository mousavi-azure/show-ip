<?php
declare(strict_types=1);
/**
 * CGNAT test: compares the router's WAN address (typed by the visitor) with the
 * public address this site sees. Runs entirely in the browser (site.js); the
 * typed address is never sent anywhere. Expects $lang.
 *
 * @var string $lang
 */
$_en = $lang === 'en';
?>
<form class="cgnat-check" data-public="<?= e(getClientIp()) ?>" novalidate>
    <label class="form-label" for="wanIp"><?= e($_en ? 'Are you behind CGNAT? Enter your router\'s WAN IP' : 'پشت CGNAT هستید؟ آی‌پی WAN مودم را وارد کنید') ?></label>
    <div class="tool-row">
        <input type="text" class="form-control" id="wanIp" dir="ltr" placeholder="100.72.15.3" autocomplete="off" inputmode="decimal">
        <button type="submit" class="btn btn-primary"><?= e($_en ? 'Check' : 'بررسی') ?></button>
    </div>
    <p class="muted"><?= e($_en
        ? 'Find it on the router\'s Status or WAN page. Turn your VPN off first. Your public IP:'
        : 'آن را در صفحه Status یا WAN مودم ببینید. اول VPN را خاموش کنید. آی‌پی عمومی شما:') ?> <span class="code-chip"><?= e(getClientIp()) ?></span></p>
    <div class="cgnat-result" aria-live="polite"></div>
    <noscript><p class="alert alert-warning"><?= e($_en ? 'Enable JavaScript to use this test.' : 'برای این تست جاوااسکریپت را فعال کنید.') ?></p></noscript>
</form>
