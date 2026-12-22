<?php
declare(strict_types=1);

/**
 * [brand, Persian brand, addresses, user, password]. Factory values vary by
 * model and firmware, so the page always says to trust the label first.
 * '' = blank; null = printed on the label or chosen at first sign-in.
 */
return [
    ['TP-Link', 'تی‌پی‌لینک', ['192.168.0.1', '192.168.1.1', 'tplinkwifi.net'], 'admin', 'admin'],
    ['D-Link', 'دی‌لینک', ['192.168.0.1', '192.168.1.1'], 'admin', ''],
    ['Huawei', 'هواوی', ['192.168.8.1', '192.168.1.1', '192.168.100.1'], null, null],
    ['ZTE', 'زد‌تی‌ای', ['192.168.1.1', '192.168.0.1'], null, null],
    ['ASUS', 'ایسوس', ['192.168.1.1', '192.168.50.1', 'router.asus.com'], 'admin', 'admin'],
    ['Tenda', 'تندا', ['192.168.0.1', 'tendawifi.com'], null, null],
    ['NETGEAR', 'نت‌گیر', ['192.168.1.1', 'routerlogin.net'], 'admin', 'password'],
    ['Linksys', 'لینک‌سیس', ['192.168.1.1'], 'admin', 'admin'],
    ['Zyxel', 'زایکسل', ['192.168.1.1'], 'admin', '1234'],
    ['MikroTik', 'میکروتیک', ['192.168.88.1'], 'admin', ''],
    ['Xiaomi', 'شیائومی', ['192.168.31.1', 'miwifi.com'], null, null],
];
