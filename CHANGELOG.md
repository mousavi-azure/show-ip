# Changelog

All notable changes to this project are documented in this file.
Format loosely follows [Keep a Changelog](https://keepachangelog.com/), and this project uses [Semantic Versioning](https://semver.org/).

## SEO content pass (2026-12-25)

- Router login guide (fa/en): quick login buttons, brand table, Wi-Fi password steps, FAQ, new title and description.
- Home page: answers for "which country is my IP", "my phone's IP" and where the data comes from.
- Articles link to the matching tools; fuller About page; corrected a data-storage claim in the Persian FAQ.

## 2026-12-22

- Security: `.env` is read from outside the web root; dot-files, docs and internals are blocked with `RewriteRule`; security headers are sent from PHP.
- New tools under `/tools` and `/en/tools`: IP lookup, router addresses, subnet calculator, blacklist check, port checker, ping test, WebRTC leak test, DNS lookup, WHOIS. Backend: `api.php`.
- Light theme is the default, whatever the OS setting.
- Homepage redesigned as a connection path (device, router, operator, internet).
- WHOIS falls back to RDAP over HTTPS when port 43 is blocked.
- Port test limited to 30 checks per visitor per day.
- Cookie-free visit counter and a password-protected `/stats.php` page.
- New CGNAT test (`/tools/cgnat-test` and in the router step); it runs in the browser.
- New `/about` page; homepage tool cards; build scripts moved from `tools/` to `scripts/`.

## [Unreleased]

### Rebuild: Iran map, homepage, UI/UX and SEO fixes (2026-12-06)
Diagnosis and reasoning: see `SEO-AUDIT.md`.

#### Fixed
- **Crawlers saw an error page.** `isBotClient()` made Googlebot skip the lookup and render a "Bot Lookup Skipped" banner with no content. Crawlers now get the same page as people (offline country lookup, no API quota), and the IP is always shown even when a lookup fails.
- **Render-blocking third-party map assets.** Leaflet CSS/JS from cdnjs and OSM tiles were loaded in `<head>` for everyone, which is slow or unreachable from Iran. Iran now uses a self-hosted SVG map; Leaflet loads lazily, only for visitors outside Iran and only when the map scrolls into view.
- **Duplicate URLs.** `/index.php`, `/faq.php`, `/blog.php` and trailing-slash variants now 301 to the clean URL (`.htaccess`).
- **Sitemap lastmod** is real (article `modified`/`date`, constants for home/FAQ) instead of "today"; `changefreq`/`priority` dropped.
- `robots.txt` blocks `/ip` precisely (`/ip$`, `/ip/`, `/ip_calculator.php`) instead of as a prefix.
- A country-only API result no longer draws a pin at the country centroid; the map says the city is unknown.

#### Added
- **Self-hosted Iran map** (`assets/data/iran-map.json`, `assets/data/iran-cities.json`, `includes/data/iran-provinces.php`, `scripts/build-iran-map.py`): 31 provinces (geoBoundaries ADM1, OpenStreetMap/ODbL, credited) and 156 cities; province highlight and zoom, city pin, precision-aware, GPS to province and nearest city, light/dark aware, touch friendly.
- `includes/iran.php`: province/city matching, location precision, Persian operator directory (MCI, Irancell, RighTel, TCI, Shatel, hosting, education, ...), CIDR range calculator, inline SVG flag for Iran (Windows has no flag emoji), Persian currency names.
- More from the ipdata response on the homepage: location precision, operator and connection type, network range, local time and live clock, bogon and blocklist checks, VPN/datacenter and time-zone-mismatch hints, CGNAT note for mobile users, private-IP hint linking to the router guide.
- Shared `includes/partials/header.php` / `footer.php` / `theme-init.php`, used by home, blog, FAQ and 404; skip link, navigation, sitewide internal links to the main guides.
- `SEO-AUDIT.md`: timeline, ranked diagnosis, recovery and monitoring checklist.

#### Changed
- Rewrote `assets/css/site.css` and `assets/js/site.js` (theme follows the OS, mobile tab navigation, container-query map labels, reduced-motion support, no opacity-0 entrance animations).
- New Persian and English homepage titles, descriptions and hero copy aimed at the real query variants (`ای پی من`, `ایپی من`, `آیپی من`).
- `ONLINE_MAP_ENABLED` now controls only the lazy world map for non-Iranian visitors; READMEs and `.env.sample` updated.
- CSS/JS/JSON are cached for 30 days (URLs carry `?v=<mtime>`).
- `includes/partials/map-widget.php` is no longer used and can be removed.

### Added
- **10 new in-depth bilingual (fa + en) blog articles**, ~800–950 words each (the previous articles averaged ~350), aimed at high-demand queries: `how-to-change-your-ip-address`, `router-login-192-168-1-1`, `can-ip-reveal-your-location`, `what-is-cgnat`, `subnet-mask-cidr-explained`, `what-is-dns`, `what-is-port-forwarding`, `check-vpn-ip-dns-webrtc-leak`, `ping-and-traceroute-guide`, `ip-address-vs-mac-address`. The blog now has 28 articles per language and the sitemap lists 62 URLs.
- **Table of contents + heading anchors on every article** (`addHeadingAnchors()` in `includes/helpers.php`, `blog.php`): each `<h2>` gets a stable id and articles with 3+ sections show a jump-link table of contents (also helps Google show "jump to" links under the result).
- **Topical related-article links** (`relatedArticleSlugs()`): each registry entry can list a hand-picked `related` cluster; the rest fall back to articles in the same `section`, then newest first. Replaces "the next 3 in registry order", which linked unrelated topics. All 28 articles now have keywords + a section, and a curated `related` list.
- **Byline and reading time** on articles (visible author link, `timeRequired` in the `Article` JSON-LD); `wordCount` in the JSON-LD is now correct for Persian too (`countWords()`; `str_word_count()` ignored Persian entirely).
- **Crawlable explainer on the homepage** (`includes/partials/home-guide.{fa,en}.php`): "what does this page tell you", "why is this IP different from my router's", "what can you do with it" — real text for the head queries, with 18 internal links into the article clusters. The homepage blog teaser now shows 6 articles instead of 3.
- 7 new FAQ entries per language (public vs private IP, can someone find my address, why does my IP change, how to change it, is my VPN working, IPv4 vs IPv6, `curl show-ip.ir`). The homepage shows and marks up the first 7; `/faq` has all 14.
- `ItemList` structured data on the blog index, section label on each blog card, `og:image:alt` on blog/FAQ pages, `twitter:*` tags on the FAQ page, `Organization` (with logo) as the homepage `WebSite` publisher.
- **Offline IP-to-country fallback** (`includes/offline-geoip.php`, `includes/data/ip-country.bin`, `includes/country-info.php`): whenever ipdata.co can't be reached — kill switch on, rate budget hit, every key exhausted, or a network failure — the site now shows the visitor's country, continent, flag, and (where NirSoft's data includes it) the ISP/owner name, from a local ~43k-range binary index built from NirSoft's public "major IP blocks by country" tables. The map (`includes/partials/map-widget.php`, shared with the normal path) also renders in this case, pinned to the country's capital at a zoomed-out level so it doesn't imply city-level precision it doesn't have. Rebuild the index with `php includes/data/build-ip-country-index.php`.
- **Emergency lookup kill switch** (`IPDATA_LOOKUP_ENABLED` in `.env`): set to `false` to instantly stop all fresh ipdata.co calls site-wide — no redeploy needed — while still serving cached results and the new offline-country fallback. Meant for stopping quota loss immediately during a scraping/abuse incident.
- **Online map via Leaflet + OpenStreetMap** (`assets/js/site.js`, `index.php`, `ONLINE_MAP_ENABLED` in `.env`): the self-hosted static SVG map is now backed by a real interactive Leaflet map with OSM tiles — no API key needed, dark-theme tile filter to match the theme toggle, and a live marker for the GPS ("use my precise location") button. Falls back to the old self-hosted static map automatically when disabled via `ONLINE_MAP_ENABLED=false` or when the Leaflet script fails to load, so the site never depends on it being reachable.
- **Site-wide API call budget** (`apiCallBudgetAvailable()` in `includes/ipdata.php`, `IPDATA_CALL_BUDGET_PER_MIN`, default `15`/min): a rolling per-minute cap on fresh (cache-miss) ipdata.co calls, as a last-resort circuit breaker against traffic spikes or a distributed scraper (many genuinely different source IPs) draining the whole key pool.
- **Self-cleaning IP-lookup cache** (`gcIpDataCache()` in `includes/ipdata.php`): expired entries in `.cache/ipdata/` are now swept automatically (about once an hour, gated by a marker file) instead of accumulating forever — the directory had grown to ~89k files / 386 MB with no cleanup path.
- **3 new bilingual blog articles**: why IP-based geolocation shows the wrong city (`ip-geolocation-accuracy`), what an ASN is (`what-is-asn`), and proxy vs VPN vs Tor (`proxy-vs-vpn-vs-tor`) — each cross-linked from the data it explains (map, ASN chip, security-status flags).
- **API-key pool with automatic failover** (`includes/ipdata.php`, `includes/config.php`): `IPDATA_API_KEYS` accepts a comma/space-separated list of ipdata.co keys. `fetchIpDataMulti()` rotates to the next key instantly when one is rejected for quota/auth/rate-limit reasons (403/401/429 or a "quota exceeded" message). The legacy single `API_KEY` / `IPDATA_API_KEY` is still honored and merged into the pool.
- **On-disk IP-lookup cache** (`fetchIpDataCached()`, `.cache/ipdata/`, gitignored): each IP is cached for `IPDATA_CACHE_TTL` seconds (default 1800). Repeat visits are served in ~3 ms and consume zero API quota. `.htaccess` blocks direct access to `.cache`, `.env`, `.git`.
- **4 new bilingual blog articles** targeting high-intent Persian search queries: "آی‌پی من چیست" + reading the lookup result, getting a static IP from Iranian ISPs (with `HowTo` rich-result schema), reducing ping in online games, and checking/fixing IP blacklisting.
- **Blog SEO**: `article:published_time` / `article:modified_time` / `article:author` / `article:section` / `article:tag` OG tags, `og:locale:alternate`, `twitter:*` tags, optional per-article `keywords` meta, `Article` JSON-LD enriched with `dateModified`, `articleSection`, `keywords`, `wordCount`, `ImageObject`; opt-in `HowTo` JSON-LD for step-by-step guides.
- Jalali (Shamsi) publish/update dates with Persian digits on the Persian blog (`jalaliDate()`, `displayDate()` in `includes/helpers.php`); dates now also shown on blog listing cards.
- `blog-meta.*.php` entries support optional `modified`, `keywords`, `section`, `howto` keys; `sitemap.php` uses `modified ?? date` for `lastmod`.
- `content-visibility:auto` on below-the-fold sections and a `prefers-reduced-motion` block in `site.css`.
- Dynamic XML sitemap (`sitemap.php`, served at `/sitemap.xml` via `.htaccess` rewrite): built from the `includes/blog-meta.*.php` registry so new articles and updated dates appear automatically instead of being hand-maintained. Emits reciprocal `hreflang` (`fa-IR`, `fa`, `en`, `x-default`) per URL. The static `sitemap.xml` file was removed.
- Custom styled 404 page (`404.php`, wired via `ErrorDocument 404`): bilingual, `noindex, follow`, with links back to home/blog/FAQ. The local dev router serves the same page for unknown paths.
- Canonical-host redirect in `.htaccess`: `www.show-ip.ir` → `show-ip.ir` (301) to avoid duplicate-content signals.
- `Strict-Transport-Security` (HSTS) response header, now that HTTPS is consistently enforced.
- `X-Robots-Tag: noindex` header on the `/ip` plain-text response (belt-and-braces alongside the existing `robots.txt` disallow).
- `hreflang="fa"` alternate (in addition to `fa-IR`) on the home, FAQ, and blog pages, covering Persian speakers outside Iran.
- Persian display names for API-returned geo values (`includes/geo-fa.php`): country names (all ISO 3166-1 codes) and continent names always localize on the Persian site; region/city localize for all 31 Iranian provinces, ~100 Iranian cities, and ~80 common world/VPN-hub cities — e.g. `Tehran` now renders as `تهران` instead of passing the API's English string straight through. Falls back to the original English value when no translation is known.
- Blog system (`blog.php`, `includes/blog/`, `includes/blog-meta.*.php`): 15 bilingual articles on IP/networking fundamentals, per-OS "find your IP" guides, and Iran-specific practical guides, cross-linked from the homepage, FAQ, and each other.
- RSS feed (`/feed`, `/en/feed` — `rss.php`) for the blog, with `<link rel="alternate" type="application/rss+xml">` discovery tags.
- Security-check summary: a CSS-only donut ring showing checks-passed alongside a plain-language sentence, and hover tooltips explaining what each threat flag (Tor, proxy, datacenter/VPN, etc.) actually means.
- Subtle ambient background gradient and a pulsing ring on the IP badge icon.
- `code-chip` styling for short technical codes (country code, ASN) shown next to their translated labels.

### Fixed
- **The FAQ (and its `FAQPage` structured data) still said the map makes no requests to external map services**, which stopped being true when the Leaflet/OpenStreetMap map was added. The answer now says the browser loads tiles from OpenStreetMap (so they see the visitor's IP and the viewed area) and that a built-in static map is the fallback; the GPS coordinates still never reach this site's server.
- **Some visitors were shown ArvanCloud's IP instead of their own** (`includes/config.php`): the trusted-proxy list was missing five edge ranges from ArvanCloud's official `ips.txt` (`178.131.120.48/28`, `94.101.183.0/28`, `78.157.36.112/28`, `95.38.61.80/28`, `193.24.119.0/29`). Requests that reached the origin through one of those edge nodes failed the trust check, so `Ar-Real-Ip`/`X-Forwarded-For` were ignored and the edge's own address was reported. Ranges added; re-check against https://www.arvancloud.ir/en/ips.txt now and then.
- **`getClientIp()` trusted client-supplied `X-Forwarded-For`/`X-Real-IP` unconditionally** (`includes/helpers.php`, `includes/config.php`): anyone could send a different fake IP on every request, forcing a cache miss and a real ipdata.co call each time — the likely cause of API quota draining much faster than actual traffic would suggest. These headers (plus `Ar-Real-Ip`/`CF-Connecting-IP`) are now only trusted when the request's real TCP peer is a known reverse proxy (`APP_TRUSTED_PROXIES`, defaulting to ArvanCloud's published edge ranges, extendable via `TRUSTED_PROXIES`).
- **Bot/crawler traffic was running a live geolocation lookup for the crawler's own IP** on every page render (`isBotClient()` in `includes/helpers.php`, used in `index.php`): search engines, uptime monitors and similar automated clients now get the full HTML page (still good for SEO) without ever calling the ipdata.co API — geolocating a crawler's own IP was pure quota waste nobody used.
- `Permissions-Policy: geolocation=()` in `.htaccess` blocked the page's own "use my precise location" button in browsers that enforce Permissions-Policy, even for same-origin use — changed to `geolocation=(self)`.
- `.htaccess` had no rewrite rules for `/blog`, `/blog/{slug}`, `/en/blog`, or `/en/blog/{slug}` — every blog link on the site, and every blog URL already listed in `sitemap.xml`, 404'd on a real Apache server.
- `robots.txt` now disallows the plain-text `/ip` endpoint so it isn't crawled/indexed as thin duplicate content.

### Changed
- **Expanded the 11 older (July 2026) blog articles from ~170–520 words to ~800–1,000 words each, in both Persian and English**, so they no longer read as thin content: `find-ip-address-windows` / `-linux` / `-mac` / `-android` / `-iphone` (local vs public IP, command-line variants, adapter/interface names, troubleshooting for `169.254.x.x`, "IP keeps changing", Private Relay / randomized MAC, FAQ), `how-to-hide-your-ip` (who sees your IP, comparison table, what hiding does not do, verification steps), `ipv4-vs-ipv6` (IPv6 shortening rules and ranges, dual-stack, privacy/security), `private-vs-public-ip` (RFC 1918 ranges, NAT worked example, WAN-vs-public check for CGNAT), `static-vs-dynamic-ip` (DHCP reservation, dynamic DNS, use-case table), `how-vpn-changes-your-ip` (who-sees-what table, protocols, kill switch, detection signals) and `what-is-an-ip-address` (address types, how DHCP assignment works, allocation hierarchy). All follow the newer articles' structure (3+ `<h2>` sections, tables/lists, FAQ, "Key takeaways") and link only to existing slugs. Their registry entries now carry `'modified' => '2026-10-19'`, so the sitemap `lastmod` and the `Article` JSON-LD `dateModified` update.
- Article `<title>` only gets the ` | Show-IP.ir` suffix when the whole title still fits a search-result line (~65 chars); longer titles keep their full wording instead of being truncated by Google.
- Blog index meta descriptions shortened to fit the ~160-character snippet limit and updated for the new topics; the FAQ page's `og:type` is now `website` (was `article`).
- Calculator, CLI and (when shown) location/network cards on the homepage use real `<h2>` headings (same look) so the page has a proper heading outline.
- Preload `Vazirmatn-Regular` (body text) alongside `Vazirmatn-Bold` instead of `Vazirmatn-Black`, so the most-used weight is available on first paint.
- The 780 KB self-hosted world map now loads with `decoding="async" fetchpriority="low"` so it never competes with above-the-fold content.

### Removed
- **The `/json` (`?format=json`) API endpoint**: `curl show-ip.ir/json` no longer works. `curl show-ip.ir` and `/ip` (plain-text IP) are unaffected.

## [1.0.0] — 2026-07-24

First tagged release. The project was rebuilt from a working prototype into a complete, bilingual, privacy-focused IP lookup tool.

### Added
- Full English translation of the entire site (`/en`, `/en/faq`), hand-written per string and per FAQ answer — Persian (`/`) remains the default.
- `hreflang` (`fa-IR`, `en`, `x-default`) and per-language `canonical` tags, translated meta/OG/Twitter tags, per-language JSON-LD, and a `sitemap.xml` with cross-linked language entries.
- Fully self-hosted world map (SVG) replacing the OpenStreetMap iframe embed, which was frequently slow or blocked for Iranian visitors. Marker position is computed from latitude/longitude with a simple equirectangular projection, verified against 20+ real-world cities.
- Opt-in precise geolocation via `navigator.geolocation` — coordinates are rendered client-side only and never sent to any server.
- Automatic light/dark theme based on the visitor's local time (light 6am–6pm, dark otherwise), overridable via a manual toggle persisted in `localStorage`.
- Bilingual error messages in the subnet calculator backend (`ip_calculator.php`).
- New OG share images (`og-image.png`, `og-image-en.png`) matching the redesigned UI, rendered from the site's own brand assets and fonts.
- `APP_VERSION` constant, shown in the footer and in the `WebApplication` JSON-LD (`softwareVersion`).
- `CHANGELOG.md` and a bilingual `README.md` / `README.en.md`.

### Changed
- Complete UI redesign: replaced the dark neon "cyber" theme with a clean, light-first UI (indigo/teal accent, matching the existing logo), with an optional dark theme.
- Simplified environment loading: removed the `vlucas/phpdotenv` Composer dependency in favor of a small built-in `.env` parser — no more `vendor/`, `composer.json`, or `composer.lock`.

### Fixed
- World map marker misalignment caused by a mismatch between the map SVG's declared `width`/`height` and its internal `viewBox`, which made browsers silently letterbox the map content and shift every marker off its true position.
- Language detection now also reads the `/en` URL path directly (not just the `lang` query parameter), so it keeps working even on servers where the `.htaccess` rewrite rules for `/en` aren't applied.
- `faq.php` previously loaded no client-side JavaScript at all, so it had no working theme toggle; it's now consistent with the home page.

### Removed
- Dead files: `functions.php` (unused duplicate of `includes/helpers.php`), root-level `site.css`/`site.js` (unused duplicates of the `assets/` versions), `Dockerfile`.
