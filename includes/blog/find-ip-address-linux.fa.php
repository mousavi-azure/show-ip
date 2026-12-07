<?php
declare(strict_types=1);
return <<<'HTML'
<p>در لینوکس معمولاً پشت ترمینال هستید و گاهی روی سروری که اصلاً صفحه‌نمایش ندارد، و سؤال «آی‌پی من چیست؟» دو جواب دارد: <strong>آی‌پی محلی</strong> که دستگاه شما داخل شبکه دارد و <strong>آی‌پی عمومی</strong> که اینترنت می‌بیند. این راهنما دستورهای هر دو را برای اوبونتو، دبیان، فدورا، آرچ و بقیه توزیع‌ها می‌دهد، نشان می‌دهد خروجی را چطور بخوانید و می‌گوید وقتی آدرس نیست، اشتباه است یا مدام عوض می‌شود چه باید کرد.</p>

<h2>پیدا کردن آی‌پی عمومی</h2>
<p>اگر دسکتاپ دارید، <a href="/">صفحه اصلی Show-IP.ir</a> را در مرورگر باز کنید. روی سرور بدون رابط گرافیکی یا داخل SSH، همین سایت به درخواست خط فرمان فقط خود آدرس را برمی‌گرداند:</p>
<pre><code>curl show-ip.ir
curl show-ip.ir/ip
wget -qO- show-ip.ir</code></pre>
<p>وقتی روی یک سرور اجرا شود، آدرس عمومی <em>خود سرور</em> را می‌دهد که معمولاً همان چیزی است که می‌خواهید. اگر به VPN، پروکسی یا تونل وصل باشید، آدرس نقطه خروج همان را نشان می‌دهد؛ برای همین یک ابزار سریع برای بررسی VPN هم هست (<a href="/blog/check-vpn-ip-dns-webrtc-leak">تست نشت VPN</a>).</p>

<h2>پیدا کردن آی‌پی محلی</h2>
<p>ابزار مدرن، دستور <code>ip</code> از بسته <code>iproute2</code> است که تقریباً روی همه توزیع‌ها نصب است:</p>
<pre><code>ip addr show                 # every interface with all of its addresses
ip -4 -brief addr            # compact, IPv4 only, one line per interface
ip -4 addr show wlan0        # only one interface
hostname -I                  # just the addresses, space-separated</code></pre>
<p>در خروجی بلند، خطی که با <code>inet</code> شروع می‌شود آدرس IPv4 را همراه طول پیشوند دارد، مثلاً <code>inet 192.168.1.23/24</code>. عدد <code>/24</code> همان ساب‌نت‌ماسک به شکل <a href="/blog/subnet-mask-cidr-explained">CIDR</a> است. خط‌هایی که با <code>inet6</code> شروع می‌شوند آدرس IPv6 هستند.</p>
<p>روی دسکتاپ‌هایی که NetworkManager دارند با <code>nmcli device show</code> هم می‌توانید خط‌های <code>IP4.ADDRESS</code>، <code>IP4.GATEWAY</code> و <code>IP4.DNS</code> را یک‌جا ببینید.</p>

<h2>روش قدیمی: ifconfig</h2>
<p>دستور <code>ifconfig</code> از بسته قدیمی‌تر <code>net-tools</code> می‌آید. اگر نصب باشد هنوز کار می‌کند و خیلی از آموزش‌ها از آن استفاده می‌کنند، اما سیستم‌های جدید آن را پیش‌فرض ندارند. اگر «command not found» دیدید، به جایش <code>ip addr</code> بزنید یا بسته را نصب کنید (در دبیان/اوبونتو <code>sudo apt install net-tools</code>).</p>
<table>
<thead><tr><th>کار</th><th>دستور مدرن</th><th>دستور قدیمی</th></tr></thead>
<tbody>
<tr><td>نمایش آدرس‌ها</td><td><code>ip addr</code></td><td><code>ifconfig</code></td></tr>
<tr><td>جدول مسیریابی / گیت‌وی</td><td><code>ip route</code></td><td><code>route -n</code></td></tr>
<tr><td>همسایه‌ها (ARP)</td><td><code>ip neigh</code></td><td><code>arp -a</code></td></tr>
<tr><td>سوکت‌های باز</td><td><code>ss -tulpn</code></td><td><code>netstat -tulpn</code></td></tr>
</tbody>
</table>

<h2>خواندن نام اینترفیس‌ها</h2>
<ul>
<li><code>lo</code> — اینترفیس loopback که همیشه <code>127.0.0.1</code> است. آدرس شبکه شما نیست.</li>
<li><code>eth0</code>، <code>enp3s0</code>، <code>eno1</code> — اترنت سیمی. نام‌های جدید systemd محل سخت‌افزار را در خود دارند.</li>
<li><code>wlan0</code>، <code>wlp2s0</code> — وای‌فای.</li>
<li><code>docker0</code>، <code>br-...</code>، <code>virbr0</code> — پل‌های مجازی داکر یا مجازی‌سازی؛ آدرسشان آدرس LAN شما نیست.</li>
<li><code>tun0</code>، <code>wg0</code> — تونل VPN (OpenVPN، WireGuard).</li>
</ul>
<p>اینترفیسی را انتخاب کنید که <code>UP</code> است و مسیر پیش‌فرض را دارد. گیت‌وی — معمولاً مودم — با <code>ip route | grep default</code> نشان داده می‌شود؛ آدرس بعد از <code>via</code> همان است که برای باز کردن صفحه مودم تایپ می‌کنید (<a href="/blog/router-login-192-168-1-1">راهنمای ورود به مودم</a>).</p>

<h2>رفع مشکلات رایج</h2>
<h3>اینترفیس آدرس IPv4 ندارد</h3>
<p>اول ببینید لینک بالا است (<code>ip link</code>)، بعد اجاره جدید بخواهید. با NetworkManager: <code>nmcli connection down "NAME" &amp;&amp; nmcli connection up "NAME"</code> (نام را از <code>nmcli connection show</code> بگیرید). روی سرور با systemd-networkd: <code>networkctl renew eth0</code>. روی تنظیمات خیلی قدیمی: <code>sudo dhclient -r &amp;&amp; sudo dhclient</code>.</p>
<h3>آدرس با 169.254 شروع می‌شود</h3>
<p>این یک آدرس جایگزین لینک-لوکال است: دستگاه آدرس خواسته و هیچ سرور DHCP جواب نداده. کابل یا رمز وای‌فای را بررسی کنید، مودم را ری‌استارت کنید و مطمئن شوید DHCP آن روشن است. تا آن موقع دستگاه فقط با همسایه‌های همان بخش شبکه حرف می‌زند و اینترنت ندارد.</p>
<h3>آی‌پی مدام عوض می‌شود</h3>
<p>اجاره DHCP ممکن است بعد از ری‌بوت یا پایان مدت عوض شود. برای سرور، آدرس ثابت را در NetworkManager (<code>nmcli</code>)، netplan یا <code>/etc/network/interfaces</code> تنظیم کنید؛ یا ساده‌تر و ایمن‌تر، در مودم برای دستگاه یک رزرو DHCP بسازید تا همیشه همان آدرس را بگیرد. رزرو بر اساس مک آدرس کار می‌کند؛ <a href="/blog/ip-address-vs-mac-address">آی‌پی و مک آدرس</a> را ببینید. اگر آی‌پی <em>عمومی</em> عوض می‌شود، از ارائه‌دهنده است: <a href="/blog/static-vs-dynamic-ip">آی‌پی ثابت و متغیر</a>.</p>
<h3>آی‌پی محلی و عمومی فرق دارند و از بیرون وصل نمی‌شوم</h3>
<p>سرور شما پشت NAT یا حتی CGNAT است. <a href="/blog/what-is-port-forwarding">پورت فوروارد</a> روی مودم فقط وقتی جواب می‌دهد که اتصال شما آدرس عمومی واقعی داشته باشد؛ مقایسه دو آدرس در <a href="/blog/what-is-cgnat">مقاله CGNAT</a> توضیح داده شده است.</p>

<h2>سؤال‌های پرتکرار</h2>
<h3>چرا <code>hostname -I</code> چند آدرس چاپ می‌کند؟</h3>
<p>به‌ازای هر آدرس هر اینترفیس یکی: وای‌فای، اترنت، پل‌های داکر، تونل‌های VPN و IPv6 همه می‌آیند. با <code>ip -4 -brief addr</code> می‌بینید هر آدرس مال کدام اینترفیس است.</p>
<h3>کدام دستور روی همه توزیع‌ها کار می‌کند؟</h3>
<p>روی هر سیستم مدرن <code>ip addr</code> و روی بیشتر آن‌ها <code>hostname -I</code>؛ <code>ifconfig</code> فقط جایی که net-tools نصب است.</p>

<h2>نکات کلیدی</h2>
<ul>
<li>آی‌پی عمومی: <code>curl show-ip.ir</code> (یا <a href="/">صفحه اصلی</a> در مرورگر). آی‌پی محلی: <code>ip addr show</code>، <code>ip -4 -brief addr</code> یا <code>hostname -I</code>.</li>
<li><code>ifconfig</code> قدیمی است و <code>ip</code> جایگزین آن شده.</li>
<li>برای آدرس LAN، اینترفیس <code>lo</code> (127.0.0.1) و پل‌های مجازی را نادیده بگیرید.</li>
<li>169.254.x.x یعنی DHCP شکست خورده؛ رزرو DHCP در مودم تمیزترین راه برای آی‌پی محلی پایدار است.</li>
</ul>
HTML;
