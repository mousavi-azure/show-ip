<?php
declare(strict_types=1);

/**
 * CLI maintenance script — rebuilds includes/data/ip-country.bin from
 * NirSoft's "major IP blocks by country" tables (nirsoft.net/countryip/).
 * Run it occasionally (their data updates a few times a year) with:
 *
 *   php includes/data/build-ip-country-index.php
 *
 * Not run automatically by the site — this is an offline, last-resort
 * fallback for when ipdata.co is unreachable, not the primary data source.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only.');
}

require __DIR__ . '/../offline-geoip.php'; // for the OFFLINE_GEOIP_OWNER_LEN constant

$codes = require __DIR__ . '/../country-info.php';
$codes = array_keys($codes);
sort($codes);

$records = [];
$fetched = 0;
$skipped = 0;

foreach ($codes as $code) {
    $url = 'https://www.nirsoft.net/countryip/' . strtolower($code) . '.csv';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (show-ip.ir offline-geoip index builder)',
    ]);
    $csv = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($csv === false || $status !== 200 || $csv === '') {
        fwrite(STDERR, "skip $code (HTTP $status)\n");
        $skipped++;
        continue;
    }
    $fetched++;

    foreach (preg_split('/\r?\n/', $csv) as $line) {
        if ($line === '') {
            continue;
        }
        // Columns: From IP, To IP, Total IPs, Assign Date, Owner — none of
        // NirSoft's owner names contain a comma, so a plain split is safe.
        $parts = explode(',', $line);
        if (count($parts) < 2) {
            continue;
        }
        $start = ip2long(trim($parts[0]));
        $end = ip2long(trim($parts[1]));
        if ($start === false || $end === false || $end < $start) {
            continue;
        }
        $owner = isset($parts[4]) ? trim(trim($parts[4]), '"') : '';
        $records[] = [$start < 0 ? $start + 4294967296 : $start, $end < 0 ? $end + 4294967296 : $end, $code, $owner];
    }

    usleep(100000); // be polite — small delay between requests
}

usort($records, static fn($a, $b) => $a[0] <=> $b[0]);

$out = '';
foreach ($records as [$start, $end, $code, $owner]) {
    $out .= pack('NNa2a' . OFFLINE_GEOIP_OWNER_LEN, $start, $end, $code, substr($owner, 0, OFFLINE_GEOIP_OWNER_LEN));
}

$outFile = __DIR__ . '/ip-country.bin';
file_put_contents($outFile, $out);

fwrite(STDOUT, sprintf(
    "Done. Countries fetched: %d, skipped: %d. Records: %d. Wrote %s (%d bytes).\n",
    $fetched,
    $skipped,
    count($records),
    $outFile,
    strlen($out)
));
