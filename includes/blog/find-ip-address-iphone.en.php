<?php
declare(strict_types=1);
return <<<'HTML'
<p>Your iPhone has a <strong>local IP address</strong> on the Wi-Fi network and a <strong>public IP address</strong> that websites see, and Apple's Settings app only shows the first one. This guide walks through where to find each, how to read the IPv4 screen, what Private Relay and the Private Wi-Fi Address do to the numbers you see, and how to fix a phone that shows <code>169.254</code> or keeps getting a new address.</p>

<h2>Local vs public IP on an iPhone</h2>
<table>
<thead><tr><th></th><th>Wi-Fi (local) IP</th><th>Public IP</th></tr></thead>
<tbody>
<tr><td>Example</td><td><code>192.168.1.25</code></td><td><code>203.0.113.42</code></td></tr>
<tr><td>Seen by</td><td>Devices on the same Wi-Fi</td><td>Every website and app server</td></tr>
<tr><td>Where to look</td><td>Settings &rarr; Wi-Fi</td><td>Safari, on a page like Show-IP.ir</td></tr>
<tr><td>On mobile data</td><td>Not shown in Settings</td><td>Carrier address, shared and changing</td></tr>
</tbody>
</table>

<h2>Find your public IP</h2>
<p>Open Safari (or any browser) and go to <a href="/en">Show-IP.ir</a>. The public IP, country, city, carrier and the connection's security status show up instantly, with no app to install. Check it once on Wi-Fi and once on mobile data: the addresses are different because your home connection and your carrier are different networks.</p>
<p>If the result looks odd, remember that an iPhone has a few features that deliberately change what websites see:</p>
<ul>
<li><strong>iCloud Private Relay</strong> (part of iCloud+) sends Safari traffic through Apple's relay, so sites see a relay address and a rough region rather than your own.</li>
<li><strong>Limit IP Address Tracking</strong> hides your IP from known trackers in Mail and Safari.</li>
<li>A <strong>VPN</strong> replaces the address with the VPN server's (<a href="/en/blog/how-vpn-changes-your-ip">how that works</a>).</li>
</ul>
<p>Turn them off temporarily if you want to see your real connection address.</p>

<h2>Find your local Wi-Fi IP</h2>
<ol>
<li>Open <strong>Settings</strong> &rarr; <strong>Wi-Fi</strong>.</li>
<li>Tap the <strong>(i)</strong> icon next to the network you are connected to.</li>
<li>Scroll to <strong>IPv4 Address</strong>.</li>
<li>Read <strong>IP Address</strong> (your phone), <strong>Subnet Mask</strong> and <strong>Router</strong> (the gateway).</li>
</ol>
<table>
<thead><tr><th>Line on the screen</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td>Configure IP: <em>Automatic</em></td><td>The router assigns the address through DHCP (the normal case)</td></tr>
<tr><td>IP Address</td><td>Your iPhone's local IP</td></tr>
<tr><td>Subnet Mask</td><td>Size of the local network, e.g. <code>255.255.255.0</code> (<a href="/en/blog/subnet-mask-cidr-explained">subnet masks explained</a>)</td></tr>
<tr><td>Router</td><td>The gateway; type it in Safari to open the router page (<a href="/en/blog/router-login-192-168-1-1">router login guide</a>)</td></tr>
<tr><td>Renew Lease</td><td>Asks the router for a fresh address</td></tr>
</tbody>
</table>
<p>If you share the connection with a Mac or PC through <strong>Personal Hotspot</strong>, the iPhone is the router for those devices and uses addresses in the <code>172.20.10.x</code> range, with the iPhone itself at <code>172.20.10.1</code>.</p>

<h2>Troubleshooting</h2>
<h3>The address starts with 169.254 or Wi-Fi says "No Internet Connection"</h3>
<p>A <code>169.254</code> address is a self-assigned fallback: the iPhone found no DHCP server. Turn Wi-Fi off and on, tap <strong>Renew Lease</strong>, then try <strong>Forget This Network</strong> and join again. If it still fails, restart the router. If only this phone fails, the router may be blocking it or have run out of addresses to give.</p>
<h3>The IP keeps changing</h3>
<p>Each Wi-Fi network has a <strong>Private Wi-Fi Address</strong> switch on the same screen. It gives the phone a different hardware (MAC) address per network and, in newer iOS versions, can rotate it. The router sees a new device and may issue a new IP. Setting it to Fixed (or off) for your home network, plus a DHCP reservation in the router, makes the address stable. The relationship between the two kinds of addresses is covered in <a href="/en/blog/ip-address-vs-mac-address">IP vs MAC address</a>.</p>
<h3>My public IP changes every few hours on mobile data</h3>
<p>That is normal for carriers, which hand out addresses from shared pools (<a href="/en/blog/what-is-cgnat">CGNAT</a>) and change them when the connection resets. At home, the public address stays longer but is still usually dynamic; see <a href="/en/blog/static-vs-dynamic-ip">static vs dynamic IP</a>.</p>
<h3>Show-IP.ir shows the wrong city</h3>
<p>Mobile and relay addresses often map to the carrier's gateway city. This is a limit of IP-based location, explained in <a href="/en/blog/ip-geolocation-accuracy">IP geolocation accuracy</a>.</p>

<h2>Frequently asked</h2>
<h3>Can I see my cellular IP in Settings?</h3>
<p>No, iOS does not list it. Open Show-IP.ir over mobile data to see the public address your carrier presents to the internet.</p>
<h3>Is the IP shown in Settings my "real" IP?</h3>
<p>It is your real <em>local</em> IP. The address that identifies you to websites is the public one, and it belongs to your connection, not to the phone. Learn what it can reveal in <a href="/en/blog/can-ip-reveal-your-location">can someone find your location from your IP</a>.</p>
<h3>Does a static IP setting on the iPhone give me a fixed public IP?</h3>
<p>No. <strong>Configure IP &rarr; Manual</strong> only fixes the local address; the public one still comes from your provider (<a href="/en/blog/get-static-ip-iran">getting a static public IP</a>).</p>

<h2>Key takeaways</h2>
<ul>
<li>Public IP: open <a href="/en">Show-IP.ir</a> in Safari &mdash; on Wi-Fi and mobile data it is different.</li>
<li>Local Wi-Fi IP: Settings &rarr; Wi-Fi &rarr; (i) next to the network &rarr; IPv4 Address; Router is the gateway.</li>
<li>Private Relay, Limit IP Address Tracking and VPNs change what websites see, not what Settings shows.</li>
<li>169.254.x.x: toggle Wi-Fi, Renew Lease, forget the network, restart the router.</li>
<li>Private Wi-Fi Address can make the local IP change; use a DHCP reservation for a stable one.</li>
</ul>
HTML;
