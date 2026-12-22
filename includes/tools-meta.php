<?php
declare(strict_types=1);

/**
 * Registry of the tool pages: the single source for /tools, the tool pages,
 * the homepage cards, the footer and the sitemap. Every text is [fa, en].
 */
return [
    'ip-lookup' => [
        'icon' => 'globe',
        'name' => ['استعلام آی‌پی و دامنه', 'IP & domain lookup'],
        'title' => ['استعلام آی پی و دامنه — کشور، شهر و اپراتور هر IP', 'IP Lookup: Location, ISP and ASN of Any IP or Domain'],
        'description' => ['آدرس IP یا دامنه را وارد کنید و کشور، شهر، اپراتور، ASN، بازه آدرس و نشانه‌های VPN یا پروکسی آن را ببینید. رایگان و بدون ثبت‌نام.', 'Enter any IP address or domain to see its country, city, ISP, ASN, network route and VPN or proxy signals. Free, no sign-up.'],
        'short' => ['موقعیت و اپراتور هر آی‌پی یا سایت', 'Where any IP or website is hosted'],
        'field' => ['آدرس IP یا دامنه', 'IP address or domain'],
        'placeholder' => '8.8.8.8  |  example.com',
        'button' => ['استعلام', 'Look up'],
        'body' => [
            '<h2>استعلام آی‌پی چه چیزی نشان می‌دهد؟</h2><p>با وارد کردن یک آدرس IP یا نام دامنه، اطلاعات ثبت‌شده آن شبکه را می‌بینید: کشور و شهر تقریبی، نام اپراتور یا شرکت میزبان، شماره ASN، بازه آدرس (Route) و منطقه زمانی. اگر دامنه وارد کنید، ابتدا آی‌پی سرور آن پیدا می‌شود.</p><h2>موقعیت چقدر دقیق است؟</h2><p>موقعیت از پایگاه‌داده‌های IP تخمین زده می‌شود، نه GPS. کشور معمولاً درست است، اما شهر ممکن است اشتباه باشد؛ <a href="/blog/ip-geolocation-accuracy">دلیلش را اینجا بخوانید</a>. هیچ سرویسی نمی‌تواند از روی آی‌پی نشانی منزل یا نام صاحب آن را بگوید.</p><h2>سایت پشت CDN</h2><p>اگر سایتی از CDN (مثل ابر آروان یا Cloudflare) استفاده کند، نتیجه مربوط به سرور CDN است، نه سرور اصلی.</p>',
            '<h2>What does an IP lookup show?</h2><p>Enter an IP address or a domain name to see what is registered for that network: approximate country and city, the ISP or hosting company, ASN, route and time zone. For a domain, its server IP is resolved first.</p><h2>How accurate is the location?</h2><p>It is estimated from IP databases, not GPS. The country is usually right while the city may not be; <a href="/en/blog/ip-geolocation-accuracy">here is why</a>. No service can turn an IP address into a street address or a person\'s name.</p><h2>Sites behind a CDN</h2><p>If a site uses a CDN such as Cloudflare or ArvanCloud, you see the CDN edge, not the origin server.</p>',
        ],
    ],
    'router-finder' => [
        'icon' => 'router',
        'name' => ['آدرس ورود به مودم', 'Router address finder'],
        'title' => ['آدرس ورود به مودم و روتر هر برند (192.168.1.1)', 'Router Login Address by Brand (192.168.1.1)'],
        'description' => ['برند مودم را انتخاب کنید تا آدرس صفحه تنظیمات و رمز اولیه رایج آن را ببینید: تی‌پی‌لینک، دی‌لینک، هواوی، ایسوس، تندا، میکروتیک و بقیه.', 'Pick your router brand to see its admin page address and common factory login: TP-Link, D-Link, Huawei, ASUS, Tenda, MikroTik and more.'],
        'short' => ['آدرس تنظیمات مودم بر اساس برند', 'Admin page address for your brand'],
        'body' => [
            '<h2>آدرس مودم من کدام است؟</h2><p>مطمئن‌ترین راه، دیدن <strong>Default Gateway</strong> دستگاه خودتان است: در ویندوز دستور <code>ipconfig</code>، در آیفون و اندروید صفحه جزئیات وای‌فای. جدول بالا برای وقتی است که می‌خواهید سریع آدرس‌های رایج هر برند را امتحان کنید.</p><h2>رمز اولیه کار نمی‌کند؟</h2><p>بسیاری از دستگاه‌های جدید رمز اختصاصی دارند که روی برچسب زیر مودم چاپ شده، یا در اولین ورود از شما می‌خواهند رمز بسازید. مودم‌های اپراتور هم ممکن است تنظیمات متفاوتی داشته باشند. <a href="/blog/router-login-192-168-1-1">راهنمای کامل ورود به مودم و رفع خطا</a> را ببینید.</p>',
            '<h2>Which address is my router?</h2><p>The reliable answer is your device\'s <strong>default gateway</strong>: run <code>ipconfig</code> on Windows, or open the Wi-Fi details screen on iPhone and Android. The table is for quickly trying the usual addresses of each brand.</p><h2>Factory login not working?</h2><p>Many newer devices print a unique password on the label, or ask you to create one at first sign-in, and ISP-supplied routers may differ. See the <a href="/en/blog/router-login-192-168-1-1">full router login and troubleshooting guide</a>.</p>',
        ],
    ],
    'subnet-calculator' => [
        'icon' => 'calculator',
        'name' => ['محاسبه‌گر ساب‌نت', 'Subnet calculator'],
        'title' => ['محاسبه آنلاین ساب‌نت (Subnet Mask و CIDR)', 'Subnet Calculator: CIDR and Subnet Mask Online'],
        'description' => ['آدرس IP و ساب‌نت مسک یا CIDR را وارد کنید: آدرس شبکه، برادکست، بازه هاست‌ها و تعداد آدرس‌های قابل استفاده.', 'Enter an IP address with a subnet mask or CIDR prefix to get the network and broadcast addresses, host range and usable host count.'],
        'short' => ['شبکه، برادکست و بازه هاست‌ها', 'Network, broadcast and host range'],
        'body' => [
            '<h2>ساب‌نت چطور محاسبه می‌شود؟</h2><p>ساب‌نت مسک مشخص می‌کند چند بیت آدرس مربوط به شبکه و چند بیت مربوط به هاست است. مثلاً در <code>192.168.1.0/24</code>، آدرس شبکه <code>192.168.1.0</code>، برادکست <code>192.168.1.255</code> و ۲۵۴ آدرس قابل استفاده دارید.</p><h2>جدول سریع CIDR</h2><table><thead><tr><th>CIDR</th><th>Subnet Mask</th><th>هاست قابل استفاده</th></tr></thead><tbody><tr><td>/24</td><td>255.255.255.0</td><td>254</td></tr><tr><td>/25</td><td>255.255.255.128</td><td>126</td></tr><tr><td>/26</td><td>255.255.255.192</td><td>62</td></tr><tr><td>/27</td><td>255.255.255.224</td><td>30</td></tr><tr><td>/28</td><td>255.255.255.240</td><td>14</td></tr><tr><td>/30</td><td>255.255.255.252</td><td>2</td></tr></tbody></table><p>توضیح کامل: <a href="/blog/subnet-mask-cidr-explained">ساب‌نت مسک و CIDR</a>.</p>',
            '<h2>How is a subnet calculated?</h2><p>The mask says how many bits of an address identify the network and how many identify the host. In <code>192.168.1.0/24</code> the network is <code>192.168.1.0</code>, the broadcast address is <code>192.168.1.255</code> and 254 addresses are usable.</p><h2>CIDR quick table</h2><table><thead><tr><th>CIDR</th><th>Subnet mask</th><th>Usable hosts</th></tr></thead><tbody><tr><td>/24</td><td>255.255.255.0</td><td>254</td></tr><tr><td>/25</td><td>255.255.255.128</td><td>126</td></tr><tr><td>/26</td><td>255.255.255.192</td><td>62</td></tr><tr><td>/27</td><td>255.255.255.224</td><td>30</td></tr><tr><td>/28</td><td>255.255.255.240</td><td>14</td></tr><tr><td>/30</td><td>255.255.255.252</td><td>2</td></tr></tbody></table><p>Full explanation: <a href="/en/blog/subnet-mask-cidr-explained">subnet masks and CIDR</a>.</p>',
        ],
    ],
    'blacklist-check' => [
        'icon' => 'shield',
        'name' => ['بررسی بلک‌لیست آی‌پی', 'IP blacklist check'],
        'title' => ['بررسی بلک‌لیست بودن آی‌پی (IP Blacklist Check)', 'IP Blacklist Check: Is My IP Listed?'],
        'description' => ['ببینید آی‌پی شما یا سرورتان در لیست‌های سیاه اسپم (Spamhaus، SpamCop و…) قرار دارد یا نه، و اگر هست چه کنید.', 'Check whether your IP or mail server is on spam blacklists such as Spamhaus and SpamCop, and what to do if it is.'],
        'short' => ['آیا آی‌پی شما در لیست سیاه است؟', 'Is your IP on a spam list?'],
        'field' => ['آدرس IP یا دامنه (خالی = آی‌پی من)', 'IP or domain (empty = my IP)'],
        'placeholder' => '8.8.8.8',
        'button' => ['بررسی', 'Check'],
        'body' => [
            '<h2>بلک‌لیست یعنی چه؟</h2><p>لیست‌هایی عمومی (DNSBL) آدرس‌هایی را که اسپم یا حمله از آن‌ها دیده شده نگه می‌دارند. سرورهای ایمیل و بعضی سایت‌ها بر اساس این لیست‌ها دسترسی را محدود می‌کنند.</p><h2>اگر آی‌پی من در لیست بود</h2><ul><li>در ایران بیشتر آی‌پی‌های موبایل و خانگی مشترک (CGNAT) هستند؛ ممکن است رفتار کاربر دیگری باعث آن شده باشد. مودم را خاموش و روشن کنید تا آدرس تازه بگیرید.</li><li>بعضی لیست‌ها (مثل PBL در Spamhaus) همه آی‌پی‌های خانگی را عمداً شامل می‌شوند و برای وب‌گردی مشکلی ایجاد نمی‌کنند.</li><li>برای سرور خودتان: اول منبع اسپم را ببندید، سپس در سایت همان لیست درخواست حذف بدهید.</li></ul>',
            '<h2>What is a blacklist?</h2><p>Public DNS blocklists (DNSBLs) record addresses seen sending spam or attacking others. Mail servers and some sites restrict access based on them.</p><h2>If your IP is listed</h2><ul><li>Home and mobile addresses are often shared (CGNAT), so another user may be the cause. Restarting your modem can get you a new address.</li><li>Some lists, such as the Spamhaus PBL, include residential ranges on purpose; browsing is not affected.</li><li>For your own server: stop the source of the spam first, then request removal on that list\'s website.</li></ul>',
        ],
    ],
    'port-checker' => [
        'icon' => 'server',
        'name' => ['تست پورت باز', 'Open port checker'],
        'title' => ['تست باز بودن پورت (Port Checker) آنلاین', 'Open Port Checker: Test Your Port Forwarding'],
        'description' => ['بررسی کنید پورتی که روی مودم فوروارد کرده‌اید از اینترنت باز است یا نه. مناسب دوربین، سرور بازی و دسکتاپ از راه دور.', 'Check whether a port you forwarded on your router is reachable from the internet. For cameras, game servers and remote desktop.'],
        'short' => ['آیا پورت فوروارد شما باز است؟', 'Is your forwarded port reachable?'],
        'field' => ['شماره پورت', 'Port number'],
        'placeholder' => '8080',
        'button' => ['تست پورت', 'Test port'],
        'body' => [
            '<h2>این تست چه کار می‌کند؟</h2><p>سرور ما تلاش می‌کند به پورت انتخابی روی <strong>آی‌پی عمومی خود شما</strong> وصل شود. برای حفظ امنیت، بررسی آدرس‌های دیگر ممکن نیست. اگر VPN روشن باشد، آی‌پی VPN بررسی می‌شود، پس آن را خاموش کنید.</p><h2>پورت بسته است؟</h2><ol><li>مطمئن شوید برنامه یا دوربین روشن است و روی همان پورت گوش می‌دهد.</li><li><a href="/blog/what-is-port-forwarding">پورت فورواردینگ</a> مودم و فایروال دستگاه را بررسی کنید.</li><li>آی‌پی WAN مودم را با آی‌پی این سایت مقایسه کنید؛ اگر متفاوت بود پشت <a href="/blog/what-is-cgnat">CGNAT</a> هستید و پورت فورواردینگ کار نمی‌کند. راه‌حل معمول <a href="/blog/get-static-ip-iran">آی‌پی ثابت</a> است.</li></ol>',
            '<h2>What does this test do?</h2><p>Our server tries to open a connection to the chosen port on <strong>your own public IP</strong>. For safety, other addresses cannot be tested. Turn your VPN off first, or the VPN address is tested.</p><h2>Port closed?</h2><ol><li>Make sure the app or camera is running and listening on that port.</li><li>Check the router\'s <a href="/en/blog/what-is-port-forwarding">port forwarding</a> rule and the device firewall.</li><li>Compare the router\'s WAN IP with the IP shown here. If they differ you are behind <a href="/en/blog/what-is-cgnat">CGNAT</a> and forwarding cannot work.</li></ol>',
        ],
    ],
    'cgnat-test' => [
        'icon' => 'share',
        'name' => ['تست CGNAT', 'CGNAT test'],
        'title' => ['تست CGNAT: آیا آی‌پی شما مشترک است؟', 'CGNAT Test: Is Your Public IP Shared?'],
        'description' => ['بفهمید پشت CGNAT هستید یا نه؛ دلیل رایج کار نکردن پورت فورواردینگ، دوربین و سرور خانگی.', 'Find out whether you are behind CGNAT, a common reason port forwarding, cameras and home servers do not work.'],
        'short' => ['آیا آی‌پی شما مشترک است؟', 'Is your public IP shared?'],
        'body' => [
            '<h2>CGNAT چیست؟</h2><p>در Carrier-Grade NAT اپراتور یک آی‌پی عمومی را بین چند مشترک تقسیم می‌کند. در این حالت از بیرون نمی‌توان به دستگاه‌های خانه شما وصل شد. <a href="/blog/what-is-cgnat">بیشتر بخوانید</a>.</p><h2>نتیجه چطور به‌دست می‌آید؟</h2><p>اگر آی‌پی WAN مودم با آی‌پی‌ای که سایت‌ها می‌بینند یکی باشد، CGNAT ندارید. اگر آی‌پی WAN در بازه <code>100.64.0.0/10</code> یا بازه‌های خصوصی باشد، پشت NAT دیگری هستید. راه‌حل معمول <a href="/blog/get-static-ip-iran">گرفتن آی‌پی ثابت</a> است.</p>',
            '<h2>What is CGNAT?</h2><p>With carrier-grade NAT the operator shares one public IP between many subscribers, so nothing outside can connect to devices in your home. <a href="/en/blog/what-is-cgnat">Read more</a>.</p><h2>How is the result decided?</h2><p>If the router\'s WAN IP equals the address websites see, there is no CGNAT. If the WAN IP is in <code>100.64.0.0/10</code> or a private range, you are behind another NAT. The usual fix is a <a href="/en/blog/get-static-ip-iran">static IP</a>.</p>',
        ],
    ],
    'ping-test' => [
        'icon' => 'zap',
        'name' => ['تست پینگ', 'Ping test'],
        'title' => ['تست پینگ آنلاین اینترنت (داخلی و خارجی)', 'Online Ping Test: Latency to Popular Services'],
        'description' => ['تأخیر اتصال خود را به سرویس‌های داخلی و خارجی از داخل مرورگر اندازه بگیرید و کندی اینترنت را عیب‌یابی کنید.', 'Measure your connection latency to several services straight from the browser and see where the delay is.'],
        'short' => ['تأخیر اتصال به سرویس‌های مختلف', 'Latency to popular services'],
        'button' => ['شروع تست', 'Start test'],
        'body' => [
            '<h2>پینگ در مرورگر</h2><p>مرورگر اجازه ارسال پینگ ICMP را ندارد، پس این ابزار زمان رفت و برگشت یک درخواست کوچک HTTPS را اندازه می‌گیرد. عدد آن معمولاً کمی بالاتر از دستور <code>ping</code> است، اما برای مقایسه مسیرها و قبل و بعد از VPN مناسب است.</p><p>برای کاهش تأخیر: <a href="/blog/reduce-ping-online-games">راهنمای کم کردن پینگ بازی</a> و <a href="/blog/ping-and-traceroute-guide">ping و tracert</a>.</p>',
            '<h2>Ping from a browser</h2><p>Browsers cannot send ICMP pings, so this measures the round trip of a tiny HTTPS request. The number is usually a bit higher than the <code>ping</code> command, but it is good for comparing routes, or before and after a VPN.</p><p>To lower latency see <a href="/en/blog/reduce-ping-online-games">reducing game ping</a> and <a href="/en/blog/ping-and-traceroute-guide">ping and traceroute</a>.</p>',
        ],
    ],
    'webrtc-leak' => [
        'icon' => 'lock',
        'name' => ['تست نشت WebRTC', 'WebRTC leak test'],
        'title' => ['تست نشت WebRTC و IP در VPN', 'WebRTC Leak Test: Is Your VPN Exposing Your IP?'],
        'description' => ['بررسی کنید مرورگر شما از طریق WebRTC آی‌پی واقعی را پشت VPN یا فیلترشکن لو می‌دهد یا نه.', 'Check whether your browser reveals your real IP address through WebRTC while you use a VPN.'],
        'short' => ['آیا VPN شما آی‌پی را لو می‌دهد؟', 'Does your VPN leak your IP?'],
        'button' => ['شروع تست', 'Start test'],
        'body' => [
            '<h2>نشت WebRTC چیست؟</h2><p>WebRTC برای تماس صوتی و تصویری در مرورگر استفاده می‌شود و می‌تواند مستقیم آدرس شبکه شما را کشف کند. اگر VPN همه ترافیک را پوشش ندهد، سایت‌ها آی‌پی واقعی شما را می‌بینند. برای این تست، مرورگر به یک سرور STUN عمومی (گوگل و Cloudflare) وصل می‌شود.</p><h2>اگر نشت داشتید</h2><p>گزینه محافظت از نشت را در VPN روشن کنید، یا WebRTC را در مرورگر محدود کنید. <a href="/blog/check-vpn-ip-dns-webrtc-leak">تست کامل نشت VPN، DNS و IPv6</a>.</p>',
            '<h2>What is a WebRTC leak?</h2><p>WebRTC powers voice and video calls in the browser and can discover your network address directly. If the VPN does not cover that traffic, sites can see your real IP. For this test your browser contacts a public STUN server (Google and Cloudflare).</p><h2>If you have a leak</h2><p>Enable leak protection in your VPN, or restrict WebRTC in the browser. See the <a href="/en/blog/check-vpn-ip-dns-webrtc-leak">full VPN, DNS and IPv6 leak test</a>.</p>',
        ],
    ],
    'dns-lookup' => [
        'icon' => 'network',
        'name' => ['بررسی رکوردهای DNS', 'DNS lookup'],
        'title' => ['بررسی رکورد DNS دامنه (A، MX، NS، TXT)', 'DNS Lookup: A, AAAA, MX, NS, TXT and SOA Records'],
        'description' => ['رکوردهای A، AAAA، CNAME، MX، NS، TXT و SOA هر دامنه را ببینید.', 'View the A, AAAA, CNAME, MX, NS, TXT and SOA records of any domain.'],
        'short' => ['رکوردهای A، MX، NS و TXT', 'A, MX, NS and TXT records'],
        'field' => ['نام دامنه', 'Domain name'],
        'placeholder' => 'example.com',
        'button' => ['بررسی', 'Look up'],
        'body' => [
            '<h2>رکوردهای DNS</h2><ul><li><strong>A / AAAA</strong>: آدرس IPv4 و IPv6 سرور</li><li><strong>CNAME</strong>: نام مستعار</li><li><strong>MX</strong>: سرورهای ایمیل</li><li><strong>NS</strong>: سرورهای نام دامنه</li><li><strong>TXT</strong>: متن‌هایی مثل SPF و تأیید مالکیت</li></ul><p>نتیجه از دید سرور ما است و ممکن است به‌دلیل کش با دستگاه شما فرق کند. <a href="/blog/what-is-dns">DNS چیست؟</a></p>',
            '<h2>DNS records</h2><ul><li><strong>A / AAAA</strong>: the server\'s IPv4 and IPv6 addresses</li><li><strong>CNAME</strong>: an alias</li><li><strong>MX</strong>: mail servers</li><li><strong>NS</strong>: name servers</li><li><strong>TXT</strong>: text such as SPF and ownership checks</li></ul><p>Results are as seen by our server and may differ from your device because of caching. <a href="/en/blog/what-is-dns">What is DNS?</a></p>',
        ],
    ],
    'whois' => [
        'icon' => 'list',
        'name' => ['WHOIS دامنه، آی‌پی و ASN', 'WHOIS & ASN lookup'],
        'title' => ['WHOIS دامنه، آی‌پی و ASN (شامل دامنه ir)', 'WHOIS Lookup for Domains, IPs and ASNs'],
        'description' => ['اطلاعات ثبت دامنه (از جمله ‎.ir)، مالک بازه آی‌پی و شماره ASN را از سرور رسمی WHOIS ببینید.', 'Query the official WHOIS server for a domain (including .ir), an IP range owner or an AS number.'],
        'short' => ['اطلاعات ثبت دامنه و شبکه', 'Domain and network registration'],
        'field' => ['دامنه، آی‌پی یا ASN', 'Domain, IP or ASN'],
        'placeholder' => 'example.ir  |  5.160.0.1  |  AS58224',
        'button' => ['استعلام', 'Look up'],
        'body' => [
            '<h2>WHOIS چیست؟</h2><p>WHOIS دفتر ثبت عمومی دامنه‌ها و منابع اینترنتی است: چه کسی یک دامنه را ثبت کرده، کی منقضی می‌شود، و یک بازه آی‌پی یا <a href="/blog/what-is-asn">ASN</a> متعلق به کدام سازمان است. برخی ثبت‌کننده‌ها اطلاعات مالک را پنهان می‌کنند.</p>',
            '<h2>What is WHOIS?</h2><p>WHOIS is the public registry of domains and internet resources: who registered a domain, when it expires, and which organisation holds an IP range or <a href="/en/blog/what-is-asn">ASN</a>. Many registrars hide owner details.</p>',
        ],
    ],
];
