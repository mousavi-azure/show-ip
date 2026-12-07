<?php
declare(strict_types=1);
return <<<'HTML'
<p>آدرس <code>example.com</code> را می‌نویسید، Enter می‌زنید و صفحه باز می‌شود. اما کامپیوترها بر اساس نام مسیریابی نمی‌کنند؛ آن‌ها از <a href="/blog/what-is-an-ip-address">آدرس IP</a> استفاده می‌کنند. سیستمی که بی‌صدا و روزی هزاران بار نام را به آدرس ترجمه می‌کند، <strong>DNS</strong> (سیستم نام دامنه) است. وقتی DNS کند، خراب یا فیلتر باشد، حتی با اینکه اتصال شما سالم است، به نظر می‌رسد «اینترنت قطع است». در این مقاله می‌خوانید DNS چطور کار می‌کند، چه DNSهای عمومی‌ای وجود دارند و چطور DNS خود را تغییر دهید.</p>

<h2>DNS چه کار می‌کند؟</h2>
<p>DNS دفترچه تلفن اینترنت است. نامی قابل‌فهم برای انسان مثل <code>example.com</code> را به آدرس عددی واقعی سرور مثل <code>203.0.113.10</code> (یک آدرس IPv4 از محدوده رزروشده برای مستندات) یا یک آدرس IPv6 تبدیل می‌کند. بدون آن باید برای هر سایت یک عدد حفظ می‌کردید — و آن عدد هم وقتی سایت هاست خود را عوض کند تغییر می‌کند.</p>

<h2>جستجوی DNS مرحله‌به‌مرحله</h2>
<ol>
<li><strong>کش مرورگر.</strong> مرورگر اول چک می‌کند جواب را از قبل می‌داند یا نه.</li>
<li><strong>کش سیستم‌عامل.</strong> اگر نداند، از سیستم‌عامل می‌پرسد که کش خودش را دارد.</li>
<li><strong>ریزالور بازگشتی (Recursive Resolver).</strong> هنوز نامعلوم؟ درخواست به سرور DNS تنظیم‌شده روی دستگاه می‌رود — معمولاً DNS اپراتور یا یک DNS عمومی مثل <code>8.8.8.8</code>.</li>
<li><strong>سرور ریشه (Root).</strong> اگر ریزالور هم نداند، از سرور ریشه می‌پرسد و به سرورهای دامنه سطح بالای مناسب (<code>.com</code>، <code>.ir</code> و ...) هدایت می‌شود.</li>
<li><strong>سرور TLD.</strong> سرور TLD به نیم‌سرورهای مرجع (Authoritative) خود دامنه اشاره می‌کند.</li>
<li><strong>سرور مرجع.</strong> جواب نهایی را می‌دهد: آدرس IP.</li>
<li><strong>کش شدن.</strong> هر مرحله پاسخ را به مدت چند ثانیه به نام <em>TTL</em> (زمان زندگی) نگه می‌دارد تا دفعه بعد جستجو تقریباً لحظه‌ای باشد.</li>
</ol>

<h2>انواع رکورد DNS</h2>
<table>
<thead><tr><th>رکورد</th><th>چه چیزی را نگه می‌دارد</th></tr></thead>
<tbody>
<tr><td><code>A</code></td><td>آدرس IPv4 یک نام</td></tr>
<tr><td><code>AAAA</code></td><td>آدرس IPv6 یک نام</td></tr>
<tr><td><code>CNAME</code></td><td>نام مستعار؛ یک نام را به نام دیگری اشاره می‌دهد</td></tr>
<tr><td><code>MX</code></td><td>سرورهای ایمیلی که ایمیل دامنه را دریافت می‌کنند</td></tr>
<tr><td><code>TXT</code></td><td>متن آزاد؛ برای تأیید مالکیت دامنه و امنیت ایمیل (SPF، DKIM)</td></tr>
<tr><td><code>NS</code></td><td>نیم‌سرورهای مرجع دامنه</td></tr>
</tbody>
</table>

<h2>چرا انتخاب سرور DNS مهم است؟</h2>
<ul>
<li><strong>سرعت.</strong> ریزالور کند یا شلوغ شروع هر بارگذاری صفحه را عقب می‌اندازد، حتی اگر خود دانلود سریع باشد. <a href="/blog/reduce-ping-online-games">کاهش پینگ و لگ</a> را هم ببینید.</li>
<li><strong>پایداری.</strong> اگر DNS اپراتور خراب شود، سایت‌ها باز نمی‌شوند در حالی که اتصال برقرار است. عوض کردن ریزالور اغلب فوراً مشکل را حل می‌کند.</li>
<li><strong>حریم خصوصی.</strong> ریزالور هر دامنه‌ای را که جستجو می‌کنید می‌بیند. DNS سنتی رمزنگاری ندارد؛ <strong>DNS over HTTPS (DoH)</strong> و <strong>DNS over TLS (DoT)</strong> این درخواست‌ها را رمزنگاری می‌کنند تا شبکه نتواند آن‌ها را بخواند.</li>
<li><strong>فیلتر.</strong> بعضی ریزالورها دامنه‌های مخرب یا نامناسب را مسدود می‌کنند؛ بعضی شبکه‌ها هم در پاسخ‌های DNS دخالت می‌کنند. در دسترس بودن و رفتار هر ریزالور از کشوری به کشور دیگر فرق دارد.</li>
</ul>

<h2>DNSهای عمومی محبوب</h2>
<table>
<thead><tr><th>سرویس</th><th>آدرس‌های IPv4</th><th>نام میزبان Private DNS</th></tr></thead>
<tbody>
<tr><td>Google Public DNS</td><td><code>8.8.8.8</code>، <code>8.8.4.4</code></td><td><code>dns.google</code></td></tr>
<tr><td>Cloudflare</td><td><code>1.1.1.1</code>، <code>1.0.0.1</code></td><td><code>one.one.one.one</code></td></tr>
<tr><td>Quad9 (مسدودکننده دامنه‌های مخرب شناخته‌شده)</td><td><code>9.9.9.9</code>، <code>149.112.112.112</code></td><td><code>dns.quad9.net</code></td></tr>
<tr><td>OpenDNS</td><td><code>208.67.222.222</code>، <code>208.67.220.220</code></td><td>—</td></tr>
</tbody>
</table>
<p>اینکه کدام سریع‌تر است به محل شما و اپراتورتان بستگی دارد؛ بهتر است دو سه تا را امتحان کنید و مقایسه کنید.</p>

<h2>چطور DNS را تغییر دهیم؟</h2>
<h3>ویندوز ۱۱</h3>
<p>Settings ← Network &amp; internet ← Wi-Fi (یا Ethernet) ← Properties شبکه‌تان ← بخش <em>DNS server assignment</em> ← Edit ← Manual ← IPv4 را روشن کنید و DNS اصلی و جایگزین را وارد کنید.</p>
<h3>اندروید ۹ به بالا</h3>
<p>Settings ← Network &amp; internet ← <em>Private DNS</em> ← گزینه «Private DNS provider hostname» و نام میزبانی مثل <code>dns.google</code> را وارد کنید. (نام منوها بین برندها کمی فرق دارد.)</p>
<h3>آیفون</h3>
<p>Settings ← Wi-Fi ← روی علامت <em>(i)</em> کنار شبکه بزنید ← Configure DNS ← Manual ← آدرس سرورها را اضافه کنید.</p>
<h3>روی مودم</h3>
<p>تغییر DNS در تنظیمات مودم (<a href="/blog/router-login-192-168-1-1">راهنمای ورود به مودم</a>) آن را یک‌جا برای همه دستگاه‌های شبکه اعمال می‌کند.</p>

<h2>دستورهای کاربردی DNS</h2>
<pre><code>nslookup example.com          # ask your resolver for an address (Windows/macOS/Linux)
ipconfig /all                 # Windows: shows which DNS servers you use
ipconfig /flushdns            # Windows: clear the DNS cache
resolvectl flush-caches       # Linux (systemd-resolved): clear the cache
sudo dscacheutil -flushcache; sudo killall -HUP mDNSResponder    # macOS: clear the cache</code></pre>

<h2>خطاهای رایج DNS</h2>
<ul>
<li><strong><code>DNS_PROBE_FINISHED_NXDOMAIN</code> یا «server IP address could not be found»:</strong> نام تبدیل نشده است — غلط املایی، دامنه منقضی‌شده یا ریزالور خراب. یک DNS دیگر امتحان کنید.</li>
<li><strong>بعضی سایت‌ها باز می‌شوند و بعضی نه:</strong> اغلب کش قدیمی است؛ طبق دستورهای بالا آن را پاک کنید.</li>
<li><strong>هیچ سایتی باز نمی‌شود ولی پینگ <code>8.8.8.8</code> جواب می‌دهد:</strong> اتصال سالم است و مشکل از DNS است. <a href="/blog/ping-and-traceroute-guide">راهنمای ping و tracert</a> نشان می‌دهد چطور این دو را از هم جدا کنید.</li>
</ul>

<h2>نکات کلیدی</h2>
<ul>
<li>DNS نام دامنه را به آدرس IP تبدیل می‌کند و برای سریع ماندن پاسخ‌ها را کش می‌کند.</li>
<li>ریزالور شما روی سرعت، پایداری و حریم خصوصی اثر دارد و روی هر دستگاه یا در مودم به‌راحتی قابل تغییر است.</li>
<li>DoH و DoT درخواست‌های DNS را رمزنگاری می‌کنند؛ DNS معمولی برای شبکه قابل خواندن است.</li>
<li>اگر سایت‌ها باز نمی‌شوند ولی مستقیم به یک آدرس IP می‌رسید، اول به DNS مشکوک شوید.</li>
</ul>
HTML;
