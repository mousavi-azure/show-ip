<?php
declare(strict_types=1);

/**
 * Last-resort offline IP -> country lookup, used only when ipdata.co is
 * unreachable (all keys exhausted, kill switch on, rate budget hit, or a
 * network failure) — so a visitor still sees *something* instead of a bare
 * error. Backed by a static binary index built from NirSoft's "major IP
 * blocks by country" tables (https://www.nirsoft.net/countryip/, IPv4 only,
 * blocks of 4096+ addresses), which is inherently coarser and can be out of
 * date compared to a live API — country-level only, no city/ISP/ASN/threat
 * data. Refresh it with `php includes/data/build-ip-country-index.php`.
 *
 * Binary format (includes/data/ip-country.bin): sorted, fixed-width 74-byte
 * records — 4 bytes start IP (big-endian uint32), 4 bytes end IP (same),
 * 2 bytes ASCII country code, 64 bytes NUL-padded ASCII ISP/owner name
 * (empty for many ranges — not every NirSoft country file includes one;
 * names longer than 64 bytes are truncated). Binary search avoids ever
 * parsing the whole ~43k-record file into a PHP array just to answer one
 * lookup.
 */

const OFFLINE_GEOIP_RECORD_SIZE = 74;
const OFFLINE_GEOIP_OWNER_LEN = 64;

/**
 * @return array{country_code:string,country_name:string,continent_code:string,continent_name:string,emoji_flag:string,isp:string,latitude:float,longitude:float}|null
 */
function offlineCountryLookup(string $ip): ?array {
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return null; // the offline index only covers IPv4
    }
    $ipLong = ip2long($ip);
    if ($ipLong === false) {
        return null;
    }
    // ip2long() returns a signed int on 32-bit builds; normalize to unsigned.
    $ipInt = $ipLong < 0 ? $ipLong + 4294967296 : $ipLong;

    static $data = null;
    if ($data === null) {
        $file = __DIR__ . '/data/ip-country.bin';
        $data = is_readable($file) ? (string)file_get_contents($file) : '';
    }
    if ($data === '') {
        return null;
    }

    $recordSize = OFFLINE_GEOIP_RECORD_SIZE;
    $count = intdiv(strlen($data), $recordSize);
    $lo = 0;
    $hi = $count - 1;
    $code = null;
    $owner = '';

    while ($lo <= $hi) {
        $mid = intdiv($lo + $hi, 2);
        $offset = $mid * $recordSize;
        $rec = unpack('Nstart/Nend/a2code/a' . OFFLINE_GEOIP_OWNER_LEN . 'owner', substr($data, $offset, $recordSize));
        if ($rec === false) {
            break;
        }
        if ($ipInt < $rec['start']) {
            $hi = $mid - 1;
        } elseif ($ipInt > $rec['end']) {
            $lo = $mid + 1;
        } else {
            $code = strtoupper($rec['code']);
            $owner = trim(rtrim((string)$rec['owner'], "\0"));
            break;
        }
    }

    if ($code === null) {
        return null;
    }

    /** @var array<string,array{name:string,continent:string,lat:float,lng:float}> $countryInfo */
    static $countryInfo = null;
    if ($countryInfo === null) {
        $countryInfo = require __DIR__ . '/country-info.php';
    }
    $info = $countryInfo[$code] ?? null;
    if ($info === null) {
        return null;
    }

    static $continentNames = [
        'AF' => 'Africa', 'AN' => 'Antarctica', 'AS' => 'Asia', 'EU' => 'Europe',
        'NA' => 'North America', 'OC' => 'Oceania', 'SA' => 'South America',
    ];

    return [
        'country_code' => $code,
        'country_name' => $info['name'],
        'continent_code' => $info['continent'],
        'continent_name' => $continentNames[$info['continent']] ?? $info['continent'],
        'emoji_flag' => countryCodeToFlagEmoji($code),
        'isp' => $owner,
        'latitude' => $info['lat'],
        'longitude' => $info['lng'],
    ];
}

/**
 * ISO 3166-1 alpha-2 code -> flag emoji, via the regional-indicator-symbol
 * trick (each letter A-Z maps to U+1F1E6..U+1F1FF) — no lookup table needed.
 */
function countryCodeToFlagEmoji(string $code): string {
    $code = strtoupper($code);
    if (!preg_match('/^[A-Z]{2}$/', $code)) {
        return '';
    }
    $flag = '';
    for ($i = 0; $i < 2; $i++) {
        $flag .= mb_chr(0x1F1E6 + (ord($code[$i]) - 65), 'UTF-8');
    }
    return $flag;
}
