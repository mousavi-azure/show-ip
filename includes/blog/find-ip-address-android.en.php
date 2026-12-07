<?php
declare(strict_types=1);
return <<<'HTML'
<p>An Android phone can have several IP addresses at once: a <strong>local IP</strong> on the Wi-Fi network, a separate address on <strong>mobile data</strong>, and a <strong>public IP</strong> that websites see. Which one you need depends on the job &mdash; connecting to a printer or your router needs the Wi-Fi address, while checking a VPN or a geolocation needs the public one. Here is how to find each in under a minute, plus fixes for an IP that will not load or keeps changing.</p>

<h2>Which IP do you need?</h2>
<table>
<thead><tr><th>IP</th><th>Where it comes from</th><th>Typical use</th></tr></thead>
<tbody>
<tr><td>Wi-Fi (local) IP, e.g. <code>192.168.1.40</code></td><td>Your router, over Wi-Fi</td><td>Opening the router page, printers, casting, file transfer apps</td></tr>
<tr><td>Mobile-data IP</td><td>Your carrier</td><td>Rarely useful; often private or IPv6</td></tr>
<tr><td>Public IP, e.g. <code>203.0.113.42</code></td><td>The router's ISP, or the carrier on mobile data</td><td>Checking a VPN, seeing what sites see, geolocation questions</td></tr>
</tbody>
</table>

<h2>Find your public IP</h2>
<p>Open Chrome (or any browser) and go to <a href="/en">Show-IP.ir</a>. Your public IP address, country, city, carrier and approximate map position appear instantly, with a security check. Your public IP changes depending on how you are connected: on home Wi-Fi it is your home connection's address, while on mobile data it is a carrier address that is shared with other customers and changes often. For that reason the city on the map can be wrong on mobile data &mdash; see <a href="/en/blog/ip-geolocation-accuracy">why IP location is sometimes off</a> and <a href="/en/blog/what-is-cgnat">what CGNAT is</a>.</p>

<h2>Find your local Wi-Fi IP</h2>
<p>Menu names differ between Pixel, Samsung, Xiaomi and others, but the path is similar:</p>
<ol>
<li>Open <strong>Settings</strong> &rarr; <strong>Network &amp; internet</strong> (Samsung: <strong>Connections</strong>) &rarr; <strong>Wi-Fi</strong>.</li>
<li>Tap the <strong>gear icon</strong> (or the network name) of the network you are connected to.</li>
<li>Expand <strong>Advanced</strong> or <strong>View more</strong> if you see it.</li>
<li>Read <strong>IP address</strong>; <strong>Gateway</strong> is your router.</li>
</ol>
<p>Another place that works on many phones: <strong>Settings &rarr; About phone &rarr; Status information</strong> (sometimes <em>Status</em>). It lists the IP address of the connection currently in use &mdash; on mobile data that is the carrier-assigned address.</p>
<p>Developers can also use <code>adb shell ip addr show wlan0</code> from a computer, or <code>curl show-ip.ir</code> inside Termux for the public address.</p>

<h2>Use the gateway to reach the router</h2>
<p>The <strong>Gateway</strong> line is the router's address. Type it into the phone's browser to open the router's admin page, as explained in the <a href="/en/blog/router-login-192-168-1-1">router login guide</a>. Turn off any VPN first, or the page will not load.</p>

<h2>Troubleshooting</h2>
<h3>"Obtaining IP address…" never finishes, or the IP is 0.0.0.0 / 169.254.x.x</h3>
<p>The phone is not getting a reply from the router's DHCP server. Toggle Wi-Fi off and on, or switch airplane mode on for ten seconds. If it persists, tap the network, choose <strong>Forget</strong> and join again, then restart the router. A <code>169.254</code> address is a self-assigned fallback that has no internet. If only one phone fails, check whether the router has a MAC filter or a full DHCP pool.</p>
<h3>The IP keeps changing</h3>
<p>Two common causes. First, the router hands out leases and may give a new address after a while. Second, many phones use a <strong>randomized MAC address</strong> per Wi-Fi network, and some rotate it, so the router sees a new device. To keep one address, open the network's settings and pick <strong>Use device MAC</strong> (wording varies), then create a DHCP reservation in the router. Background: <a href="/en/blog/ip-address-vs-mac-address">IP vs MAC address</a>. You can also set <strong>IP settings &rarr; Static</strong> on the phone, but that only works if the address is outside the router's DHCP range, so a reservation is safer.</p>
<h3>The public IP changes all the time on mobile data</h3>
<p>That is normal: carriers assign addresses from large shared pools and change them when the connection resets. Toggling airplane mode often gives a new one, which is also a trick from <a href="/en/blog/how-to-change-your-ip-address">how to change your IP address</a>. For why home and mobile addresses differ, read <a href="/en/blog/static-vs-dynamic-ip">static vs dynamic IP</a>.</p>

<h2>Frequently asked</h2>
<h3>Why is the IP in Settings different from the one on Show-IP.ir?</h3>
<p>Settings shows your <em>local</em> address on Wi-Fi or the carrier's internal address on mobile data. Show-IP.ir shows the <em>public</em> address that the whole internet sees. Both are correct; see <a href="/en/blog/private-vs-public-ip">Private vs Public IP</a>.</p>
<h3>Does a VPN app change the IP shown in Settings?</h3>
<p>The public IP changes to the VPN server's. Settings may also list a separate address for the VPN tunnel. To make sure a VPN is working without leaks, follow <a href="/en/blog/check-vpn-ip-dns-webrtc-leak">this leak test</a>.</p>
<h3>Can someone find my home address from my phone's IP?</h3>
<p>No. An IP reveals a rough area and the provider, not a street address; see <a href="/en/blog/can-ip-reveal-your-location">what your IP can and cannot reveal</a>.</p>

<h2>Key takeaways</h2>
<ul>
<li>Public IP: open <a href="/en">Show-IP.ir</a> in your phone's browser &mdash; it differs between Wi-Fi and mobile data.</li>
<li>Local Wi-Fi IP: Settings &rarr; Wi-Fi &rarr; gear icon of your network &rarr; Advanced; Gateway is the router.</li>
<li>About phone &rarr; Status information shows the address of the active connection.</li>
<li>Stuck on "Obtaining IP address" or 169.254.x.x: toggle Wi-Fi, forget and rejoin, restart the router.</li>
<li>Randomized MAC addresses are a common reason a phone's local IP keeps changing.</li>
</ul>
HTML;
