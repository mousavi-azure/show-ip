"""Build self-hosted Iran map data from geoBoundaries ADM1 (ODbL, (c) OpenStreetMap contributors).

Outputs (paths passed as argv):
  1: input geojson
  2: output includes/data/iran-map.json   (provinces as SVG paths + projection)
  3: output assets/data/iran-cities.json  (cities, used by PHP and lazily by JS)
"""
import json, math, sys

SRC, OUT_MAP, OUT_CITIES, OUT_PHP = sys.argv[1:5]

# ---- projection (equirectangular, x scaled by cos(lat0)) ----
LAT0 = 32.5
LNG_MIN, LNG_MAX = 43.0, 64.4
LAT_MIN, LAT_MAX = 24.3, 40.6
S = 56.0                       # SVG units per degree of latitude
KX = math.cos(math.radians(LAT0)) * S
KY = S
W = round((LNG_MAX - LNG_MIN) * KX, 1)
H = round((LAT_MAX - LAT_MIN) * KY, 1)

def proj(lng, lat):
    return ((lng - LNG_MIN) * KX, (LAT_MAX - lat) * KY)

# ---- Douglas-Peucker ----
def dp(points, eps):
    if len(points) < 3:
        return points
    # iterative to avoid recursion limits
    keep = [False] * len(points)
    keep[0] = keep[-1] = True
    stack = [(0, len(points) - 1)]
    while stack:
        a, b = stack.pop()
        ax, ay = points[a]; bx, by = points[b]
        dx, dy = bx - ax, by - ay
        den = dx * dx + dy * dy
        maxd, idx = -1.0, -1
        for i in range(a + 1, b):
            px, py = points[i]
            if den == 0:
                d = math.hypot(px - ax, py - ay)
            else:
                t = ((px - ax) * dx + (py - ay) * dy) / den
                t = max(0, min(1, t))
                d = math.hypot(px - (ax + t * dx), py - (ay + t * dy))
            if d > maxd:
                maxd, idx = d, i
        if maxd > eps and idx != -1:
            keep[idx] = True
            stack.append((a, idx)); stack.append((idx, b))
    return [p for p, k in zip(points, keep) if k]

def ring_area(r):
    s = 0.0
    for i in range(len(r)):
        x1, y1 = r[i]; x2, y2 = r[(i + 1) % len(r)]
        s += x1 * y2 - x2 * y1
    return s / 2

def pip(x, y, ring):
    inside = False
    n = len(ring)
    j = n - 1
    for i in range(n):
        xi, yi = ring[i]; xj, yj = ring[j]
        if ((yi > y) != (yj > y)) and (x < (xj - xi) * (y - yi) / (yj - yi + 1e-12) + xi):
            inside = not inside
        j = i
    return inside

def seg_dist(px, py, ax, ay, bx, by):
    dx, dy = bx - ax, by - ay
    den = dx * dx + dy * dy
    t = 0 if den == 0 else max(0, min(1, ((px - ax) * dx + (py - ay) * dy) / den))
    return math.hypot(px - (ax + t * dx), py - (ay + t * dy))

def label_point(ring):
    """Approximate pole of inaccessibility via grid search."""
    xs = [p[0] for p in ring]; ys = [p[1] for p in ring]
    x0, x1, y0, y1 = min(xs), max(xs), min(ys), max(ys)
    step = max((x1 - x0), (y1 - y0)) / 40
    best, bp = -1, (sum(xs) / len(xs), sum(ys) / len(ys))
    y = y0
    while y <= y1:
        x = x0
        while x <= x1:
            if pip(x, y, ring):
                d = min(seg_dist(x, y, *ring[i], *ring[(i + 1) % len(ring)]) for i in range(len(ring)))
                if d > best:
                    best, bp = d, (x, y)
            x += step
        y += step
    return bp

# ---- provinces ----
PROV = {  # shapeName -> (key, fa, capital_fa)
    'East Azerbaijan': ('east-azerbaijan', 'آذربایجان شرقی', 'تبریز'),
    'West Azerbaijan': ('west-azerbaijan', 'آذربایجان غربی', 'ارومیه'),
    'Ardabil': ('ardabil', 'اردبیل', 'اردبیل'),
    'Isfahan': ('isfahan', 'اصفهان', 'اصفهان'),
    'Alborz': ('alborz', 'البرز', 'کرج'),
    'Ilam': ('ilam', 'ایلام', 'ایلام'),
    'Bushehr': ('bushehr', 'بوشهر', 'بوشهر'),
    'Tehran': ('tehran', 'تهران', 'تهران'),
    'Chaharmahal and Bakhtiari': ('chaharmahal-bakhtiari', 'چهارمحال و بختیاری', 'شهرکرد'),
    'South Khorasan': ('south-khorasan', 'خراسان جنوبی', 'بیرجند'),
    'Razavi Khorasan': ('razavi-khorasan', 'خراسان رضوی', 'مشهد'),
    'North Khorasan': ('north-khorasan', 'خراسان شمالی', 'بجنورد'),
    'Khuzestan': ('khuzestan', 'خوزستان', 'اهواز'),
    'Zanjan': ('zanjan', 'زنجان', 'زنجان'),
    'Semnan': ('semnan', 'سمنان', 'سمنان'),
    'Sistan and Baluchestan': ('sistan-baluchestan', 'سیستان و بلوچستان', 'زاهدان'),
    'Fars': ('fars', 'فارس', 'شیراز'),
    'Qazvin': ('qazvin', 'قزوین', 'قزوین'),
    'Qom': ('qom', 'قم', 'قم'),
    'Kurdistan': ('kurdistan', 'کردستان', 'سنندج'),
    'Kerman': ('kerman', 'کرمان', 'کرمان'),
    'Kermanshah': ('kermanshah', 'کرمانشاه', 'کرمانشاه'),
    'Kohgiluyeh and Boyer-Ahmad': ('kohgiluyeh-boyerahmad', 'کهگیلویه و بویراحمد', 'یاسوج'),
    'Golestan': ('golestan', 'گلستان', 'گرگان'),
    'Gilan': ('gilan', 'گیلان', 'رشت'),
    'Lorestan': ('lorestan', 'لرستان', 'خرم‌آباد'),
    'Mazandaran': ('mazandaran', 'مازندران', 'ساری'),
    'Markazi': ('markazi', 'مرکزی', 'اراک'),
    'Hormozgan': ('hormozgan', 'هرمزگان', 'بندرعباس'),
    'Hamadan': ('hamadan', 'همدان', 'همدان'),
    'Yazd': ('yazd', 'یزد', 'یزد'),
}
EN_FIX = {'Razavi Khorasan': 'Razavi Khorasan', 'Chaharmahal and Bakhtiari': 'Chaharmahal and Bakhtiari'}

gj = json.load(open(SRC, encoding='utf-8'))
EPS = 0.55          # simplification tolerance in SVG units (~1 km)
MIN_PART_AREA = 14  # drop tiny islands (SVG units^2), keep Qeshm/Kish/Hormuz-sized ones

provs = {}
for f in gj['features']:
    name = f['properties']['shapeName']
    if name not in PROV:
        raise SystemExit('unmapped: ' + name)
    g = f['geometry']
    polys = g['coordinates'] if g['type'] == 'MultiPolygon' else [g['coordinates']]
    rec = provs.setdefault(name, [])
    for poly in polys:
        rings = []
        for ri, ring in enumerate(poly):
            pts = [proj(x, y) for x, y in ring[:-1]]
            if ri > 0 and abs(ring_area(pts)) < 25:
                continue
            pts = dp(pts, EPS)
            if len(pts) >= 3:
                rings.append(pts)
        if rings and abs(ring_area(rings[0])) >= MIN_PART_AREA:
            rec.append(rings)

def fmt(v):
    s = f'{v:.1f}'
    return s[:-2] if s.endswith('.0') else s

def to_path(parts):
    out = []
    for rings in parts:
        for ring in rings:
            out.append('M' + 'L'.join(f'{fmt(x)} {fmt(y)}' for x, y in ring) + 'Z')
    return ''.join(out)

provinces = []
total_pts = 0
for name, parts in provs.items():
    key, fa, cap = PROV[name]
    biggest = max((p[0] for p in parts), key=lambda r: abs(ring_area(r)))
    lx, ly = label_point(biggest)
    total_pts += sum(len(r) for p in parts for r in p)
    provinces.append({
        'key': key, 'en': name, 'fa': fa, 'cap': cap,
        'd': to_path(parts), 'lx': round(lx, 1), 'ly': round(ly, 1),
        'area': round(abs(ring_area(biggest))),
    })
provinces.sort(key=lambda p: p['key'])

with open(OUT_MAP, 'w', encoding='utf-8') as fh:
    json.dump({
        'width': W, 'height': H,
        'proj': {'lat0': LAT0, 'lngMin': LNG_MIN, 'latMax': LAT_MAX, 'kx': round(KX, 4), 'ky': KY,
                 'bbox': [44.0, 25.0, 63.4, 39.8]},
        'attribution': 'Province boundaries: geoBoundaries (OpenStreetMap contributors, ODbL)',
        'provinces': provinces,
    }, fh, ensure_ascii=False, separators=(',', ':'))

# ---- cities (fa, en, lat, lng, province key, rank) ----
# rank 1 = largest metros, 2 = provincial capitals, 3 = other notable cities
R1 = {'Tehran', 'Mashhad', 'Isfahan', 'Karaj', 'Shiraz', 'Tabriz', 'Qom', 'Ahvaz', 'Kermanshah'}
C = """
تهران|Tehran|35.6892|51.3890|tehran|2
اسلامشهر|Eslamshahr|35.5528|51.2350|tehran|3
شهریار|Shahriar|35.6589|50.9486|tehran|3
ورامین|Varamin|35.3250|51.6470|tehran|3
دماوند|Damavand|35.7170|52.0650|tehran|3
کرج|Karaj|35.8327|50.9916|alborz|2
نظرآباد|Nazarabad|35.9520|50.6070|alborz|3
قم|Qom|34.6399|50.8759|qom|2
قزوین|Qazvin|36.2797|50.0049|qazvin|2
تاکستان|Takestan|36.0690|49.6960|qazvin|3
آبیک|Abyek|36.0420|50.5340|qazvin|3
اراک|Arak|34.0954|49.7013|markazi|2
ساوه|Saveh|35.0213|50.3566|markazi|3
خمین|Khomein|33.6420|50.0760|markazi|3
محلات|Mahallat|33.9110|50.4540|markazi|3
اصفهان|Isfahan|32.6546|51.6680|isfahan|2
کاشان|Kashan|33.9850|51.4100|isfahan|3
نجف‌آباد|Najafabad|32.6344|51.3668|isfahan|3
خمینی‌شهر|Khomeyni Shahr|32.6850|51.5200|isfahan|3
شاهین‌شهر|Shahin Shahr|32.8606|51.5527|isfahan|3
گلپایگان|Golpayegan|33.4540|50.2880|isfahan|3
شهرضا|Shahreza|32.0114|51.8680|isfahan|3
نطنز|Natanz|33.5133|51.9160|isfahan|3
شهرکرد|Shahrekord|32.3256|50.8644|chaharmahal-bakhtiari|2
بروجن|Borujen|31.9650|51.2870|chaharmahal-bakhtiari|3
یاسوج|Yasuj|30.6682|51.5880|kohgiluyeh-boyerahmad|2
گچساران|Gachsaran|30.3589|50.7971|kohgiluyeh-boyerahmad|3
شیراز|Shiraz|29.5918|52.5837|fars|2
مرودشت|Marvdasht|29.8742|52.8025|fars|3
جهرم|Jahrom|28.5000|53.5600|fars|3
فسا|Fasa|28.9383|53.6483|fars|3
لار|Lar|27.6810|54.3410|fars|3
کازرون|Kazerun|29.6190|51.6540|fars|3
آباده|Abadeh|31.1608|52.6506|fars|3
داراب|Darab|28.7519|54.5444|fars|3
فیروزآباد|Firuzabad|28.8438|52.5708|fars|3
بوشهر|Bushehr|28.9234|50.8203|bushehr|2
برازجان|Borazjan|29.2700|51.2183|bushehr|3
گناوه|Genaveh|29.5800|50.5170|bushehr|3
کنگان|Kangan|27.8370|52.0640|bushehr|3
عسلویه|Asaluyeh|27.4770|52.6090|bushehr|3
بندرعباس|Bandar Abbas|27.1865|56.2808|hormozgan|2
قشم|Qeshm|26.9582|56.2692|hormozgan|3
میناب|Minab|27.1467|57.0801|hormozgan|3
بندر لنگه|Bandar Lengeh|26.5577|54.8807|hormozgan|3
کیش|Kish|26.5579|53.9807|hormozgan|3
جاسک|Jask|25.6403|57.7716|hormozgan|3
کرمان|Kerman|30.2839|57.0834|kerman|2
رفسنجان|Rafsanjan|30.4067|55.9939|kerman|3
سیرجان|Sirjan|29.4524|55.6810|kerman|3
بم|Bam|29.1060|58.3570|kerman|3
جیرفت|Jiroft|28.6784|57.7370|kerman|3
زرند|Zarand|30.8120|56.5640|kerman|3
یزد|Yazd|31.8974|54.3569|yazd|2
میبد|Meybod|32.2516|54.0167|yazd|3
اردکان|Ardakan|32.3102|54.0182|yazd|3
بافق|Bafq|31.6128|55.4108|yazd|3
زاهدان|Zahedan|29.4963|60.8629|sistan-baluchestan|2
چابهار|Chabahar|25.2919|60.6430|sistan-baluchestan|3
ایرانشهر|Iranshahr|27.2025|60.6848|sistan-baluchestan|3
زابل|Zabol|31.0287|61.5014|sistan-baluchestan|3
خاش|Khash|28.2211|61.2158|sistan-baluchestan|3
سراوان|Saravan|27.3708|62.3342|sistan-baluchestan|3
بیرجند|Birjand|32.8663|59.2211|south-khorasan|2
قائن|Qaen|33.7268|59.1844|south-khorasan|3
طبس|Tabas|33.5959|56.9244|south-khorasan|3
مشهد|Mashhad|36.2605|59.6168|razavi-khorasan|2
نیشابور|Neyshabur|36.2133|58.7958|razavi-khorasan|3
سبزوار|Sabzevar|36.2126|57.6819|razavi-khorasan|3
تربت حیدریه|Torbat-e Heydarieh|35.2740|59.2194|razavi-khorasan|3
قوچان|Quchan|37.1060|58.5095|razavi-khorasan|3
کاشمر|Kashmar|35.2383|58.4656|razavi-khorasan|3
گناباد|Gonabad|34.3529|58.6847|razavi-khorasan|3
تربت جام|Torbat-e Jam|35.2440|60.6226|razavi-khorasan|3
بجنورد|Bojnord|37.4748|57.3290|north-khorasan|2
شیروان|Shirvan|37.4090|57.9280|north-khorasan|3
اسفراین|Esfarayen|37.0765|57.5100|north-khorasan|3
سمنان|Semnan|35.5769|53.3920|semnan|2
شاهرود|Shahroud|36.4182|54.9763|semnan|3
دامغان|Damghan|36.1683|54.3480|semnan|3
گرمسار|Garmsar|35.2183|52.3406|semnan|3
گرگان|Gorgan|36.8427|54.4439|golestan|2
گنبد کاووس|Gonbad-e Kavus|37.2500|55.1672|golestan|3
علی‌آباد کتول|Aliabad-e Katul|36.9078|54.8683|golestan|3
بندر ترکمن|Bandar Torkaman|36.9020|54.0720|golestan|3
ساری|Sari|36.5633|53.0601|mazandaran|2
بابل|Babol|36.5513|52.6788|mazandaran|3
آمل|Amol|36.4696|52.3507|mazandaran|3
قائم‌شهر|Qaem Shahr|36.4636|52.8600|mazandaran|3
بهشهر|Behshahr|36.6922|53.5527|mazandaran|3
چالوس|Chalus|36.6551|51.4201|mazandaran|3
نوشهر|Nowshahr|36.6489|51.4964|mazandaran|3
تنکابن|Tonekabon|36.8163|50.8727|mazandaran|3
رامسر|Ramsar|36.9031|50.6587|mazandaran|3
رشت|Rasht|37.2808|49.5832|gilan|2
بندر انزلی|Bandar-e Anzali|37.4682|49.4590|gilan|3
لاهیجان|Lahijan|37.2074|50.0035|gilan|3
لنگرود|Langarud|37.1963|50.1537|gilan|3
آستارا|Astara|38.4291|48.8741|gilan|3
اردبیل|Ardabil|38.2498|48.2933|ardabil|2
پارس‌آباد|Parsabad|39.6482|47.9174|ardabil|3
مشگین‌شهر|Meshgin Shahr|38.3989|47.6754|ardabil|3
تبریز|Tabriz|38.0800|46.2919|east-azerbaijan|2
مراغه|Maragheh|37.3891|46.2387|east-azerbaijan|3
مرند|Marand|38.4329|45.7743|east-azerbaijan|3
میانه|Mianeh|37.4210|47.7155|east-azerbaijan|3
اهر|Ahar|38.4777|47.0603|east-azerbaijan|3
سراب|Sarab|37.9408|47.5361|east-azerbaijan|3
بناب|Bonab|37.3403|46.0561|east-azerbaijan|3
ارومیه|Urmia|37.5527|45.0761|west-azerbaijan|2
خوی|Khoy|38.5503|44.9521|west-azerbaijan|3
مهاباد|Mahabad|36.7631|45.7222|west-azerbaijan|3
میاندوآب|Miandoab|36.9694|46.1028|west-azerbaijan|3
سلماس|Salmas|38.1973|44.7653|west-azerbaijan|3
بوکان|Bukan|36.5210|46.2089|west-azerbaijan|3
پیرانشهر|Piranshahr|36.7019|45.1414|west-azerbaijan|3
زنجان|Zanjan|36.6736|48.4787|zanjan|2
ابهر|Abhar|36.1460|49.2180|zanjan|3
سنندج|Sanandaj|35.3219|46.9862|kurdistan|2
سقز|Saqqez|36.2499|46.2736|kurdistan|3
مریوان|Marivan|35.5200|46.1760|kurdistan|3
بانه|Baneh|35.9975|45.8853|kurdistan|3
قروه|Qorveh|35.1690|47.8030|kurdistan|3
بیجار|Bijar|35.8689|47.6055|kurdistan|3
همدان|Hamadan|34.7989|48.5150|hamadan|2
ملایر|Malayer|34.2969|48.8237|hamadan|3
نهاوند|Nahavand|34.1886|48.3720|hamadan|3
اسدآباد|Asadabad|34.7822|48.1163|hamadan|3
تویسرکان|Tuyserkan|34.5510|48.4470|hamadan|3
کرمانشاه|Kermanshah|34.3277|47.0778|kermanshah|2
اسلام‌آباد غرب|Eslamabad-e Gharb|34.1092|46.5273|kermanshah|3
سرپل ذهاب|Sarpol-e Zahab|34.4614|45.8627|kermanshah|3
کنگاور|Kangavar|34.5043|47.9653|kermanshah|3
سنقر|Sonqor|34.7833|47.6000|kermanshah|3
پاوه|Paveh|35.0437|46.3567|kermanshah|3
جوانرود|Javanrud|34.8089|46.4900|kermanshah|3
ایلام|Ilam|33.6374|46.4227|ilam|2
دهلران|Dehloran|32.6941|47.2679|ilam|3
مهران|Mehran|33.1222|46.1649|ilam|3
خرم‌آباد|Khorramabad|33.4878|48.3558|lorestan|2
بروجرد|Borujerd|33.8974|48.7517|lorestan|3
دورود|Dorud|33.4945|49.0612|lorestan|3
الیگودرز|Aligudarz|33.4000|49.6900|lorestan|3
کوهدشت|Kuhdasht|33.5347|47.6090|lorestan|3
اهواز|Ahvaz|31.3183|48.6706|khuzestan|2
آبادان|Abadan|30.3392|48.3043|khuzestan|3
دزفول|Dezful|32.3830|48.4020|khuzestan|3
خرمشهر|Khorramshahr|30.4256|48.1894|khuzestan|3
بندر ماهشهر|Bandar-e Mahshahr|30.5589|49.1983|khuzestan|3
مسجدسلیمان|Masjed Soleyman|31.9364|49.3040|khuzestan|3
بهبهان|Behbahan|30.5959|50.2417|khuzestan|3
شوشتر|Shushtar|32.0450|48.8569|khuzestan|3
اندیمشک|Andimeshk|32.4600|48.3500|khuzestan|3
ایذه|Izeh|31.8342|49.8672|khuzestan|3
رامهرمز|Ramhormoz|31.2800|49.6040|khuzestan|3
شوش|Shush|32.1942|48.2436|khuzestan|3
"""
valid = {p['key'] for p in provinces}
cities = []
for line in C.strip().splitlines():
    fa, en, lat, lng, pk, rank = line.split('|')
    assert pk in valid, (fa, pk)
    rank = int(rank)
    if en in R1:
        rank = 1
    cities.append({'fa': fa, 'en': en, 'lat': float(lat), 'lng': float(lng), 'p': pk, 'r': rank})
# provincial capitals must exist for every province
caps = {c['p'] for c in cities if c['r'] <= 2}
missing = valid - caps
assert not missing, missing

with open(OUT_CITIES, 'w', encoding='utf-8') as fh:
    json.dump({'cities': cities}, fh, ensure_ascii=False, separators=(',', ':'))

# PHP-side province meta (small; the heavy geometry only ships to the browser)
php = ["<?php", "declare(strict_types=1);", "", "/**", " * Iranian provinces: key => [Persian name, English name, Persian capital].",
       " * Generated by scripts/build-iran-map.py from geoBoundaries data; do not edit by hand.", " * @return array<string,array{0:string,1:string,2:string}>", " */", "return ["]
for p in provinces:
    php.append("    '%s' => ['%s', '%s', '%s']," % (p['key'], p['fa'], p['en'], p['cap']))
php += ["];", ""]
open(OUT_PHP, 'w', encoding='utf-8', newline='\n').write("\n".join(php))

import os
print('viewBox', W, H, '| provinces', len(provinces), '| points', total_pts,
      '| map KB', round(os.path.getsize(OUT_MAP) / 1024, 1), '| cities', len(cities),
      '| cities KB', round(os.path.getsize(OUT_CITIES) / 1024, 1))
