<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/icons.php';

$lang = resolveLang();
$translations = require __DIR__ . "/includes/i18n.$lang.php";
$L = static fn(string $fa, string $en): string => $lang === 'en' ? $en : $fa;

$heading = $L('درباره Show-IP.ir و حریم خصوصی', 'About Show-IP.ir and privacy');
$pageTitle = $heading;
$pageDescription = $L('Show-IP.ir چیست، چه داده‌ای پردازش می‌کند و چطور با سازنده آن تماس بگیرید.', 'What Show-IP.ir is, which data it processes and how to contact its author.');
$pathFa = '/about';
$pathEn = '/en/about';
$jsonLd = [['@type' => 'AboutPage', 'name' => $heading, 'url' => APP_URL . ($lang === 'en' ? $pathEn : $pathFa)]];

include __DIR__ . '/includes/partials/page-head.php';
?>
<body>
<?php
$navActive = '';
$altLangPath = $lang === 'en' ? $pathFa : $pathEn;
include __DIR__ . '/includes/partials/header.php';
?>
<main class="container" id="main">
    <div class="hero tool-hero"><h1 class="hero-title"><?= e($heading) ?></h1></div>
    <section class="card"><div class="card-pad article-prose">
        <h2><?= e($L('این سایت چیست؟', 'What is this site?')) ?></h2>
        <p><?= e($L('Show-IP.ir آی‌پی عمومی شما و ابزارهای ساده شبکه را رایگان و بدون ثبت‌نام ارائه می‌کند.', 'Show-IP.ir shows your public IP and offers simple network tools, free and without sign-up.')) ?></p>
        <h2><?= e($L('اطلاعات از کجا می‌آید و چقدر دقیق است؟', 'Where does the data come from, and how accurate is it?')) ?></h2>
        <p><?= e($L('آدرس IP مستقیماً از اتصال شما خوانده می‌شود. کشور، شهر، اپراتور و ASN از پایگاه‌داده ipdata.co و، در صورت در دسترس نبودن آن، از یک پایگاه‌داده داخلی کشورها می‌آید. کشور معمولاً درست است، اما شهر می‌تواند اشتباه باشد، به‌خصوص در اینترنت موبایل.', 'Your IP is read directly from the connection. Country, city, ISP and ASN come from the ipdata.co database, with a built-in country database as a fallback. The country is usually right; the city can be wrong, especially on mobile networks.')) ?></p>
        <p><?= e($L('نقشه ایران روی همین سرور است و مرز استان‌ها از geoBoundaries (بر پایه OpenStreetMap) گرفته شده است.', 'The Iran map is hosted on this site; province borders come from geoBoundaries, derived from OpenStreetMap.')) ?></p>
        <h2><?= e($L('چه داده‌ای پردازش می‌شود؟', 'Which data is processed?')) ?></h2>
        <ul>
            <li><?= e($L('آی‌پی شما (یا آی‌پی‌ای که استعلام می‌کنید) برای یافتن اطلاعات مکانی به سرویس ipdata.co فرستاده می‌شود و نتیجه مدت کوتاهی روی سرور کش می‌شود.', 'Your IP (or the one you look up) is sent to ipdata.co to get location data, and the result is cached on the server for a short time.')) ?></li>
            <li><?= e($L('برای جلوگیری از سوءاستفاده، تعداد درخواست‌ها با یک شناسه هش‌شده از آی‌پی شمارش می‌شود.', 'To prevent abuse, requests are counted against a hash of your IP.')) ?></li>
            <li><?= e($L('استعلام‌های WHOIS و بلک‌لیست به سرورهای همان سرویس‌ها ارسال می‌شوند.', 'WHOIS and blacklist queries are sent to the servers of those services.')) ?></li>
            <li><?= e($L('موقعیت دقیق (GPS) فقط در مرورگر شما استفاده می‌شود. تست پینگ و WebRTC مرورگر شما را به سرویس‌های دیگر وصل می‌کند.', 'Precise (GPS) location stays in your browser. The ping and WebRTC tests connect your browser to third-party services.')) ?></li>
            <li><?= e($L('آمار بازدید بدون کوکی و بدون ذخیره آی‌پی ثبت می‌شود: یک شناسه هش‌شده که هر ماه تغییر می‌کند.', 'Visits are counted without cookies and without storing your IP: only a hash that changes every month.')) ?></li>
        </ul>
        <h2><?= e($L('سازنده و تماس', 'Author and contact')) ?></h2>
        <p><a href="<?= e(APP_AUTHOR_URL) ?>" target="_blank" rel="noopener author"><?= e(APP_AUTHOR) ?></a></p>
    </div></section>
</main>
<?php include __DIR__ . '/includes/partials/footer.php'; ?>
<script src="/assets/js/site.js?v=<?= e($assetVer) ?>" defer></script>
</body>
</html>
