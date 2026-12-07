<?php
declare(strict_types=1);

/**
 * Shared map markup — used both for a real (city-precision) location and
 * for the offline country-level fallback (see includes/offline-geoip.php).
 * Included, not required, so it shares the caller's scope: $useOnlineMap,
 * $mapLeftPct, $mapTopPct, $cityDisplay, $osmLink, $isOffline, $translations
 * must already be set.
 *
 * @var array<string,string> $translations
 */

$markerTitle = $isOffline
    ? t('Approximate country location', $translations)
    : t('IP-based location', $translations) . ': ' . $cityDisplay;
?>
<div class="map-shell">
    <div class="map-widget" id="mapWidget" data-online-map="<?= $useOnlineMap ? '1' : '0' ?>">
        <?php if (!$useOnlineMap): ?>
        <img class="map-img" src="/assets/img/world-map.svg" alt="<?= e(t('Map Alt', $translations)) ?>" loading="lazy" decoding="async" fetchpriority="low" width="940" height="477">
        <div class="map-graticule" aria-hidden="true"></div>
        <?php if ($mapLeftPct !== null): ?>
        <button type="button" class="map-marker map-marker-ip" id="ipMarker"
                style="left:<?= $mapLeftPct ?>%;top:<?= $mapTopPct ?>%"
                title="<?= e($markerTitle) ?>">
            <?= icon('pin') ?>
        </button>
        <?php endif; ?>
        <button type="button" class="map-marker map-marker-gps" id="gpsMarker" hidden title="<?= e(t('Your precise location', $translations)) ?>">
            <span class="pulse" aria-hidden="true"></span><?= icon('crosshair-gps') ?>
        </button>
        <?php endif; ?>
    </div>
    <div class="map-legend">
        <?php if ($mapLeftPct !== null): ?>
        <span class="map-legend-item"><span class="map-legend-swatch ip"></span> <?= $isOffline ? e(t('Approximate country location', $translations)) : e(t('IP-based location', $translations)) ?></span>
        <?php endif; ?>
        <span class="map-legend-item" id="gpsLegend" hidden><span class="map-legend-swatch gps"></span> <?= e(t('Your precise location', $translations)) ?></span>
    </div>
</div>
<div class="map-actions">
    <button type="button" class="btn-pill" id="geoBtn">
        <?= icon('crosshair-gps') ?> <?= e(t('Use my precise location', $translations)) ?>
    </button>
    <?php if ($osmLink !== null): ?>
        <a class="btn-pill alt" href="<?= e($osmLink) ?>" target="_blank" rel="noopener">
            <?= icon('external') ?> <?= e(t('Open in OpenStreetMap', $translations)) ?>
        </a>
    <?php endif; ?>
    <span class="geo-status" id="geoStatus" hidden></span>
</div>
<p style="color:var(--text-muted);font-size:.76rem;margin-top:10px;line-height:1.8;">
    <?= icon('info') ?>
    <?= $useOnlineMap
        ? e(t('Map tiles are loaded from OpenStreetMap. Precise location uses your browser only and is never sent anywhere.', $translations))
        : e(t('Map is self-hosted; nothing is loaded from external map servers. Precise location uses your browser only and is never sent anywhere.', $translations)) ?>
</p>
