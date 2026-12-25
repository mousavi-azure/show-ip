<?php
declare(strict_types=1);
$brandRows = '';
foreach (require __DIR__ . '/../router-brands.php' as [$en, $faName, $addresses, $user, $pass]) {
    $links = implode(' ', array_map(static fn(string $a): string => '<a href="http://' . $a . '" rel="nofollow noopener" target="_blank"><code>' . $a . '</code></a>', $addresses));
    $login = $user === null ? 'On the device label' : '<code>' . $user . ' / ' . ($pass === '' ? '(blank)' : $pass) . '</code>';
    $brandRows .= '<tr><td>' . $en . '</td><td>' . $links . '</td><td>' . $login . '</td></tr>';
}

return <<<HTML
<p>Changing the Wi-Fi password, setting up port forwarding, reserving an IP for a printer or checking your router's WAN address all start the same way: opening the router's admin page. Most of the time that page lives at an address like <code>192.168.1.1</code>. This guide shows how to find <em>your</em> router's address, log in, fix the usual problems, and what to secure first.</p>

<p><strong>Quick login:</strong> join that router's Wi-Fi, turn your VPN off and open the router address:</p>
<p><a class="btn btn-primary" href="http://192.168.1.1" rel="nofollow noopener" target="_blank">Open 192.168.1.1</a> <a class="btn" href="http://192.168.0.1" rel="nofollow noopener" target="_blank">Open 192.168.0.1</a> <a class="btn" href="http://192.168.100.1" rel="nofollow noopener" target="_blank">Open 192.168.100.1 (fiber)</a></p>
<p>If nothing loads, see the <a href="#open-fail">troubleshooting checklist</a>. Type the address with dots, <code>192.168.1.1</code>; forms such as <code>192.168-1.1</code> or <code>192.168.l.l</code> (letter L) do not work.</p>

<h2>What is 192.168.1.1?</h2>
<p><code>192.168.1.1</code> is a <a href="/en/blog/private-vs-public-ip">private IP address</a>. It only exists inside your home network, where it is typically assigned to the router &mdash; the <strong>default gateway</strong> that connects your devices to the internet. It is <em>not</em> your public IP: the one the internet sees is shown on the <a href="/en">Show-IP.ir home page</a>. Other routers simply use a different private address.</p>

<p>For each brand's address, see the <a href="/en/tools/router-finder">router address finder</a>.</p>

<h2>Find your router's address (default gateway)</h2>
<p>The reliable way is to ask your own device rather than guess:</p>
<ul>
<li><strong>Windows:</strong> open Command Prompt and run <code>ipconfig</code>. Look for <em>Default Gateway</em>.</li>
<li><strong>macOS:</strong> System Settings &rarr; Wi-Fi &rarr; Details &rarr; TCP/IP &rarr; <em>Router</em>. Or run <code>route -n get default</code> in Terminal.</li>
<li><strong>Linux:</strong> run <code>ip route | grep default</code>; the address after <code>via</code> is the gateway.</li>
<li><strong>Android:</strong> Settings &rarr; Wi-Fi &rarr; tap the connected network &rarr; look for <em>Gateway</em> (sometimes under Advanced).</li>
<li><strong>iPhone:</strong> Settings &rarr; Wi-Fi &rarr; tap <em>(i)</em> next to the network &rarr; <em>Router</em>.</li>
</ul>
<p>Our guides for <a href="/en/blog/find-ip-address-windows">Windows</a>, <a href="/en/blog/find-ip-address-android">Android</a> and <a href="/en/blog/find-ip-address-iphone">iPhone</a> show the same screens in more detail.</p>

<h2>Addresses commonly used by routers</h2>
<table>
<thead><tr><th>Address</th><th>Often seen on</th></tr></thead>
<tbody>
<tr><td><code>192.168.1.1</code></td><td>Many home routers and ISP modems</td></tr>
<tr><td><code>192.168.0.1</code></td><td>Many home routers</td></tr>
<tr><td><code>192.168.1.254</code></td><td>Some ISP-supplied gateways</td></tr>
<tr><td><code>192.168.2.1</code></td><td>Some routers and modems</td></tr>
<tr><td><code>10.0.0.1</code></td><td>Some routers and cable gateways</td></tr>
<tr><td><code>192.168.100.1</code></td><td>Often cable modems</td></tr>
<tr><td><code>192.168.8.1</code></td><td>Often mobile Wi-Fi hotspots / LTE modems</td></tr>
</tbody>
</table>
<p>These are examples, not guarantees &mdash; the label on the device, its manual or the <code>ipconfig</code> result is authoritative.</p>

<h2>How to log in, step by step</h2>
<ol>
<li>Connect to the router by Wi-Fi or an Ethernet cable. Turn off any VPN for now.</li>
<li>Open a browser and type the gateway address into the address bar, e.g. <code>http://192.168.1.1</code>. Use the address bar, not the search box.</li>
<li>Enter the username and password. They are normally printed on a sticker under or behind the router, or given in the manual or by your ISP. Never trust a list of "default passwords" from a random website &mdash; use the one for your device.</li>
<li>You are in. Settings are usually grouped under names like <em>WAN</em>, <em>LAN</em>, <em>Wireless</em>, <em>DHCP</em> and <em>Security</em>.</li>
</ol>

<h2 id="fiber">Fiber modem (ONT) login</h2>
<p>Many fiber modems, Huawei ones in particular, open at <code>192.168.100.1</code>; other brands use <code>192.168.1.1</code>, and your provider may have changed it.</p>
<ol>
<li>Connect to the fiber modem itself by Wi-Fi or LAN cable.</li>
<li>Open <a href="http://192.168.100.1" rel="nofollow noopener" target="_blank">192.168.100.1</a>; if nothing loads, try <a href="http://192.168.1.1" rel="nofollow noopener" target="_blank">192.168.1.1</a>.</li>
<li>Take the username and password from the label under the modem, or ask your provider.</li>
</ol>
<p>If your own router sits behind the fiber modem, your device's gateway is the router; type the ONT's address straight into the browser. Models are in the brand table below. It does not cover every model, so trust the device label.</p>

<h2>Router address and factory login by brand</h2>
<p>Factory values depend on the model and firmware, so check the label on the device first.</p>
<table>
<thead><tr><th>Brand</th><th>Admin address</th><th>Common login</th></tr></thead>
<tbody>{$brandRows}</tbody>
</table>

<h2 id="open-fail">The page will not open &mdash; checklist</h2>
<ul>
<li>You may be on <strong>the wrong network</strong> (guest Wi-Fi, mobile data, or a VPN). Connect to the router itself and disable the VPN.</li>
<li>The router's address may have been changed from the default. Check <code>ipconfig</code> / the Wi-Fi details again.</li>
<li>Type <code>http://</code> explicitly &mdash; many routers do not support <code>https://</code> and some browsers upgrade the link automatically.</li>
<li>Try another browser or a private window, and clear the cache.</li>
<li>If your modem and router are separate devices, the gateway you see may be the second one; the first (modem) may have a different address.</li>
<li>As a last resort, reset the router (see below).</li>
</ul>

<h2>Forgot the password?</h2>
<p>Check the label first. If you changed it and cannot remember, the only option is a <strong>factory reset</strong>: hold the small reset button for around 10 seconds with the router powered on. This erases <em>all</em> settings, including the internet login your ISP gave you (for example a PPPoE username and password), so have those details ready before you reset.</p>

<h2>First things to secure after logging in</h2>
<ul>
<li><strong>Change the admin password</strong> from the one on the sticker.</li>
<li><strong>Use WPA2 or WPA3</strong> for Wi-Fi with a long, unique passphrase.</li>
<li><strong>Update the firmware</strong> &mdash; old routers are a favourite target.</li>
<li><strong>Turn off remote (WAN) management</strong> unless you really need it, and disable WPS if you do not use it.</li>
</ul>

<h2>Useful settings you can now change</h2>
<ul>
<li><strong>DHCP reservation:</strong> make the router always hand the same local IP to a particular device (matched by its <a href="/en/blog/ip-address-vs-mac-address">MAC address</a>). This is the clean way to give a printer, NAS or camera a fixed local address, and it is required before <a href="/en/blog/what-is-port-forwarding">port forwarding</a>.</li>
<li><strong>DNS servers:</strong> change them once for every device (<a href="/en/blog/what-is-dns">what DNS is</a>).</li>
<li><strong>WAN status:</strong> compare the WAN IP with your public IP to check for <a href="/en/blog/what-is-cgnat">CGNAT</a>.</li>
</ul>

<h2>Change the Wi-Fi password after signing in</h2>
<ol>
<li>Sign in to the router's admin page.</li>
<li>Open <em>Wireless</em>, <em>WLAN</em> or <em>Wi-Fi</em>, then <em>Security</em>.</li>
<li>Choose WPA2 or WPA3 and type a new password of at least 12 characters in <em>Password</em> or <em>Pre-Shared Key</em>.</li>
<li>If the router has both 2.4 GHz and 5 GHz networks, change both.</li>
<li>Save, then reconnect your devices with the new password.</li>
</ol>

<h2>Frequently asked questions</h2>
<h3>Can I sign in from a phone?</h3>
<p>Yes. Join that router's Wi-Fi, turn off mobile data and VPN, and type the address in the browser's address bar.</p>
<h3>Is 192.168.1.1 my IP address?</h3>
<p>No. It is the router's internal address. See your public IP on the <a href="/en">Show-IP.ir home page</a>.</p>
<h3>Will a reset cut my internet?</h3>
<p>It can. A reset also erases the connection settings, and you stay offline until you enter them again.</p>

<h2>Key takeaways</h2>
<ul>
<li>The router admin page is at the default gateway address (often <code>192.168.1.1</code> or <code>192.168.0.1</code>) &mdash; find yours with <code>ipconfig</code> or the Wi-Fi details screen.</li>
<li>Credentials are on the device label or in the manual; a factory reset erases everything, including ISP login details.</li>
<li>After logging in, change the admin password, use WPA2/WPA3, update firmware and disable remote management.</li>
<li>The gateway address is private; your public IP is the one an online lookup shows.</li>
</ul>
HTML;
