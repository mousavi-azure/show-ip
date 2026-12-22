<?php
declare(strict_types=1);

/**
 * Server side of the network tools (used by api.php only).
 *
 * Safety rules that every function here relies on:
 *  - only PUBLIC addresses are ever looked up or connected to (no SSRF);
 *  - the port checker connects to the visitor's own address, nothing else;
 *  - every tool is rate limited per visitor.
 */

/** Error that is safe to show to the visitor. $key is a translation key in api.php. */
final class ToolError extends RuntimeException {
    public function __construct(public string $key, public int $status = 400) {
        parent::__construct($key);
    }
}

/**
 * Fixed-window per-visitor limiter backed by small files in .cache/.
 * Fails open if the cache directory cannot be written.
 */
function visitorWithinLimit(string $bucket, string $ip, int $limit, int $windowSeconds): bool {
    $dir = dirname(__DIR__) . '/.cache/ratelimit/' . $bucket;
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        return true;
    }
    if (function_exists('gcIpDataCache')) {
        gcIpDataCache($dir, $windowSeconds * 2, $windowSeconds);
    }
    $fh = @fopen($dir . '/' . sha1($ip) . '.json', 'c+');
    if (!$fh) {
        return true;
    }
    $ok = true;
    if (flock($fh, LOCK_EX)) {
        $state = json_decode((string)stream_get_contents($fh), true);
        $now = time();
        if (!is_array($state) || $now - (int)($state['start'] ?? 0) >= $windowSeconds) {
            $state = ['start' => $now, 'count' => 0];
        }
        if ($state['count'] >= $limit) {
            $ok = false;
        } else {
            $state['count']++;
            ftruncate($fh, 0);
            rewind($fh);
            fwrite($fh, (string)json_encode($state));
        }
        flock($fh, LOCK_UN);
    }
    fclose($fh);
    return $ok;
}

function isPublicIp(string $ip): bool {
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        return false;
    }
    // Ranges PHP's flags let through: CGNAT, benchmarking, multicast, v4-mapped.
    foreach (['100.64.0.0/10', '198.18.0.0/15', '224.0.0.0/4'] as $cidr) {
        if (ipInCidr($ip, $cidr)) {
            return false;
        }
    }
    return !preg_match('/^(ff|::ffff:)/i', $ip);
}

/**
 * Accepts "example.com", "https://example.com/path" or an internationalised
 * name and returns a clean ASCII hostname.
 */
function normalizeHost(string $input): string {
    $host = trim($input);
    $host = preg_replace('~^[a-z][a-z0-9+.-]*://~i', '', $host) ?? '';
    $host = preg_replace('~[/?#].*$~', '', $host) ?? '';
    $host = rtrim(mb_strtolower($host), '.');
    if (preg_match('/[^\x20-\x7e]/', $host) && function_exists('idn_to_ascii')) {
        $host = (string)idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
    }
    if (strlen($host) > 253
        || !preg_match('/^(?:[a-z0-9_](?:[a-z0-9_-]{0,61}[a-z0-9_])?\.)+(?:[a-z]{2,63}|xn--[a-z0-9-]{2,59})$/', $host)
        || preg_match('/\.(local|localhost|internal|lan|home|arpa)$/', $host)) {
        throw new ToolError('bad_host');
    }
    return $host;
}

/** First public address of a host name (IPv4 preferred). */
function resolvePublicIp(string $host): string {
    $ips = gethostbynamel($host) ?: [];
    foreach (@dns_get_record($host, DNS_AAAA) ?: [] as $r) {
        $ips[] = (string)$r['ipv6'];
    }
    foreach ($ips as $ip) {
        if (isPublicIp($ip)) {
            return $ip;
        }
    }
    throw new ToolError('not_resolved', 404);
}

/** @return array<string,array<int,string>> record type => printable values */
function dnsRecords(string $host): array {
    $types = ['A' => DNS_A, 'AAAA' => DNS_AAAA, 'CNAME' => DNS_CNAME, 'MX' => DNS_MX, 'NS' => DNS_NS, 'TXT' => DNS_TXT, 'SOA' => DNS_SOA];
    $out = [];
    foreach ($types as $name => $flag) {
        foreach (@dns_get_record($host, $flag) ?: [] as $r) {
            $value = match ($name) {
                'A' => $r['ip'] ?? '',
                'AAAA' => $r['ipv6'] ?? '',
                'CNAME', 'NS' => $r['target'] ?? '',
                'MX' => ($r['pri'] ?? '') . ' ' . ($r['target'] ?? ''),
                'TXT' => $r['txt'] ?? '',
                'SOA' => trim(($r['mname'] ?? '') . ' ' . ($r['rname'] ?? '') . ' serial ' . ($r['serial'] ?? '')),
            };
            if ($value !== '') {
                $out[$name][] = (string)$value;
            }
        }
    }
    return $out;
}

/** One WHOIS (port 43) round trip. */
function whoisQuery(string $server, string $query): string {
    $fh = @fsockopen($server, 43, $errno, $errstr, 6);
    if (!$fh) {
        throw new ToolError('whois_unreachable', 502);
    }
    stream_set_timeout($fh, 6);
    fwrite($fh, $query . "\r\n");
    $text = (string)stream_get_contents($fh, 60000);
    fclose($fh);
    return mb_convert_encoding($text, 'UTF-8', 'UTF-8');
}

/**
 * WHOIS for a domain, an IP address or an AS number. IANA tells us which
 * registry is authoritative, so no server list has to be maintained here.
 *
 * @return array{query:string,server:string,text:string}
 */
function whoisLookup(string $input): array {
    $q = strtoupper(trim($input));
    if (preg_match('/^AS\s?(\d{1,10})$/', $q, $m)) {
        $query = 'AS' . $m[1];
        $ianaQuery = $query;
    } elseif (filter_var(trim($input), FILTER_VALIDATE_IP)) {
        $query = trim($input);
        if (!isPublicIp($query)) {
            throw new ToolError('private_ip');
        }
        $ianaQuery = $query;
    } else {
        $query = normalizeHost($input);
        $query = preg_replace('/^www\./', '', $query) ?? $query;
        $ianaQuery = substr((string)strrchr($query, '.'), 1);
    }

    try {
        return whoisPort43($query, $ianaQuery);
    } catch (ToolError $e) {
        // Many hosts block outgoing port 43. RDAP serves the same registry data over HTTPS.
        return rdapLookup($query) ?? throw $e;
    }
}

/** @return array{query:string,server:string,text:string} */
function whoisPort43(string $query, string $ianaQuery): array {
    $root = whoisQuery('whois.iana.org', $ianaQuery);
    if (!preg_match('/^(?:refer|whois):\s*([a-z0-9.-]+)/mi', $root, $m)) {
        return ['query' => $query, 'server' => 'whois.iana.org', 'text' => trim($root)];
    }
    $server = strtolower($m[1]);
    $text = whoisQuery($server, $server === 'whois.arin.net' && str_contains($query, 'AS') ? 'a + ' . $query : $query);
    return ['query' => $query, 'server' => $server, 'text' => trim($text)];
}

/**
 * RDAP fallback. rdap.org redirects to the authoritative registry. Some
 * country registries (.ir among them) offer no RDAP, so this returns null.
 *
 * @return array{query:string,server:string,text:string}|null
 */
function rdapLookup(string $query): ?array {
    if (!function_exists('curl_init')) {
        return null;
    }
    $path = preg_match('/^AS(\d+)$/', $query, $m) ? 'autnum/' . $m[1]
        : (filter_var($query, FILTER_VALIDATE_IP) ? 'ip/' . $query : 'domain/' . $query);
    $ch = curl_init('https://rdap.org/' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ['Accept: application/rdap+json'],
        CURLOPT_USERAGENT => 'whois-tool',
    ]);
    $body = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $host = (string)parse_url((string)curl_getinfo($ch, CURLINFO_EFFECTIVE_URL), PHP_URL_HOST);
    curl_close($ch);
    $data = is_string($body) && $status === 200 ? json_decode($body, true) : null;
    if (!is_array($data)) {
        return null;
    }
    $text = rdapText($data);
    return $text === '' ? null : ['query' => $query, 'server' => $host, 'text' => $text];
}

/** Turns an RDAP answer into the familiar "Field: value" lines. */
function rdapText(array $data): string {
    $lines = [];
    $add = static function (string $label, mixed $value) use (&$lines): void {
        if (is_scalar($value) && (string)$value !== '') {
            $lines[] = $label . ': ' . mb_substr((string)$value, 0, 300);
        }
    };
    $add('Domain', $data['ldhName'] ?? null);
    $add('Handle', $data['handle'] ?? null);
    $add('Name', $data['name'] ?? null);
    if (isset($data['startAddress'], $data['endAddress'])) {
        $add('Range', $data['startAddress'] . ' - ' . $data['endAddress']);
    }
    $add('Type', $data['type'] ?? null);
    $add('Country', $data['country'] ?? null);
    foreach ((array)($data['status'] ?? []) as $s) {
        $add('Status', $s);
    }
    foreach ((array)($data['events'] ?? []) as $e) {
        $add(ucfirst((string)($e['eventAction'] ?? 'event')), $e['eventDate'] ?? null);
    }
    foreach ((array)($data['nameservers'] ?? []) as $ns) {
        $add('Name server', $ns['ldhName'] ?? null);
    }
    $walk = static function (array $entities, int $depth) use (&$walk, $add): void {
        foreach ($entities as $entity) {
            $role = ucfirst(implode(', ', (array)($entity['roles'] ?? ['contact'])));
            foreach ((array)($entity['vcardArray'][1] ?? []) as $field) {
                if (in_array($field[0] ?? '', ['fn', 'email'], true)) {
                    $add($role . ($field[0] === 'email' ? ' email' : ''), $field[3] ?? null);
                }
            }
            if ($depth < 1) {
                $walk((array)($entity['entities'] ?? []), $depth + 1);
            }
        }
    };
    $walk((array)($data['entities'] ?? []), 0);
    return implode("\n", array_unique($lines));
}

const DNSBL_ZONES = [
    'zen.spamhaus.org' => 'Spamhaus ZEN',
    'bl.spamcop.net' => 'SpamCop',
    'dnsbl.dronebl.org' => 'DroneBL',
    'psbl.surriel.com' => 'PSBL',
    'bl.blocklist.de' => 'blocklist.de',
    'all.s5h.net' => 's5h.net',
];

/**
 * @return 'listed'|'clean'|'unknown'
 * Lists answer 127.0.0.x when listed. 127.255.255.x means "query refused"
 * (e.g. a public resolver), which must not be reported as a listing.
 */
function dnsblStatus(string $reversed, string $zone): string {
    $records = @dns_get_record($reversed . '.' . $zone . '.', DNS_A);
    if ($records === false) {
        return 'unknown';
    }
    foreach ($records as $r) {
        $ip = (string)($r['ip'] ?? '');
        if (str_starts_with($ip, '127.255.')) {
            return 'unknown';
        }
        if (str_starts_with($ip, '127.')) {
            return 'listed';
        }
    }
    return 'clean';
}

/** @return array<int,array{name:string,zone:string,status:string}> */
function blacklistCheck(string $ip): array {
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        throw new ToolError('ipv4_only');
    }
    if (!isPublicIp($ip)) {
        throw new ToolError('private_ip');
    }
    $reversed = implode('.', array_reverse(explode('.', $ip)));
    $out = [];
    foreach (DNSBL_ZONES as $zone => $name) {
        $status = dnsblStatus($reversed, $zone);
        // "Clean" only counts if the list answers its own standard test entry.
        if ($status === 'clean' && dnsblStatus('2.0.0.127', $zone) !== 'listed') {
            $status = 'unknown';
        }
        $out[] = ['name' => $name, 'zone' => $zone, 'status' => $status];
    }
    return $out;
}

/** Whether a TCP port on $ip accepts connections. */
function tcpPortOpen(string $ip, int $port, float $timeout = 3.0): bool {
    $target = str_contains($ip, ':') ? "[$ip]" : $ip;
    $fh = @fsockopen($target, $port, $errno, $errstr, $timeout);
    if ($fh) {
        fclose($fh);
        return true;
    }
    return false;
}
