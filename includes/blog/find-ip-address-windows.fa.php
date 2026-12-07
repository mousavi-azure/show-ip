<?php
declare(strict_types=1);
return <<<'HTML'
<p>در ویندوز دو آدرس IP متفاوت وجود دارد که ممکن است سراغشان بروید: <strong>آی‌پی محلی</strong> که کامپیوتر شما داخل شبکه خانه یا محل کار دارد و <strong>آی‌پی عمومی</strong> که بقیه اینترنت می‌بیند. جای پیدا کردن این دو فرق دارد و قاطی کردنشان رایج‌ترین دلیلی است که یک راهنما «جواب نمی‌دهد». در این مقاله می‌بینید در ویندوز ۱۰ و ۱۱ چطور هر کدام را از Settings، Command Prompt و PowerShell پیدا کنید و مشکلات معمول مثل آدرس <code>169.254</code> یا تغییر مداوم آی‌پی را چطور حل کنید.</p>

<h2>آی‌پی محلی یا عمومی؛ کدام را لازم دارید؟</h2>
<table>
<thead><tr><th></th><th>آی‌پی محلی (خصوصی)</th><th>آی‌پی عمومی</th></tr></thead>
<tbody>
<tr><td>نمونه</td><td><code>192.168.1.5</code></td><td><code>203.0.113.42</code></td></tr>
<tr><td>چه کسی می‌دهد</td><td>مودم/روتر شما (DHCP)</td><td>ارائه‌دهنده اینترنت</td></tr>
<tr><td>چه کسی می‌بیند</td><td>دستگاه‌های داخل شبکه خودتان</td><td>همه سایت‌ها و سرورهایی که به آن‌ها وصل می‌شوید</td></tr>
<tr><td>از کجا پیدا کنیم</td><td>Settings ویندوز، دستور <code>ipconfig</code></td><td>یک ابزار آنلاین مثل Show-IP.ir</td></tr>
<tr><td>کجا لازم می‌شود</td><td>پرینتر، اشتراک فایل، ورود به مودم، پورت فوروارد</td><td>دسترسی از راه دور، سرور بازی، بررسی VPN</td></tr>
</tbody>
</table>
<p>اگر دوست دارید ریشه ماجرا را بدانید، <a href="/blog/private-vs-public-ip">آی‌پی خصوصی و عمومی</a> توضیح می‌دهد چرا یک شبکه هر دو را دارد.</p>

<h2>پیدا کردن آی‌پی عمومی</h2>
<p><a href="/">صفحه اصلی Show-IP.ir</a> را در هر مرورگری باز کنید. آی‌پی عمومی، کشور، شهر، ISP و وضعیت امنیتی اتصال بلافاصله نمایش داده می‌شود و چیزی نصب نمی‌کنید. Show-IP.ir همیشه آدرس اتصالی را نشان می‌دهد که همین الان با آن آنلاین هستید؛ دقیقاً چیزی که برای بررسی اینترنت خودتان یا یک VPN لازم دارید.</p>
<p>از ترمینال هم همین سایت فقط خود آدرس را به‌صورت متن ساده برمی‌گرداند:</p>
<pre><code>curl.exe show-ip.ir                  # Command Prompt or PowerShell
Invoke-RestMethod show-ip.ir/ip      # PowerShell</code></pre>
<p>در PowerShell حتماً <code>curl.exe</code> (با پسوند) بنویسید، چون <code>curl</code> بدون پسوند در آنجا نام مستعار یک دستور دیگر است.</p>

<h2>پیدا کردن آی‌پی محلی از Settings</h2>
<h3>ویندوز ۱۱</h3>
<ol>
<li><strong>Settings</strong> ← <strong>Network &amp; internet</strong> را باز کنید.</li>
<li>بسته به نوع اتصال، <strong>Wi-Fi</strong> یا <strong>Ethernet</strong> را انتخاب کنید.</li>
<li>وارد <strong>Properties</strong> شبکه متصل شوید (برای وای‌فای: <em>&lt;network name&gt; properties</em>).</li>
<li>به انتهای صفحه بروید: مقدار <strong>IPv4 address</strong> همان آی‌پی محلی شماست.</li>
</ol>
<h3>ویندوز ۱۰</h3>
<ol>
<li><strong>Settings</strong> ← <strong>Network &amp; Internet</strong> ← <strong>Wi-Fi</strong> (یا <strong>Ethernet</strong>) را باز کنید.</li>
<li>روی نام شبکه متصل کلیک کنید.</li>
<li>در بخش <strong>Properties</strong> مقدار <strong>IPv4 address</strong> را بخوانید.</li>
</ol>
<p>یک جای سریع دیگر: <strong>Task Manager</strong> (<code>Ctrl + Shift + Esc</code>) ← <strong>Performance</strong> ← <strong>Wi-Fi</strong> یا <strong>Ethernet</strong>؛ آدرس‌های IPv4 و IPv6 زیر نمودار نوشته شده‌اند.</p>

<h2>پیدا کردن آی‌پی محلی با خط فرمان</h2>
<p>کلیدهای <code>Win + R</code> را بزنید، <code>cmd</code> را بنویسید و Enter بزنید. سپس یکی از این دستورها را اجرا کنید:</p>
<pre><code>ipconfig                  # short summary of every adapter
ipconfig /all             # full detail: MAC address, DHCP server, lease times, DNS
Get-NetIPConfiguration    # PowerShell: IP, gateway and DNS per adapter
Get-NetIPAddress -AddressFamily IPv4    # PowerShell: every IPv4 address on the PC</code></pre>
<p>دو دستور اول در Command Prompt کار می‌کنند و دو دستور آخر به PowerShell نیاز دارند. خروجی <code>ipconfig</code> را این‌طور بخوانید:</p>
<table>
<thead><tr><th>خط خروجی</th><th>معنی</th></tr></thead>
<tbody>
<tr><td><strong>IPv4 Address</strong></td><td>آی‌پی محلی کامپیوتر شما روی همین آداپتور</td></tr>
<tr><td><strong>Subnet Mask</strong></td><td>اندازه شبکه محلی شما را مشخص می‌کند، مثلاً <code>255.255.255.0</code> (<a href="/blog/subnet-mask-cidr-explained">ساب‌نت‌ماسک و CIDR</a>)</td></tr>
<tr><td><strong>Default Gateway</strong></td><td>آدرس مودم/روتر شما؛ همان که برای باز کردن تنظیمات مودم تایپ می‌کنید (<a href="/blog/router-login-192-168-1-1">راهنمای ورود به مودم</a>)</td></tr>
<tr><td><strong>DHCP Server</strong> (در <code>/all</code>)</td><td>دستگاهی که این آدرس را به شما داده، معمولاً مودم</td></tr>
<tr><td><strong>Lease Obtained / Expires</strong></td><td>مدت اجاره آدرس تا زمان تمدید</td></tr>
</tbody>
</table>
<p>به آداپتور درست نگاه کنید: <em>Wireless LAN adapter Wi-Fi</em> یا <em>Ethernet adapter Ethernet</em> اتصال واقعی شماست. موردهایی مثل <em>vEthernet</em>، <em>VirtualBox</em> یا آداپتور VPN مجازی هستند و آدرس دیگری نشان می‌دهند.</p>

<h2>رفع مشکلات رایج</h2>
<h3>آی‌پی با 169.254 شروع می‌شود</h3>
<p>آدرسی مثل <code>169.254.23.7</code> یعنی ویندوز آدرس خواسته و کسی جواب نداده، پس خودش یک آدرس «لینک-لوکال» برداشته که فقط روی همان کابل یا وای‌فای کار می‌کند و اینترنت ندارد. به‌ترتیب امتحان کنید: مودم و کامپیوتر را ری‌استارت کنید، کابل یا وای‌فای را دوباره وصل کنید، بعد <code>ipconfig /release</code> و سپس <code>ipconfig /renew</code> را بزنید. اگر ادامه داشت، شاید DHCP مودم خاموش یا پر شده باشد؛ طبق <a href="/blog/router-login-192-168-1-1">راهنمای مودم</a> بررسی‌اش کنید.</p>
<h3>آی‌پی مدام عوض می‌شود</h3>
<p>آدرس محلی از یک «اجاره» DHCP می‌آید و ممکن است بعد از ری‌استارت عوض شود. دو چیز این را بیشتر می‌کند: گزینه <em>Random hardware addresses</em> در وای‌فای ویندوز (مک آدرس جدید برای مودم مثل یک دستگاه تازه است؛ <a href="/blog/ip-address-vs-mac-address">آی‌پی و مک آدرس</a>) و مدت اجاره کوتاه. برای داشتن یک آدرس ثابت، در مودم برای این کامپیوتر یک رزرو DHCP بسازید. اما اگر آی‌پی <em>عمومی</em> شما عوض می‌شود، این برای بیشتر ارائه‌دهنده‌ها عادی است؛ <a href="/blog/static-vs-dynamic-ip">آی‌پی ثابت و متغیر</a> را ببینید.</p>
<h3>اصلاً آدرس IPv4 نمی‌بینم</h3>
<p>ممکن است آداپتور اشتباهی را نگاه می‌کنید، آداپتور غیرفعال است یا عبارت «Media disconnected» آمده است. آداپتور را خاموش و روشن کنید یا <code>ipconfig /renew</code> بزنید. مشکل‌هایی که بعد از گرفتن آدرس پیش می‌آیند را با <a href="/blog/ping-and-traceroute-guide">راهنمای ping و traceroute</a> عیب‌یابی کنید.</p>

<h2>سؤال‌های پرتکرار</h2>
<h3>چرا آی‌پی محلی من با آی‌پی Show-IP.ir فرق دارد؟</h3>
<p>این‌ها دو لایه متفاوت‌اند. آی‌پی محلی فقط داخل شبکه شما وجود دارد، اما آدرس Show-IP.ir آی‌پی عمومی است که مودم بین همه دستگاه‌های خانه به اشتراک می‌گذارد. این کاملاً طبیعی است.</p>
<h3>بدون اینترنت هم می‌شود آی‌پی را دید؟</h3>
<p>آی‌پی محلی بله؛ <code>ipconfig</code> آفلاین هم کار می‌کند. آی‌پی عمومی به اتصال سالم نیاز دارد، چون از بیرون تعیین می‌شود.</p>
<h3>VPN آی‌پی محلی را عوض می‌کند؟</h3>
<p>نه. VPN آی‌پی عمومی را که سایت‌ها می‌بینند عوض می‌کند و یک آداپتور مجازی با آدرس خودش اضافه می‌کند؛ آداپتور وای‌فای همان آی‌پی محلی قبلی را نگه می‌دارد. <a href="/blog/how-vpn-changes-your-ip">VPN چطور آی‌پی را عوض می‌کند</a> را ببینید.</p>

<h2>نکات کلیدی</h2>
<ul>
<li>آی‌پی عمومی: <a href="/">Show-IP.ir</a> را باز کنید (یا <code>curl.exe show-ip.ir</code>). آی‌پی محلی: Settings ← Network &amp; internet یا <code>ipconfig</code>.</li>
<li>این دو همیشه با هم فرق دارند و این طبیعی است؛ مودم بین آن‌ها ترجمه می‌کند.</li>
<li>Default Gateway در <code>ipconfig</code> همان آدرس مودم شماست.</li>
<li>آدرس <code>169.254</code> یعنی DHCP جواب نداده: مودم را ری‌استارت کنید، بعد <code>ipconfig /release</code> و <code>/renew</code>.</li>
<li>برای آدرس محلی پایدار از رزرو DHCP و برای آدرس عمومی پایدار از <a href="/blog/get-static-ip-iran">گرفتن آی‌پی ثابت</a> کمک بگیرید.</li>
</ul>
HTML;
