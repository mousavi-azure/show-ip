<?php
declare(strict_types=1);
/**
 * Homepage explainer (Persian): crawlable text that answers the head queries
 * («آی‌پی من چیست»، «بررسی آی‌پی») and links into the blog clusters.
 * Returns an HTML string, like includes/blog/*.php.
 */
return <<<'HTML'
<h2>این صفحه درباره آی‌پی شما چه چیزهایی نشان می‌دهد؟</h2>
<p>Show-IP.ir <strong>آدرس IP عمومی</strong> اتصال شما را که در اینترنت دیده می‌شود نشان می‌دهد و اطلاعات عمومی مربوط به آن را جستجو می‌کند. معنی هر بخش از نتیجه:</p>
<ul>
<li><strong>آدرس IP</strong> — عددی که هر وب‌سایت هنگام اتصال شما می‌بیند. اگر با این مفهوم تازه آشنا شده‌اید <a href="/blog/what-is-an-ip-address">آدرس IP چیست؟</a> و <a href="/blog/ipv4-vs-ipv6">تفاوت IPv4 و IPv6</a> را بخوانید.</li>
<li><strong>کشور، استان و شهر</strong> — از پایگاه‌داده‌های IP تخمین زده می‌شود، نه GPS؛ پس ممکن است یک شهر یا بیشتر اختلاف داشته باشد. <a href="/blog/ip-geolocation-accuracy">چرا نقشه آی‌پی گاهی اشتباه است؟</a> و <a href="/blog/can-ip-reveal-your-location">آیا آی‌پی مکان واقعی شما را لو می‌دهد؟</a></li>
<li><strong>ISP و ASN</strong> — شرکت و شبکه‌ای که اتصال شما را می‌دهد؛ <a href="/blog/what-is-asn">ASN چیست؟</a></li>
<li><strong>منطقه زمانی، واحد پول، زبان و کد تلفن</strong> — اطلاعات منطقه‌ای مرتبط با کشور تشخیص‌داده‌شده.</li>
<li><strong>وضعیت امنیتی</strong> — اینکه آدرس شبیه VPN، پروکسی، خروجی Tor یا دیتاسنتر هست یا نه. <a href="/blog/proxy-vs-vpn-vs-tor">تفاوت پروکسی، VPN و Tor</a> را ببینید و یاد بگیرید <a href="/blog/check-ip-blacklist">بلک‌لیست بودن آی‌پی را چطور بررسی کنید</a>.</li>
</ul>

<h2>چرا این آی‌پی با آی‌پی تنظیمات مودم یا گوشی فرق دارد؟</h2>
<p>گوشی یا لپ‌تاپ شما یک آدرس <em>خصوصی</em> مثل <code>192.168.1.20</code> دارد که فقط داخل شبکه خانگی معنی دارد (<a href="/blog/private-vs-public-ip">آی‌پی خصوصی و عمومی</a>). آدرس بالا آدرس <em>عمومی</em> است که اینترنت می‌بیند. اگر آدرس WAN مودم شما هم با آن فرق داشته باشد، احتمالاً اپراتور یک آدرس را بین چند مشترک تقسیم کرده است — به این کار <a href="/blog/what-is-cgnat">CGNAT</a> می‌گویند و خیلی از موقعیت‌های اشتباه و مشکلات پورت فورواردینگ را توضیح می‌دهد. برای دیدن تنظیمات مودم، <a href="/blog/router-login-192-168-1-1">راهنمای ورود به مودم</a> را ببینید.</p>

<h2>با این اطلاعات چه کارهایی می‌شود کرد؟</h2>
<ul>
<li><strong>مطمئن شدن از کار کردن VPN</strong> — آی‌پی، کشور و ISP باید هر سه عوض شوند. <a href="/blog/check-vpn-ip-dns-webrtc-leak">تست نشت VPN</a> را انجام دهید.</li>
<li><strong>گرفتن آدرس جدید</strong> — <a href="/blog/how-to-change-your-ip-address">۷ روش تغییر آی‌پی</a>، یا اگر آدرسی می‌خواهید که هرگز عوض نشود <a href="/blog/get-static-ip-iran">آی‌پی ثابت بگیرید</a>.</li>
<li><strong>دسترسی به دوربین یا سرور از بیرون</strong> — با <a href="/blog/what-is-port-forwarding">پورت فورواردینگ</a> شروع کنید.</li>
<li><strong>عیب‌یابی اینترنت کند</strong> — از <a href="/blog/ping-and-traceroute-guide">ping و tracert</a> استفاده کنید، <a href="/blog/what-is-dns">DNS</a> را بررسی کنید یا <a href="/blog/reduce-ping-online-games">پینگ بازی را کم کنید</a>.</li>
<li><strong>طراحی یا بررسی شبکه</strong> — از محاسبه‌گر زیرشبکه پایین همین صفحه استفاده کنید و <a href="/blog/subnet-mask-cidr-explained">ساب‌نت مسک و CIDR</a> را بخوانید.</li>
</ul>
HTML;
