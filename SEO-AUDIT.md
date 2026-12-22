# SEO audit and rebuild notes: show-ip.ir

Written 2026-12-06 from the Search Console exports (Performance + Coverage, 5 Sep – 4 Dec 2026), the git history, and a live crawl of the site as Googlebot. Nothing here has been committed or deployed.

> **Honest caveat up front.** Search Console shows *what* happened, not *why*. The diagnosis below is a ranked set of causes that fit the evidence. Two of them are provable defects that I fixed; none can be proven to be *the* cause. Judge the result by the recovery checklist in section 5, not by this document.

---

## 1. What the data shows

| Phase | Dates | Clicks/day | Impressions/day | Avg position |
|---|---|---|---|---|
| Growth | 5 Sep – 15 Oct | 14 → ~80 | 790 → ~2,450 | 11.8 → 6.0 |
| **Cliff** | 16 – 20 Oct | 83 → 24 → 7 | 2,480 → 1,107 → 358 | 6.0 → 9.6 |
| Flicker | 21 Oct – 5 Nov | 5 – 92 | 190 – 3,090 | 6 – 22 |
| **Spike** | 6 – 11 Nov | **330 – 522** | 6,600 – 10,000 | **4.7 – 5.6** |
| Collapse | 12 Nov – 4 Dec | 4 – 27 | 240 – 640 | 8 → ~30 |

- 94% of clicks come from Iran, 74% from mobile. Top query: `192.168.1.1` (1,257 clicks). Top page: the homepage (2,199 clicks), then `/blog/router-login-192-168-1-1` (1,800).
- Indexed pages went 42 → 45 → 60. "Not indexed" jumped 8 → 18 on **17 Oct**, the day after the cliff. Coverage lists 5 "Page with redirect" and 7 "Crawled – currently not indexed".
- **The 6–11 Nov spike matters.** Google ranked this site at position ~4.7 and sent 6× the old baseline for six days. So this is not a permanent manual penalty or a dead domain. Something intermittent keeps flipping the site between "good" and "bad". Intermittent failures usually come from what the crawler is served, from field performance data, or from a site-wide quality score that is being recomputed.

## 2. Diagnosis, ranked

### A. Googlebot was served an error page instead of the homepage (proven defect, likely contributor)
`isBotClient()` made every crawler skip the IP lookup, and the page then rendered a "Bot Lookup Skipped" warning with no IP, location or data. I confirmed this by fetching the old homepage with a Googlebot user agent. The same commit that introduced it (`1552e87`, 16 Sep) is the commit that added the CDN map in B. Googlebot therefore indexed a thin page with an error banner as the site's most important URL. It re-crawls gradually, which fits a delayed, site-wide demotion about a month later.
**Fix:** crawlers now get exactly the same page as users. Their IP is resolved with the offline country database (no API quota used), and the IP is always shown even if a lookup fails.

### B. Render-blocking third-party map assets (proven defect, plausible contributor)
The 16 Sep commit loaded Leaflet CSS/JS from `cdnjs.cloudflare.com` in `<head>` and map tiles from `openstreetmap.org`. From Iran these are often slow or unreachable, which hurts LCP and INP in real-user (CrUX) data. CrUX is a 28-day rolling window, so a 16 Sep change would reach "poor" status around mid-October, close to the 16 Oct cliff. I could not check this: the Core Web Vitals report was not in the exports. **Please look at it** (Search Console → Experience → Core Web Vitals → Mobile).
**Fix:** Iran uses a self-hosted SVG map (one 53 KB JSON, no third party). Leaflet is loaded only for visitors outside Iran, only when the map scrolls into view, never in `<head>`.

### C. Mass publication on 16–19 Oct on top of thin older articles (hypothesis, medium confidence)
Ten long articles were added in four days, bilingual (so 20 URLs), on top of ~15 older articles averaging ~350 words, all on a very similar template and all cross-linking each other. A site-wide quality re-evaluation is a classic response to that, and the on/off swings (spike, then collapse) look like a score being recomputed. Timing matches the cliff exactly, which is also why I cannot separate C from A and B: all three changed within about a month.
**Mitigation:** no new articles for now (see section 6). Existing articles and their URLs were left untouched; the footer now links sitewide to the main guides so the pages that earn clicks get the internal links.

### D. Duplicate URL variants and a dishonest sitemap (proven, lower weight)
`/index.php`, `/faq.php`, `/blog.php` and trailing-slash URLs (`/blog/`, `/en/`) all returned 200 with the same content. The sitemap claimed `lastmod = today` for the homepage on every request, a signal Google learns to ignore.
**Fix:** 301 redirects in `.htaccess`, honest `lastmod` values in `sitemap.php`.

### E. Things I cannot see from here
- Whether a Google core or spam update landed on 16 Oct or 12 Nov. Check the Google Search Status Dashboard for those dates.
- Whether ArvanCloud (WAF, "under attack" mode, geo rules) is challenging Googlebot's foreign IPs. This is a common cause of intermittent failures for Iran-hosted sites. Check ArvanCloud firewall logs for Googlebot and `Crawl stats` in Search Console (Settings → Crawl stats: look for 403/429/5xx spikes and slow response times around 16 Oct and 12 Nov).

---

## 3. What I changed

**New map (the main product change)**
- Iran: 31 province outlines (geoBoundaries ADM1, derived from OpenStreetMap, ODbL, credited on the page) and 156 cities, drawn client-side as one SVG. Files: `assets/data/iran-map.json`, `assets/data/iran-cities.json`; rebuild with `scripts/build-iran-map.py`.
- Highlights and zooms to the visitor's province, pins the city when the lookup is city-precise, and shows **no pin** when the API only knows the country (ipdata returns the country centroid at 32,53 for many Iranian IPs; showing a pin there is a lie). The page says so in plain words.
- "Use my precise location" maps GPS to province and nearest city, fully offline.
- Outside Iran: Leaflet + OSM, lazy-loaded, with a text/button fallback.

**More from the ipdata response, and Iran-specific detail** (`includes/iran.php`)
- Location precision badge, province/city name normalisation, Persian operator names (MCI, Irancell, RighTel, TCI, Shatel, …) with connection type (mobile / fixed / infrastructure / hosting / education), CIDR range calculator for the visitor's block, local time and clock, bogon and blocklist checks, VPN/datacenter and time-zone-mismatch hints, CGNAT note for mobile users, Persian currency names.
- The `count` and `_cache` fields are no longer shown.

**UI/UX** (`assets/css/site.css`, `assets/js/site.js`, `includes/partials/`)
- Rewritten stylesheet and script. Light/dark follows the OS (saved choice wins), sticky header with real navigation, mobile tab-bar navigation, skip link, focus states, reduced-motion support.
- One shared header/footer for home, blog, FAQ and 404. The footer carries sitewide internal links to the pages that earn clicks.
- Homepage: IP hero card with copy button, summary chips, insights, location + map, network, security and device cards, calculator, CLI, FAQ, blog teaser. Persian meta title and description now cover the actual query variants (`ای پی من`, `ایپی من`, `آیپی من`).

**Technical SEO**
- `.htaccess`: 301s for `/index.php`, `/faq.php`, `/blog.php` and trailing slashes; JSON/CSS/JS cache for 30 days (all are versioned with `?v=`); `X-Robots-Tag: noindex` on the calculator endpoint.
- `robots.txt`: `/ip` is blocked precisely (`/ip$`, `/ip/`, `/ip_calculator.php`) rather than as a prefix.
- `sitemap.php`: real `lastmod` dates, no `changefreq`/`priority`.
- `ONLINE_MAP_ENABLED` now means "allow the lazy world map"; `.env.sample`, `config.php` and both READMEs were updated.

---

## 4. Deploy checklist

Upload **all** of these (several are new files that do not exist on the server):

```
assets/css/site.css            assets/js/site.js
assets/data/iran-map.json      assets/data/iran-cities.json
includes/iran.php              includes/data/iran-provinces.php
includes/partials/*            includes/helpers.php   includes/icons.php
includes/i18n.fa.php           includes/i18n.en.php   includes/config.php
index.php  blog.php  faq.php  404.php  sitemap.php
.htaccess  robots.txt
```

Then:
1. Open `https://show-ip.ir/` and `https://show-ip.ir/en`, check the map renders and there are no console errors.
2. Purge the ArvanCloud cache so Googlebot does not get the old HTML.
3. `curl -sA "Googlebot/2.1" https://show-ip.ir/ | grep -c "Bot Lookup"` should print `0`.
4. `curl -sI https://show-ip.ir/index.php` and `https://show-ip.ir/blog/` should each return one 301 to the clean URL (no redirect chain, no loop).

`includes/partials/map-widget.php` is an old, now unused file; it can be deleted from the server.

---

## 5. Recovery checklist (do these after deploying)

1. **URL Inspection → "Test live URL" → "View crawled page"** for `/` and `/en`. The rendered HTML should show the IP, the hero and the map container, with no error banner. Then **Request indexing** for both.
2. **Sitemaps**: resubmit `https://show-ip.ir/sitemap.xml`.
3. **Coverage**: press "Validate fix" on the 5 "Page with redirect" URLs once the 301s are live (they are legitimate redirects, but the validation clears the flag).
4. **Core Web Vitals (mobile)**: record the status now. CrUX takes 28 days to move, so expect the effect to show from about 4 Jan.
5. **Crawl stats / ArvanCloud logs**: confirm Googlebot gets 200s from all its IP ranges, not 403/429/captcha.
6. **PageSpeed Insights** on `/` for mobile: target LCP under 2.5 s from a throttled connection.
7. **Watch for 2–4 weeks.** Because the traffic has been flipping, a single good day proves nothing. Judge by the weekly average of clicks and by average position for `ای پی من`, `آی پی من`, `192.168.1.1`.

If clicks do not recover within about 4–6 weeks after Google has re-crawled the homepage, the likelier cause is the site-wide quality assessment (C), and the next step is content consolidation, not more tooling.

---

## 6. Content strategy (recommendations, not done)

- **Pause new articles.** Fix the technical layer first, so any recovery can be attributed.
- **Protect the winners.** `router-login-192-168-1-1` (4.9 avg position, 6.8% CTR), `get-static-ip-iran`, `whats-my-ip-iran` carry most of the blog's traffic. Improve them in place (brand-by-brand router login table, screenshots, a factual "last verified" date); do not rename their URLs.
- **Consolidate the thin tail.** Articles under ~500 words that earn no clicks (e.g. several of the per-OS "find your IP" pages) are candidates to merge into one strong guide with 301s, rather than 25 near-identical pages.
- **English titles/descriptions** for `can-ip-reveal-your-location` (position 3.4, but 0.75% CTR) and `check-ip-blacklist` have room for a better snippet.
- Search demand is Iranian and Persian: operator-specific static IP pages (Irancell, MCI, RighTel, Shatel) show the best CTR (15%) and are the natural next topic cluster *once* recovery is confirmed.

## 7. Known limitations

- City coordinates for the 156 Iranian cities are accurate to roughly ±0.05°, which is fine for a province-scale map but not for navigation.
- The operator directory matches ASN names with patterns; a new or renamed operator falls back to the raw ASN name.
- ipdata often returns only the country for Iranian IPs. That is a limit of IP geolocation itself, not of the site; the page now says so instead of drawing a misleading pin.
- Province outlines are simplified (≈4,400 points) to keep the file small.
