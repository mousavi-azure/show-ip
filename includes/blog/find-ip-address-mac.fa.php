<?php
declare(strict_types=1);
return <<<'HTML'
<p>مک هم مثل هر کامپیوتر دیگری دو نوع آدرس IP دارد: <strong>آی‌پی محلی</strong> که داخل شبکه خانه یا محل کار شما را مشخص می‌کند و <strong>آی‌پی عمومی</strong> که وب‌سایت‌ها می‌بینند. آی‌پی محلی را در System Settings یا Terminal و آی‌پی عمومی را با هر مرورگری پیدا می‌کنید. این مقاله هر دو را برای نسخه‌های جدید و قدیمی macOS نشان می‌دهد، دستورهای Terminal را توضیح می‌دهد و مشکلات رایج را حل می‌کند: آدرس <code>169.254</code>، تغییر مداوم آی‌پی یا آی‌پی عمومی که به نظر مال شما نیست.</p>

<h2>آی‌پی محلی در برابر آی‌پی عمومی</h2>
<table>
<thead><tr><th></th><th>آی‌پی محلی</th><th>آی‌پی عمومی</th></tr></thead>
<tbody>
<tr><td>نمونه</td><td><code>192.168.1.12</code></td><td><code>203.0.113.42</code></td></tr>
<tr><td>چه کسی می‌بیند</td><td>فقط شبکه خودتان</td><td>کل اینترنت</td></tr>
<tr><td>چه کسی می‌دهد</td><td>مودم/روتر شما</td><td>ارائه‌دهنده اینترنت</td></tr>
<tr><td>از کجا پیدا کنیم</td><td>System Settings یا Terminal</td><td>سایتی مثل Show-IP.ir</td></tr>
</tbody>
</table>
<p>این فرق عمدی است: مودم بین این دو ترجمه می‌کند، همان‌طور که در <a href="/blog/private-vs-public-ip">آی‌پی خصوصی و عمومی</a> آمده است.</p>

<h2>پیدا کردن آی‌پی عمومی</h2>
<p><a href="/">صفحه اصلی Show-IP.ir</a> را در Safari، Chrome یا هر مرورگر دیگر باز کنید. آی‌پی عمومی، کشور، شهر، ISP و بررسی امنیتی اتصالی که همین حالا استفاده می‌کنید نشان داده می‌شود. در Terminal همین سایت فقط خود آدرس را برمی‌گرداند:</p>
<pre><code>curl show-ip.ir</code></pre>

<h2>پیدا کردن آی‌پی محلی در System Settings</h2>
<h3>macOS Ventura (نسخه ۱۳) و جدیدتر</h3>
<ol>
<li>منوی اپل ← <strong>System Settings</strong> ← <strong>Wi-Fi</strong> (یا <strong>Ethernet</strong>) را باز کنید.</li>
<li>کنار شبکه‌ای که به آن وصل هستید روی <strong>Details…</strong> بزنید.</li>
<li>تب <strong>TCP/IP</strong> را باز کنید. <strong>IP address</strong> آی‌پی محلی شماست و <strong>Router</strong> همان گیت‌وی.</li>
</ol>
<h3>macOS Monterey (نسخه ۱۲) و قدیمی‌تر</h3>
<ol>
<li>منوی اپل ← <strong>System Preferences</strong> ← <strong>Network</strong>.</li>
<li>Wi-Fi یا Ethernet را در سمت چپ انتخاب کنید؛ آدرس IP سمت راست نوشته شده است.</li>
<li>برای آدرس مودم و ساب‌نت‌ماسک روی <strong>Advanced…</strong> ← <strong>TCP/IP</strong> بزنید.</li>
</ol>
<p>میانبر در بسیاری از نسخه‌ها: کلید <code>Option</code> را نگه دارید و روی آیکون وای‌فای در نوار منو کلیک کنید؛ آدرس IP و Router را فهرست می‌کند.</p>

<h2>پیدا کردن آی‌پی محلی در Terminal</h2>
<p>Terminal را باز کنید (از Spotlight عبارت «Terminal») و یکی از این دستورها را بزنید:</p>
<pre><code>ipconfig getifaddr en0              # local IP of en0 (Wi-Fi on most MacBooks)
networksetup -getinfo Wi-Fi         # IP, subnet mask, router and MAC for Wi-Fi
ifconfig | grep "inet "             # every IPv4 address on the Mac
route -n get default                # gateway and the interface that uses it</code></pre>
<p>نام اینترفیس مهم است. روی بیشتر مک‌بوک‌ها وای‌فای <code>en0</code> است، اما در Mac mini یا iMac اغلب پورت سیمی <code>en0</code> و وای‌فای <code>en1</code> است. اگر <code>ipconfig getifaddr en0</code> چیزی چاپ نکرد، <code>en1</code> را امتحان کنید یا با <code>networksetup -listallhardwareports</code> همه پورت‌ها را ببینید (دنبال «Hardware Port: Wi-Fi» و خط «Device:» زیر آن بگردید).</p>
<table>
<thead><tr><th>خروجی <code>ifconfig</code></th><th>چیست</th></tr></thead>
<tbody>
<tr><td><code>lo0</code> — <code>127.0.0.1</code></td><td>loopback؛ آدرس شبکه شما نیست</td></tr>
<tr><td><code>en0</code> / <code>en1</code></td><td>وای‌فای و اترنت</td></tr>
<tr><td><code>utun…</code></td><td>تونل‌های VPN و سیستم</td></tr>
<tr><td><code>bridge…</code>، <code>awdl0</code></td><td>پل‌های مجازی و AirDrop؛ نادیده بگیرید</td></tr>
</tbody>
</table>

<h2>رفع مشکلات رایج</h2>
<h3>آی‌پی با 169.254 شروع می‌شود</h3>
<p>این آدرسی است که مک خودش به خودش داده: از مودم آدرس خواسته و جوابی نگرفته، پس فقط محلی کار می‌کند و اینترنت ندارد. وای‌فای را خاموش و روشن کنید، مودم را ری‌استارت کنید، سپس در <strong>Details… ← TCP/IP</strong> روی <strong>Renew DHCP Lease</strong> بزنید. هنوز نشد؟ مطمئن شوید DHCP مودم روشن است (<a href="/blog/router-login-192-168-1-1">راهنمای ورود به مودم</a>).</p>
<h3>آی‌پی مدام عوض می‌شود</h3>
<p>در macOSهای جدید، هر شبکه وای‌فای گزینه‌ای به نام <strong>Private Wi-Fi address</strong> دارد (Fixed، Rotating یا Off). وقتی آدرس سخت‌افزاری عوض شود، مودم آن را دستگاه جدید می‌بیند و ممکن است آی‌پی محلی تازه بدهد. تنظیم آن روی <em>Fixed</em> برای شبکه خانه، یا ساختن رزرو DHCP برای مک در مودم، آدرس را پایدار نگه می‌دارد. رابطه این دو در <a href="/blog/ip-address-vs-mac-address">آی‌پی و مک آدرس</a> آمده است. اگر آی‌پی <em>عمومی</em> عوض می‌شود، <a href="/blog/static-vs-dynamic-ip">آی‌پی ثابت و متغیر</a> را ببینید.</p>
<h3>آی‌پی عمومی در Safari عجیب است</h3>
<p>اگر iCloud+ دارید و <strong>Private Relay</strong> روشن است، Safari ترافیکش را از رله اپل می‌فرستد؛ پس سایت‌ها — از جمله Show-IP.ir — به‌جای آدرس و موقعیت واقعی شما یک آدرس رله و موقعیت تقریبی می‌بینند. Chrome یا Terminal ممکن است به همین دلیل آدرس دیگری نشان دهند. VPN هم همین اثر را دارد (<a href="/blog/how-vpn-changes-your-ip">VPN چطور آی‌پی را عوض می‌کند</a>).</p>

<h2>سؤال‌های پرتکرار</h2>
<h3>چرا آی‌پی مک من با آدرس Show-IP.ir فرق دارد؟</h3>
<p>چون یکی خصوصی و مخصوص شبکه شماست و دیگری تنها آدرس عمومی است که مودم بین همه دستگاه‌ها به اشتراک می‌گذارد. این انتظار می‌رود.</p>
<h3>بدون وای‌فای هم می‌شود آی‌پی را دید؟</h3>
<p>آی‌پی محلی به‌محض داشتن هر لینک شبکه (اترنت، هات‌اسپات) وجود دارد. بدون اتصال، نه آی‌پی قابل‌استفاده‌ای هست و نه آدرس عمومی.</p>
<h3>اصلاً به Terminal نیاز دارم؟</h3>
<p>نه. System Settings و مرورگر برای کار روزمره کافی‌اند. Terminal برای اسکریپت، جلسه‌های ریموت و بررسی سریع به کار می‌آید.</p>

<h2>نکات کلیدی</h2>
<ul>
<li>آی‌پی عمومی: <a href="/">Show-IP.ir</a> را باز کنید یا <code>curl show-ip.ir</code> بزنید.</li>
<li>آی‌پی محلی: System Settings ← Wi-Fi/Ethernet ← Details… ← TCP/IP، یا <code>ipconfig getifaddr en0</code>.</li>
<li>اگر <code>en0</code> چیزی چاپ نکرد، <code>en1</code> را امتحان کنید یا <code>networksetup -listallhardwareports</code> را بزنید.</li>
<li>169.254.x.x یعنی جواب DHCP نیامده: اجاره را تمدید کنید یا مودم را ری‌استارت کنید.</li>
<li>Private Relay یا VPN می‌تواند آی‌پی عمومی را با اتصال واقعی شما متفاوت کند.</li>
</ul>
HTML;
