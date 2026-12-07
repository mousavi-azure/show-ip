<?php
declare(strict_types=1);

/**
 * Iran-specific enrichment for the lookup result.
 *
 * ipdata.co frequently answers Iranian addresses with country-level data only
 * (city/region null, coordinates = the country's centroid), and names the
 * operator in English. This file turns that into something useful for the
 * site's main audience: the province/city is matched against a built-in
 * table, the operator gets a Persian name and a connection type
 * (mobile / fixed / data-centre), and the precision of the location is
 * reported honestly so the map never pretends to know more than it does.
 */

/**
 * Province table: key => [Persian name, English name, Persian capital].
 * @return array<string,array{0:string,1:string,2:string}>
 */
function iranProvinces(): array {
    static $p = null;
    return $p ??= require __DIR__ . '/data/iran-provinces.php';
}

/**
 * City table shared with the browser (assets/data/iran-cities.json).
 * @return array<int,array{fa:string,en:string,lat:float,lng:float,p:string,r:int}>
 */
function iranCities(): array {
    static $c = null;
    if ($c === null) {
        $raw = @file_get_contents(dirname(__DIR__) . '/assets/data/iran-cities.json');
        $j = is_string($raw) ? json_decode($raw, true) : null;
        $c = is_array($j) && isset($j['cities']) ? $j['cities'] : [];
    }
    return $c;
}

/** Lower-case ASCII letters only: "Khorasan-e Razavi Province" -> "khorasanerazavi". */
function iranNormalizeName(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/\b(province|ostan|ostane|state|county)\b/', '', $s) ?? $s;
    return preg_replace('/[^a-z]/', '', $s) ?? '';
}

/**
 * Map the English region string a geo-IP database returns to a province key.
 * Different vendors spell Iran's provinces differently (Esfahan/Isfahan,
 * Khorasan-e Razavi/Razavi Khorasan, Azarbayjan-e Gharbi/West Azerbaijan…).
 */
function iranProvinceKey(string $region): ?string {
    $n = iranNormalizeName($region);
    if ($n === '') {
        return null;
    }
    static $alias = [
        'tehran' => 'tehran', 'teheran' => 'tehran',
        'alborz' => 'alborz', 'elburz' => 'alborz',
        'isfahan' => 'isfahan', 'esfahan' => 'isfahan', 'ispahan' => 'isfahan',
        'fars' => 'fars',
        'razavikhorasan' => 'razavi-khorasan', 'khorasanrazavi' => 'razavi-khorasan', 'khorasanerazavi' => 'razavi-khorasan',
        'khorasan' => 'razavi-khorasan',
        'northkhorasan' => 'north-khorasan', 'khorasanshemali' => 'north-khorasan', 'khorasaneshemali' => 'north-khorasan',
        'khorasanshomali' => 'north-khorasan', 'khorasaneshomali' => 'north-khorasan',
        'southkhorasan' => 'south-khorasan', 'khorasanjonubi' => 'south-khorasan', 'khorasanejonubi' => 'south-khorasan',
        'khorasanjanubi' => 'south-khorasan', 'khorasanejanubi' => 'south-khorasan',
        'eastazerbaijan' => 'east-azerbaijan', 'eastazarbaijan' => 'east-azerbaijan', 'eastazerbayjan' => 'east-azerbaijan',
        'azarbayjansharqi' => 'east-azerbaijan', 'azarbaijansharqi' => 'east-azerbaijan', 'azarbayjanesharqi' => 'east-azerbaijan',
        'azerbaijansharqi' => 'east-azerbaijan', 'azerbaijanesharqi' => 'east-azerbaijan',
        'westazerbaijan' => 'west-azerbaijan', 'westazarbaijan' => 'west-azerbaijan', 'westazerbayjan' => 'west-azerbaijan',
        'azarbayjangharbi' => 'west-azerbaijan', 'azarbaijangharbi' => 'west-azerbaijan', 'azarbayjanegharbi' => 'west-azerbaijan',
        'azerbaijangharbi' => 'west-azerbaijan', 'azerbaijanegharbi' => 'west-azerbaijan',
        'khuzestan' => 'khuzestan', 'khuzistan' => 'khuzestan', 'khozestan' => 'khuzestan',
        'kerman' => 'kerman',
        'kermanshah' => 'kermanshah', 'kermanshahan' => 'kermanshah', 'bakhtaran' => 'kermanshah',
        'kurdistan' => 'kurdistan', 'kordestan' => 'kurdistan',
        'gilan' => 'gilan', 'guilan' => 'gilan',
        'mazandaran' => 'mazandaran', 'mazenderan' => 'mazandaran',
        'golestan' => 'golestan', 'gulistan' => 'golestan',
        'semnan' => 'semnan',
        'qom' => 'qom', 'ghom' => 'qom', 'qum' => 'qom',
        'qazvin' => 'qazvin', 'ghazvin' => 'qazvin', 'kazvin' => 'qazvin',
        'zanjan' => 'zanjan',
        'markazi' => 'markazi', 'central' => 'markazi',
        'lorestan' => 'lorestan', 'luristan' => 'lorestan',
        'hamadan' => 'hamadan', 'hamedan' => 'hamadan',
        'ilam' => 'ilam', 'eilam' => 'ilam',
        'bushehr' => 'bushehr', 'bushehre' => 'bushehr', 'bushire' => 'bushehr',
        'hormozgan' => 'hormozgan', 'hormozegan' => 'hormozgan',
        'yazd' => 'yazd',
        'ardabil' => 'ardabil', 'ardebil' => 'ardabil',
        'sistanandbaluchestan' => 'sistan-baluchestan', 'sistanvabaluchestan' => 'sistan-baluchestan',
        'sistanbaluchestan' => 'sistan-baluchestan', 'sistanbaluchistan' => 'sistan-baluchestan',
        'chaharmahalandbakhtiari' => 'chaharmahal-bakhtiari', 'chaharmahalvabakhtiari' => 'chaharmahal-bakhtiari',
        'chaharmahalbakhtiari' => 'chaharmahal-bakhtiari', 'chahar mahal' => 'chaharmahal-bakhtiari',
        'kohgiluyehandboyerahmad' => 'kohgiluyeh-boyerahmad', 'kohgiluyehvaboyerahmad' => 'kohgiluyeh-boyerahmad',
        'kohgiluyehboyerahmad' => 'kohgiluyeh-boyerahmad', 'kohkiluyehandbuyerahmad' => 'kohgiluyeh-boyerahmad',
        'kohkiluyehvabuyerahmad' => 'kohgiluyeh-boyerahmad', 'kohgilouyehandboyerahmad' => 'kohgiluyeh-boyerahmad',
    ];
    if (isset($alias[$n])) {
        return $alias[$n];
    }
    // Last resort: near-miss spellings (levenshtein <= 2) against the alias list.
    $best = null;
    $bestD = 3;
    foreach ($alias as $a => $key) {
        if (abs(strlen($a) - strlen($n)) > 2) {
            continue;
        }
        $d = levenshtein($n, $a);
        if ($d < $bestD) {
            $bestD = $d;
            $best = $key;
        }
    }
    return $best;
}

/**
 * Find the built-in city entry for an English city name (spelling-tolerant),
 * optionally restricted to a province.
 * @return array{fa:string,en:string,lat:float,lng:float,p:string,r:int}|null
 */
function iranCityMatch(string $cityEn, ?string $provinceKey = null): ?array {
    $n = iranNormalizeName($cityEn);
    if ($n === '') {
        return null;
    }
    static $alias = [
        'esfahan' => 'isfahan', 'eslamshahr' => 'eslamshahr', 'islamshahr' => 'eslamshahr',
        'ahwaz' => 'ahvaz', 'orumiyeh' => 'urmia', 'oroomieh' => 'urmia', 'uromiyeh' => 'urmia', 'urumiyeh' => 'urmia',
        'mashad' => 'mashhad', 'meshed' => 'mashhad', 'tabrizcity' => 'tabriz', 'shiraaz' => 'shiraz',
        'kermanshaah' => 'kermanshah', 'bandarabbas' => 'bandarabbas', 'bandarabas' => 'bandarabbas',
        'rasht' => 'rasht', 'resht' => 'rasht', 'ghom' => 'qom', 'qum' => 'qom', 'ghazvin' => 'qazvin',
        'hamedan' => 'hamadan', 'sanandaj' => 'sanandaj', 'senandaj' => 'sanandaj',
        'zahidan' => 'zahedan', 'yasooj' => 'yasuj', 'kerej' => 'karaj', 'karadj' => 'karaj',
        'shahrekord' => 'shahrekord', 'shahrkord' => 'shahrekord', 'gorgan' => 'gorgan', 'gurgan' => 'gorgan',
        'babol' => 'babol', 'bābol' => 'babol', 'khoramabad' => 'khorramabad', 'khorramabad' => 'khorramabad',
        'arak' => 'arak', 'ardebil' => 'ardabil', 'bushehr' => 'bushehr', 'bushire' => 'bushehr',
        'birjand' => 'birjand', 'neyshabur' => 'neyshabur', 'nishapur' => 'neyshabur', 'neishabour' => 'neyshabur',
        'ghaemshahr' => 'qaemshahr', 'qaemshahr' => 'qaemshahr', 'bandaranzali' => 'bandeanzali',
    ];
    $n = $alias[$n] ?? $n;
    foreach (iranCities() as $c) {
        if ($provinceKey !== null && $c['p'] !== $provinceKey && $c['r'] > 2) {
            // allow cross-province only for capitals/metros; vendors sometimes mislabel the province
            continue;
        }
        if (iranNormalizeName($c['en']) === $n) {
            return $c;
        }
    }
    foreach (iranCities() as $c) {
        if ($provinceKey !== null && $c['p'] !== $provinceKey && $c['r'] > 2) {
            continue;
        }
        if (levenshtein(iranNormalizeName($c['en']), $n) <= 1 && strlen($n) >= 5) {
            return $c;
        }
    }
    return null;
}

/**
 * How precise is the location the lookup returned?
 *   city    – a named city
 *   region  – a province/state but no city
 *   country – only the country (coordinates are a centroid or a capital)
 *   none    – nothing usable
 *
 * @param array<string,mixed> $ipData
 */
function geoPrecision(array $ipData): string {
    $hasCountry = !empty($ipData['country_code']);
    if (!$hasCountry) {
        return 'none';
    }
    if (($ipData['offline'] ?? false) === true) {
        return 'country';
    }
    if (!empty($ipData['city'])) {
        return 'city';
    }
    if (!empty($ipData['region'])) {
        return 'region';
    }
    return 'country';
}

/**
 * Operator directory. Matching is done on the ASN's organisation name and
 * domain (more stable than ASN numbers, which operators add and merge).
 * kind: mobile | fixed | infra | hosting | edu
 *
 * @return array{fa:string,en:string,kind:string}|null
 */
function iranIspInfo(?string $asnName, ?string $domain = null): ?array {
    $hay = strtolower(trim((string)$asnName . ' ' . (string)$domain));
    if ($hay === '') {
        return null;
    }
    static $dir = [
        ['/mobile communication company of iran|\bmci\b|(^|\W)mci\.ir|hamrah[- ]?e?[- ]?aval/', 'همراه اول', 'Hamrah-e Aval (MCI)', 'mobile'],
        ['/irancell|iran ?cell|mtn irancell/', 'ایرانسل', 'Irancell', 'mobile'],
        ['/rightel|right ?tel/', 'رایتل', 'RighTel', 'mobile'],
        ['/mobinnet|mobin ?net/', 'مبین‌نت', 'MobinNet', 'fixed'],
        ['/telecommunication infrastructure company|\btic\.ir|infrastructure company/', 'شرکت ارتباطات زیرساخت', 'Telecommunication Infrastructure Co. (TIC)', 'infra'],
        ['/iran telecommunication|telecommunications? company of iran|\btci\b|(^|\W)tci\.ir/', 'مخابرات ایران (TCI)', 'Telecommunication Company of Iran (TCI)', 'fixed'],
        ['/shatel|aria shatel/', 'شاتل', 'Shatel', 'fixed'],
        ['/asiatech/', 'آسیاتک', 'Asiatech', 'fixed'],
        ['/pars ?online/', 'پارس آنلاین', 'Pars Online', 'fixed'],
        ['/pishgaman/', 'پیشگامان', 'Pishgaman', 'fixed'],
        ['/hiweb|hi ?web|(^|\W)hiweb\.ir/', 'های‌وب', 'HiWeb', 'fixed'],
        ['/afranet/', 'افرانت', 'Afranet', 'fixed'],
        ['/respina/', 'رسپینا', 'Respina', 'fixed'],
        ['/andishe sabz khazar|\bask\b/', 'اندیشه سبز خزر', 'Andishe Sabz Khazar', 'fixed'],
        ['/fanap|fanava|fan ?ava/', 'فناپ / فن‌آوا', 'Fanap (Fanava)', 'fixed'],
        ['/information technology company|\bitc\b|(^|\W)itc\.ir/', 'شرکت فناوری اطلاعات (ITC)', 'Information Technology Company (ITC)', 'infra'],
        ['/dade ?gostar|\bdgn\b/', 'داده‌گستر عصر نوین', 'Dadegostar Asr Novin', 'hosting'],
        ['/parspack|pars ?pack/', 'پارس‌پک', 'ParsPack', 'hosting'],
        ['/arvan ?cloud|abr ?arvan/', 'آروان‌کلاد', 'ArvanCloud', 'hosting'],
        ['/iran research and education|\bipm\b/', 'شبکه پژوهشی و آموزشی', 'Iran Research & Education Network', 'edu'],
    ];
    foreach ($dir as [$re, $fa, $en, $kind]) {
        if (preg_match($re, $hay)) {
            return ['fa' => $fa, 'en' => $en, 'kind' => $kind];
        }
    }
    return null;
}

/**
 * Range, size and mask of a CIDR block ("2.190.0.0/15"). IPv4 and IPv6.
 * @return array{first:string,last:string,count:string,prefix:int,v6:bool}|null
 */
function cidrInfo(string $cidr): ?array {
    if (!str_contains($cidr, '/')) {
        return null;
    }
    [$net, $bits] = explode('/', $cidr, 2);
    $prefix = (int)$bits;
    $bin = @inet_pton($net);
    if ($bin === false || $bits === '' || !ctype_digit($bits)) {
        return null;
    }
    $len = strlen($bin) * 8;
    if ($prefix < 0 || $prefix > $len) {
        return null;
    }
    $first = $bin;
    $last = $bin;
    for ($i = 0; $i < strlen($bin); $i++) {
        $keep = max(0, min(8, $prefix - $i * 8));
        $mask = $keep === 0 ? 0 : (0xFF << (8 - $keep)) & 0xFF;
        $first[$i] = chr(ord($bin[$i]) & $mask);
        $last[$i] = chr(ord($bin[$i]) | (~$mask & 0xFF));
    }
    $hostBits = $len - $prefix;
    if ($hostBits <= 62) {
        $count = number_format(2 ** $hostBits);
    } else {
        $count = '2^' . $hostBits;
    }
    return [
        'first' => (string)inet_ntop($first),
        'last' => (string)inet_ntop($last),
        'count' => $count,
        'prefix' => $prefix,
        'v6' => $len === 128,
    ];
}

/**
 * Country flag markup. Windows (the most common desktop OS in Iran) has no
 * flag emoji — it shows the two letters instead — so Iran, the site's main
 * audience, gets an inline SVG; other countries use the emoji from the API.
 */
function flagHtml(string $cc, string $emoji, string $name): string {
    if ($cc === 'IR') {
        return '<span class="flag flag-ir" role="img" aria-label="' . e($name) . '">'
            . '<svg viewBox="0 0 30 20" width="30" height="20" aria-hidden="true" focusable="false">'
            . '<rect width="30" height="6.67" fill="#239f40"/><rect y="6.67" width="30" height="6.66" fill="#fff"/>'
            . '<rect y="13.33" width="30" height="6.67" fill="#da0000"/>'
            . '<circle cx="15" cy="10" r="2.5" fill="none" stroke="#da0000" stroke-width="1.1"/></svg></span>';
    }
    if ($emoji !== '') {
        return '<span class="flag flag-emoji" role="img" aria-label="' . e($name) . '">' . e($emoji) . '</span>';
    }
    return '';
}

/**
 * Persian name for a currency code (the API only returns English names).
 * Unknown codes fall back to the API's own name.
 */
function currencyNameFa(string $code, string $fallback = ''): string
{
    static $fa = [
        'IRR' => 'ریال ایران', 'USD' => 'دلار آمریکا', 'EUR' => 'یورو', 'GBP' => 'پوند بریتانیا',
        'AED' => 'درهم امارات', 'TRY' => 'لیر ترکیه', 'IQD' => 'دینار عراق', 'AFN' => 'افغانی',
        'PKR' => 'روپیه پاکستان', 'INR' => 'روپیه هند', 'CNY' => 'یوان چین', 'JPY' => 'ین ژاپن',
        'RUB' => 'روبل روسیه', 'CAD' => 'دلار کانادا', 'AUD' => 'دلار استرالیا', 'CHF' => 'فرانک سوئیس',
        'SEK' => 'کرون سوئد', 'NOK' => 'کرون نروژ', 'DKK' => 'کرون دانمارک', 'PLN' => 'زلوتی لهستان',
        'CZK' => 'کرون چک', 'HUF' => 'فورینت مجارستان', 'RON' => 'لئوی رومانی', 'BGN' => 'لو بلغارستان',
        'UAH' => 'گریونا اوکراین', 'AZN' => 'منات آذربایجان', 'AMD' => 'درام ارمنستان', 'GEL' => 'لاری گرجستان',
        'KZT' => 'تنگه قزاقستان', 'UZS' => 'سوم ازبکستان', 'TMT' => 'منات ترکمنستان', 'TJS' => 'سامانی تاجیکستان',
        'SAR' => 'ریال عربستان', 'QAR' => 'ریال قطر', 'KWD' => 'دینار کویت', 'BHD' => 'دینار بحرین',
        'OMR' => 'ریال عمان', 'JOD' => 'دینار اردن', 'LBP' => 'لیره لبنان', 'SYP' => 'لیره سوریه',
        'EGP' => 'پوند مصر', 'ILS' => 'شیکل اسرائیل', 'BRL' => 'رئال برزیل', 'MXN' => 'پزوی مکزیک',
        'ARS' => 'پزوی آرژانتین', 'ZAR' => 'رند آفریقای جنوبی', 'KRW' => 'وون کره جنوبی', 'SGD' => 'دلار سنگاپور',
        'HKD' => 'دلار هنگ‌کنگ', 'THB' => 'بات تایلند', 'MYR' => 'رینگیت مالزی', 'IDR' => 'روپیه اندونزی',
        'VND' => 'دونگ ویتنام', 'PHP' => 'پزوی فیلیپین', 'NZD' => 'دلار نیوزیلند',
    ];
    $code = strtoupper(trim($code));
    return $fa[$code] ?? $fallback;
}
