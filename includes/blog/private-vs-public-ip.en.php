<?php
declare(strict_types=1);
return <<<'HTML'
<p>Open your home router's settings and you'll probably see an address like <code>192.168.1.1</code>. But open this website, and a completely different address shows up. How are these two related, and why are they different? The short version: the first is a <strong>private</strong> address that only exists inside your home, the second is the <strong>public</strong> address of your whole connection. This guide explains the ranges, how a router translates between them, how to tell which one you are looking at, and what it means for security and port forwarding.</p>

<h2>What is a private IP address?</h2>
<p>A private IP address only means something inside one local network (home, office, coffee shop) and isn't reachable from outside that network. Your router assigns a private IP to every device that connects &mdash; laptop, phone, printer &mdash; so they can talk to each other and to the router. Because these addresses never appear on the public internet, millions of homes can reuse the very same ones.</p>
<p>Three standard ranges are reserved for private use (defined in RFC 1918):</p>
<table>
<thead><tr><th>Range</th><th>CIDR</th><th>Addresses</th><th>Typical use</th></tr></thead>
<tbody>
<tr><td><code>10.0.0.0</code> to <code>10.255.255.255</code></td><td><code>10.0.0.0/8</code></td><td>About 16.7 million</td><td>Large companies, some ISP equipment</td></tr>
<tr><td><code>172.16.0.0</code> to <code>172.31.255.255</code></td><td><code>172.16.0.0/12</code></td><td>About 1 million</td><td>Mid-size networks, Docker</td></tr>
<tr><td><code>192.168.0.0</code> to <code>192.168.255.255</code></td><td><code>192.168.0.0/16</code></td><td>65,536</td><td>Home routers (<code>192.168.0.x</code>, <code>192.168.1.x</code>)</td></tr>
</tbody>
</table>
<p>A few other special ranges are easy to confuse with these. <code>127.0.0.0/8</code> is loopback (your own machine), <code>169.254.0.0/16</code> is the self-assigned fallback you see when DHCP fails, and <code>100.64.0.0/10</code> is the shared range ISPs use for <a href="/en/blog/what-is-cgnat">CGNAT</a>. None of them are public.</p>

<h2>What is a public IP address?</h2>
<p>A public IP address is what your ISP assigns to your entire home or office connection, and it's visible and reachable from anywhere on the internet. It is globally unique at any moment, and it is the address websites actually see, the one that <a href="/en">Show-IP.ir</a> displays and the one that location databases map to a country, ISP and rough region (<a href="/en/blog/can-ip-reveal-your-location">what it reveals</a>).</p>

<h2>So how do multiple devices share one public IP?</h2>
<p>The answer is a process called <strong>NAT</strong> (Network Address Translation). Your router rewrites the source address of every outgoing request, remembers which device sent it, and routes the reply back to the right one. A simplified example:</p>
<table>
<thead><tr><th>Device sends from (private)</th><th>Internet sees (public)</th></tr></thead>
<tbody>
<tr><td><code>192.168.1.20:51000</code> (laptop)</td><td><code>203.0.113.42:40001</code></td></tr>
<tr><td><code>192.168.1.31:51000</code> (phone)</td><td><code>203.0.113.42:40002</code></td></tr>
</tbody>
</table>
<p>Both devices appear as the same address with different port numbers. That's why five people in the same house can be online at once, yet the internet sees them all under one shared public IP address. NAT is also one of the reasons the internet still works despite the IPv4 address shortage &mdash; something we cover in more detail in <a href="/en/blog/ipv4-vs-ipv6">IPv4 vs IPv6</a>.</p>
<p>The flip side: an unsolicited connection from outside has no table entry, so the router drops it. To let something in &mdash; a camera, a game server &mdash; you create a rule yourself; see <a href="/en/blog/what-is-port-forwarding">port forwarding</a>.</p>

<h2>Quick comparison</h2>
<table>
<thead><tr><th>Feature</th><th>Private IP</th><th>Public IP</th></tr></thead>
<tbody>
<tr><td>Example</td><td><code>192.168.1.20</code></td><td><code>203.0.113.42</code></td></tr>
<tr><td>Visible to</td><td>Local network only</td><td>The whole internet</td></tr>
<tr><td>Assigned by</td><td>Your router</td><td>Your ISP</td></tr>
<tr><td>Uniqueness</td><td>Can repeat across different networks</td><td>Globally unique</td></tr>
<tr><td>Reachable from outside</td><td>No</td><td>Yes, subject to the router's firewall</td></tr>
<tr><td>Has a geolocation</td><td>No</td><td>Yes, approximate</td></tr>
<tr><td>Cost</td><td>Free</td><td>Included, or extra for a fixed one (<a href="/en/blog/static-vs-dynamic-ip">static vs dynamic</a>)</td></tr>
</tbody>
</table>

<h2>How can I tell which one I'm looking at?</h2>
<ol>
<li><strong>Check the number.</strong> If it starts with <code>10.</code>, <code>192.168.</code>, or <code>172.16</code>&ndash;<code>172.31</code>, it is private.</li>
<li><strong>Compare the router's WAN address with Show-IP.ir.</strong> Log in to your router (<a href="/en/blog/router-login-192-168-1-1">router login guide</a>) and read the WAN or Internet IP. Open the <a href="/en">homepage</a> to see the public IP. If they match, your router has a real public address. If they differ, your provider adds another layer of NAT (CGNAT) and you do not control a public address.</li>
<li><strong>Find your device's local IP.</strong> The guides for <a href="/en/blog/find-ip-address-windows">Windows</a>, <a href="/en/blog/find-ip-address-android">Android</a> and other systems show how.</li>
</ol>

<h2>Are private addresses safer?</h2>
<p>Partly. Because outside traffic cannot start a connection to a private address, NAT works like a rough shield &mdash; but it is not a replacement for a firewall, strong Wi-Fi and router passwords, or updates. Features such as UPnP can open ports automatically, so turn them off if you do not need them. Also remember that your <em>public</em> IP is still visible to every site you visit, and a VPN can replace it (<a href="/en/blog/how-to-hide-your-ip">how to hide your IP</a>).</p>

<h2>Frequently asked</h2>
<h3>Is 192.168.1.1 my IP address?</h3>
<p>It is your router's private address inside your home. The IP you show to the internet is your public one.</p>
<h3>Can two networks use the same private IP?</h3>
<p>Yes, and they almost always do. That is exactly what private ranges are for. Conflicts matter only when two such networks are joined, for example over a VPN.</p>
<h3>Why does my router's WAN IP start with 100.64?</h3>
<p>That range is reserved for carrier-grade NAT. Your ISP shares one public address among many customers, as covered in the <a href="/en/blog/what-is-cgnat">CGNAT article</a>.</p>

<h2>Key takeaways</h2>
<ul>
<li>A private IP address only matters inside your local network and isn't visible from outside.</li>
<li>A public IP address is what the entire internet, including this site, actually sees.</li>
<li>NAT lets multiple devices share a single public IP address and blocks unsolicited inbound connections.</li>
<li>If your router's WAN IP differs from the one on <a href="/en">Show-IP.ir</a>, you are behind another layer of NAT.</li>
</ul>
HTML;
