<div dir="rtl" align="right">

فارسی · [English](README.en.md) 🇬🇧

</div>

<div dir="rtl" align="right">

# Show-IP.ir

**آی‌پی من، موقعیت من، شبکه من — همه در یک صفحه، بدون هیچ سروری غیر از سرور خودتان.**

</div>

<div dir="ltr" align="center">

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![No Framework](https://img.shields.io/badge/framework-none-2e7d32)
![No External JS](https://img.shields.io/badge/external%20JS%20libs-zero-2e7d32)
![Bilingual](https://img.shields.io/badge/language-fa%20%7C%20en-4f46e5)
![Self--hosted Map](https://img.shields.io/badge/map-self--hosted-0d9488)
![Live](https://img.shields.io/badge/live%20demo-show--ip.ir-0d9488)

</div>

<div dir="rtl" align="right">

Show-IP.ir یک ابزار وب سبک و کاملاً بدون فریم‌ورک (PHP خالص) است که آدرس IP عمومی، موقعیت جغرافیایی، اطلاعات شبکه/ISP و وضعیت امنیتی اتصال شما (VPN/پروکسی/Tor) را نشان می‌دهد و یک محاسبه‌گر زیرشبکه (Subnet) رایگان هم همراهش دارد. هدف پروژه ساده است: همان چیزی که سایت‌هایی مثل `whatismyip.com` یا `ifconfig.me` نشان می‌دهند، اما **سریع‌تر، خصوصی‌تر و بدون وابستگی به هیچ سرویس خارجی‌ای که ممکن است برای کاربر ایرانی کند یا مسدود باشد.**

## چرا این پروژه فرق دارد؟

اکثر ابزارهای مشابه، نقشه موقعیت را از طریق یک iframe به OpenStreetMap یا Google Maps بارگذاری می‌کنند که گاهی برای برخی کاربران کند یا ناپایدار است.

Show-IP.ir نقشه موقعیت را با **Leaflet + کاشی‌های OpenStreetMap** نشان می‌دهد (بدون iframe، بدون نیاز به هیچ API Key). اگر این نقشه آنلاین بارگذاری نشود (یا از طریق `ONLINE_MAP_ENABLED=false` در `.env` کلاً غیرفعال شود)، سایت به‌طور خودکار به همان نقشه استاتیک محلی (SVG سبک‌شده، بدون هیچ درخواست شبکه‌ای) برمی‌گردد که موقعیت را با یک فرمول تصویربرداری equirectangular از طول و عرض جغرافیایی محاسبه و رندر می‌کند.

## ویژگی‌ها

### هسته اصلی

- **نمایش آی‌پی و اطلاعات کامل شبکه**: کشور، شهر، ISP، ASN، رنج شبکه، منطقه زمانی، ارز و زبان — از طریق [ipdata.co](https://ipdata.co).
- **بررسی امنیتی اتصال**: تشخیص Tor، پروکسی، دیتاسنتر/VPN، iCloud Private Relay، مهاجم/سوءاستفاده‌گر شناخته‌شده.
- **محاسبه‌گر Subnet**: آدرس شبکه، برادکست، اولین/آخرین هاست قابل‌استفاده، تعداد کل آدرس‌ها و هاست‌های مفید — از روی IPv4 + Subnet Mask یا CIDR.
- **حالت CLI**: دقیقاً مثل `ifconfig.me` — `curl show-ip.ir` آی‌پی عمومی را به‌صورت متن ساده برمی‌گرداند.

### نقشه و حریم خصوصی

- **نقشه آنلاین (Leaflet + OpenStreetMap) با پشتیبان محلی**: بدون نیاز به API Key؛ اگر بارگذاری نشود یا با `ONLINE_MAP_ENABLED=false` غیرفعال شده باشد، به‌طور خودکار به همان نقشه استاتیک محلی (کالیبره‌شده روی ده‌ها شهر واقعی) برمی‌گردد.
- **موقعیت دقیق با اجازه کاربر**: دکمه «استفاده از موقعیت دقیق من» از `navigator.geolocation` مرورگر استفاده می‌کند — مختصات فقط لحظه‌ای در همان مرورگر روی نقشه نمایش داده می‌شود و هرگز به هیچ سروری ارسال یا ذخیره نمی‌شود.
- بدون کوکی ردیابی، بدون آنالیتیکس شخص‌ثالث، بدون ذخیره‌سازی داده کاربر.

### تجربه کاربری

- **حالت روشن/تیره خودکار بر اساس ساعت**: پیش از ساعت ۶ عصر روشن، بعد از آن تیره — مگر کاربر خودش پوسته را دستی عوض کند (که در `localStorage` ذخیره می‌شود).
- **دو زبانه واقعی (فارسی/English)**: فارسی زبان پیش‌فرض در `/` است؛ نسخه کامل انگلیسی در `/en` و `/en/faq` با ترجمه دستی (نه ماشینی) برای هر رشته و هر پرسش متداول.
- طراحی واکنش‌گرا، بدون هیچ کتابخانه CSS/JS خارجی — فونت Vazirmatn و همه آیکون‌ها به‌صورت محلی سرو می‌شوند.

### سئو

- تگ‌های `hreflang` (`fa-IR`, `en`, `x-default`) و `canonical` جداگانه برای هر زبان.
- ساختار داده Schema.org (`WebSite`, `WebApplication`, `FAQPage`, `BreadcrumbList`) با `inLanguage` صحیح.
- `sitemap.xml` با پیوندهای `hreflang` متقابل بین نسخه فارسی و انگلیسی هر صفحه.
- عنوان، توضیحات متا و OG/Twitter کاملاً ترجمه‌شده برای هر دو زبان — نه فقط رابط کاربری.

## پیش‌نیازها

- PHP 8.1 یا بالاتر (بدون نیاز به هیچ اکستنشن خاصی جز `curl`)
- Apache همراه با `mod_rewrite` (برای URLهای تمیز `/faq`, `/en`, `/en/faq`, `/ip`) — اختیاری؛ بدون آن هم سایت با `?lang=en&format=text` و مشابه کار می‌کند.

## اجرا

</div>

```bash
git clone https://github.com/mousavi-azure/show-ip.git
cd show-ip
cp .env.sample .env   # و سپس API_KEY را از ipdata.co داخلش قرار دهید
php -S localhost:8000
```

<div dir="rtl" align="right">

سپس مرورگر را روی `http://localhost:8000` باز کنید.

## ساختار پروژه

</div>

```
index.php                  صفحه اصلی (نمایش آی‌پی + محاسبه‌گر)
faq.php                    صفحه پرسش‌های پرتکرار
ip_calculator.php          اندپوینت AJAX محاسبه‌گر Subnet (دوزبانه)

includes/
  config.php                بارگذاری .env و ثابت‌های برنامه
  helpers.php                توابع کمکی: escape، تشخیص IP کاربر، تشخیص زبان، ترجمه
  ipdata.php                  فراخوانی API ipdata.co
  icons.php                    آیکون‌های SVG محلی (بدون Font Awesome)
  i18n.fa.php / i18n.en.php     رشته‌های ترجمه فارسی / انگلیسی
  faq.fa.php / faq.en.php        محتوای پرسش‌های پرتکرار به هر دو زبان

assets/
  css/site.css                استایل کامل (تم روشن/تیره)
  js/site.js                    منطق کلاینت: نقشه، محاسبه‌گر، تم، کپی، ساعت، موقعیت‌یابی
  img/world-map.svg              نقشه جهان محلی (به بخش پایین مراجعه کنید)
  fonts/                          فونت Vazirmatn (woff2، خوداستفاده)
```

<div dir="rtl" align="right">

## درباره نقشه محلی

فایل `assets/img/world-map.svg` نسخه‌ای فشرده‌شده (با svgo، از ۱٫۳ مگابایت به حدود ۳۰۰ کیلوبایت gzip) از نقشه [BlankMap-World-Equirectangular.svg](https://commons.wikimedia.org/wiki/File:BlankMap-World-Equirectangular.svg) در ویکی‌مدیا کامنز است — اثر جان هاروی بر پایه مواد CIA World Factbook، منتشرشده تحت مالکیت عمومی/CC0.

موقعیت هر نقطه با یک فرمول ساده تصویربرداری خطی (equirectangular) از روی طول و عرض جغرافیایی محاسبه و به‌صورت درصدی روی تصویر قرار می‌گیرد — بدون نیاز به هیچ کتابخانه نقشه:

</div>

```
left% = (longitude + 180) / 360 * 100
top%  = (90 - latitude) / 180 * 100
```

<div dir="rtl" align="right">

این فرمول در برابر بیش از ۲۰ شهر واقعی در سراسر دنیا (از تهران و مشهد تا سیدنی و آنکوریج) تست و تأیید شده است.

## متغیرهای محیطی (`.env`)

| متغیر | توضیح |
|---|---|
| `IPDATA_API_KEYS` | یک یا چند کلید API از [ipdata.co](https://ipdata.co)، جدا‌شده با کاما (الزامی؛ `API_KEY` قدیمی هم هنوز پشتیبانی می‌شود) |
| `APP_NAME`, `APP_URL`, `APP_AUTHOR`, `APP_AUTHOR_URL` | متادیتای سایت (اختیاری) |
| `IPDATA_VERIFY_SSL` | تأیید گواهی SSL هنگام تماس با API (پیش‌فرض `true`) |
| `IPDATA_TIMEOUT` | تایم‌اوت درخواست به API بر حسب ثانیه (پیش‌فرض `15`) |
| `IPDATA_CACHE_TTL` | مدت کش هر نتیجه IP روی دیسک بر حسب ثانیه (پیش‌فرض `1800`) |
| `IPDATA_CALL_BUDGET_PER_MIN` | حداکثر تعداد فراخوانی تازه (غیرکش) به ipdata.co در هر دقیقه، در کل سایت (پیش‌فرض `60`) |
| `TRUSTED_PROXIES` | CIDR پروکسی/CDNهای اضافه که هدر IP واقعی آن‌ها معتبر است (پیش‌فرض: فقط رنج‌های ArvanCloud) |
| `ONLINE_MAP_ENABLED` | نقشه آنلاین (Leaflet + OpenStreetMap) را فعال نگه می‌دارد (پیش‌فرض `true`)؛ روی `false` بگذارید تا همیشه نقشه استاتیک محلی نمایش داده شود |

## فلسفه پروژه

بدون Composer، بدون `vendor/`، بدون فونت یا آیکون از CDN. هر چیزی که سایت برای رندر یک صفحه کامل نیاز دارد، همین‌جا در همین مخزن است — این یعنی نصب سریع‌تر و سطح حمله کوچک‌تر. تنها دو سرویس شخص‌ثالث در کار هستند: ipdata.co برای داده IP، و Leaflet/OpenStreetMap برای نقشه آنلاین (که با `ONLINE_MAP_ENABLED=false` قابل غیرفعال‌سازی و بازگشت به نقشه استاتیک محلی است).

## مشارکت

فورک کنید، تغییرات را در یک شاخه جدید اعمال کنید و Pull Request بزنید.

## لایسنس

کد پروژه در حال حاضر بدون لایسنس متن‌باز رسمی منتشر شده؛ تمامی حقوق نزد [Mostafa Mousavi](https://mousavi.dev) محفوظ است.

</div>

---

<div dir="rtl" align="right">

ساخته‌شده با ❤ توسط <a href="https://mousavi.dev">Mostafa Mousavi</a>

</div>
