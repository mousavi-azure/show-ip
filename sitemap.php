<?php
declare(strict_types=1);

/**
 * Dynamic XML sitemap. Served at /sitemap.xml via the .htaccess rewrite.
 * Static pages are listed explicitly; blog articles are pulled from
 * includes/blog-meta.en.php (the canonical registry) so new articles and
 * updated dates appear automatically — no hand-editing.
 *
 * Every URL is emitted in both languages with reciprocal hreflang links
 * (fa-IR, fa, en, x-default), matching the <link rel="alternate"> tags in
 * the page <head>s.
 */

require_once __DIR__ . '/includes/config.php';

/** @var array<string,array{title:string,description:string,excerpt:string,date:string}> $articles */
$articles = require __DIR__ . '/includes/blog-meta.en.php';

// Honest lastmod values only. Google ignores lastmod for a site once it has
// seen it claim "changed today" on every URL, so nothing here is derived from
// the current date or from file mtimes (a deploy touches every file).
//  - Articles: their own 'modified' (or 'date') from the registry.
//  - Blog index: the newest article date.
//  - Home / FAQ: bump these two constants when their content really changes.
const SITEMAP_HOME_LASTMOD = '2026-12-22';
const SITEMAP_TOOLS_LASTMOD = '2026-12-22';
const SITEMAP_FAQ_LASTMOD  = '2026-12-06';

$lastmodOf = static fn(array $a): string => $a['modified'] ?? $a['date'];
$dates = array_filter(array_map($lastmodOf, $articles));
$blogLastmod = $dates ? max($dates) : SITEMAP_HOME_LASTMOD;

/**
 * Each entry: [fa path, en path, lastmod]. (changefreq/priority are ignored
 * by Google and Bing, so they are not emitted.)
 */
$entries = [
    ['/',     '/en',      SITEMAP_HOME_LASTMOD],
    ['/faq',  '/en/faq',  SITEMAP_FAQ_LASTMOD],
    ['/blog', '/en/blog', $blogLastmod],
    ['/about', '/en/about', SITEMAP_TOOLS_LASTMOD],
    ['/tools', '/en/tools', SITEMAP_TOOLS_LASTMOD],
];

foreach (array_keys(require __DIR__ . '/includes/tools-meta.php') as $slug) {
    $entries[] = ['/tools/' . $slug, '/en/tools/' . $slug, SITEMAP_TOOLS_LASTMOD];
}

foreach ($articles as $slug => $a) {
    $entries[] = ['/blog/' . $slug, '/en/blog/' . $slug, $lastmodOf($a)];
}

header('Content-Type: application/xml; charset=utf-8');

$xml = new XMLWriter();
$xml->openMemory();
$xml->setIndent(true);
$xml->startDocument('1.0', 'UTF-8');
$xml->startElementNs(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
$xml->writeAttributeNs('xmlns', 'xhtml', null, 'http://www.w3.org/1999/xhtml');

$alt = static function (XMLWriter $xml, string $hreflang, string $href): void {
    $xml->startElement('xhtml:link');
    $xml->writeAttribute('rel', 'alternate');
    $xml->writeAttribute('hreflang', $hreflang);
    $xml->writeAttribute('href', $href);
    $xml->endElement();
};

foreach ($entries as [$faPath, $enPath, $lastmod]) {
    $faUrl = APP_URL . $faPath;
    $enUrl = APP_URL . $enPath;

    foreach ([$faUrl, $enUrl] as $loc) {
        $xml->startElement('url');
        $xml->writeElement('loc', $loc);
        $alt($xml, 'fa-IR', $faUrl);
        $alt($xml, 'fa', $faUrl);
        $alt($xml, 'en', $enUrl);
        $alt($xml, 'x-default', $faUrl);
        $xml->writeElement('lastmod', $lastmod);
        $xml->endElement();
    }
}

$xml->endElement(); // urlset
$xml->endDocument();

echo $xml->outputMemory();
