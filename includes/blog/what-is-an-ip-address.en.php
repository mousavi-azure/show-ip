<?php
declare(strict_types=1);
return <<<'HTML'
<p>Every time your phone or computer connects to the internet, it's given a unique numeric label called an <strong>IP address</strong> (Internet Protocol address). It does exactly what a postal address does for your house: it tells every other device on the internet exactly where to send data so it reaches you.</p>

<p>Without an IP address, no website would know where to send your search results, and no server would know which device to answer. This guide explains what an IP address looks like, the different types, how your device gets one, what it reveals about you and how to look yours up.</p>

<h2>What does an IP address actually look like?</h2>
<p>The most common type you deal with today is <strong>IPv4</strong>, written as four numbers between 0 and 255 separated by dots, for example:</p>
<pre><code>203.0.113.42</code></pre>
<p>Each of the four numbers is one byte, so an IPv4 address is 32 bits long and there are about 4.3 billion of them &mdash; not enough for every device today. A newer version called <strong>IPv6</strong> also exists, covering a vastly larger address space and written as groups of hexadecimal numbers and letters separated by colons, such as <code>2001:db8::1</code>. We cover the differences in full in <a href="/en/blog/ipv4-vs-ipv6">IPv4 vs IPv6</a>.</p>
<p>An IP address usually comes with companions: a <em>subnet mask</em> that says which part of the number is the network and which part is the device (<a href="/en/blog/subnet-mask-cidr-explained">subnet masks and CIDR</a>), a <em>default gateway</em> that is the way out to the internet, and <em>DNS servers</em> that turn names into addresses (<a href="/en/blog/what-is-dns">what DNS is</a>).</p>

<h2>What does an IP address do?</h2>
<p>An IP address has two jobs: it <strong>identifies</strong> a network interface and it says <strong>where</strong> that interface is, so routers can forward data towards it. When you open a page, your request travels as small packets: from your device to the router, to your ISP, across several networks, to the server. Each packet carries your address as the sender and the server's address as the destination, and the reply uses them in reverse. You can watch this path yourself with <a href="/en/blog/ping-and-traceroute-guide">ping and traceroute</a>.</p>

<h2>Types of IP addresses</h2>
<table>
<thead><tr><th>Type</th><th>What it means</th><th>Read more</th></tr></thead>
<tbody>
<tr><td>Public</td><td>Routable on the internet; shared by your whole home connection</td><td><a href="/en/blog/private-vs-public-ip">Private vs public</a></td></tr>
<tr><td>Private</td><td>Used only inside a local network, e.g. <code>192.168.1.20</code></td><td><a href="/en/blog/private-vs-public-ip">Private vs public</a></td></tr>
<tr><td>Dynamic</td><td>Assigned temporarily and may change</td><td><a href="/en/blog/static-vs-dynamic-ip">Static vs dynamic</a></td></tr>
<tr><td>Static</td><td>Fixed permanently, used by servers</td><td><a href="/en/blog/get-static-ip-iran">Getting a static IP</a></td></tr>
<tr><td>IPv4 / IPv6</td><td>The two address formats</td><td><a href="/en/blog/ipv4-vs-ipv6">IPv4 vs IPv6</a></td></tr>
</tbody>
</table>
<p>These categories overlap: your phone's Wi-Fi address is private <em>and</em> dynamic, while a website's server usually has a public, static, IPv4 and IPv6 address.</p>

<h2>Where does your IP address come from?</h2>
<p>When you connect to the internet &mdash; over mobile data, home Wi-Fi, or at the office &mdash; your internet service provider (ISP) assigns your connection a public IP address. That's the address every website you visit actually sees. Meanwhile, every device inside your home or office network (router, laptop, printer) also has a private IP address that only means something inside that local network. We explain the difference in <a href="/en/blog/private-vs-public-ip">Private vs Public IP</a>.</p>
<p>Inside a network, addresses are handed out automatically by <strong>DHCP</strong>, in four steps often remembered as DORA:</p>
<ol>
<li><strong>Discover:</strong> a new device shouts "is there a DHCP server?"</li>
<li><strong>Offer:</strong> the router offers an address, e.g. <code>192.168.1.23</code>, with a lease time.</li>
<li><strong>Request:</strong> the device says "yes, I'll take that one."</li>
<li><strong>Acknowledge:</strong> the router confirms, and the device is online.</li>
</ol>
<p>When this fails you get an address starting with <code>169.254</code>, which means "no answer from DHCP" (see the <a href="/en/blog/find-ip-address-windows">Windows guide</a> for fixes).</p>
<p>At the top of the hierarchy, a central registry hands large blocks to five regional registries, which allocate them to ISPs and big organisations, which in turn assign addresses to customers. Each block is recorded together with the organisation that holds it and its network number (<a href="/en/blog/what-is-asn">ASN</a>).</p>

<h2>Does your IP address ever change?</h2>
<p>Not necessarily. Most ISPs assign IP addresses dynamically, meaning yours might change when you restart your router or after a few days. Some services and servers instead use a static IP that never changes. On mobile data, many customers also share one address through <a href="/en/blog/what-is-cgnat">CGNAT</a>, which is why mobile IPs change often. The full breakdown is in <a href="/en/blog/static-vs-dynamic-ip">Static vs Dynamic IP</a>, and the methods for getting a new one are in <a href="/en/blog/how-to-change-your-ip-address">how to change your IP address</a>.</p>

<h2>What does an IP address reveal about you?</h2>
<p>Blocks of IP addresses are allocated to ISPs and regions and recorded in public databases. That's how a service like this one can estimate your country, city, and ISP from your IP address with reasonably good accuracy &mdash; though not GPS-level precision, and sometimes the wrong city (<a href="/en/blog/ip-geolocation-accuracy">why</a>). It does <em>not</em> reveal your name or street address, which only your ISP can connect to your account; read <a href="/en/blog/can-ip-reveal-your-location">what an IP can and cannot reveal</a>. If you want to mask it, see <a href="/en/blog/how-to-hide-your-ip">how to hide your IP</a>.</p>

<h2>How do I check my current IP address?</h2>
<p>The simplest way is to open the <a href="/en">Show-IP.ir homepage</a> &mdash; your public IP address, country, city, ISP, and even connection security status show up instantly, no installation required. It always shows the address of the connection you are using right now. From a terminal, <code>curl show-ip.ir</code> prints just the address.</p>
<p>If you're on a specific operating system and want to see your local (in-network) IP too, check the platform-specific guide: <a href="/en/blog/find-ip-address-windows">Windows</a>, <a href="/en/blog/find-ip-address-mac">Mac</a>, <a href="/en/blog/find-ip-address-linux">Linux</a>, <a href="/en/blog/find-ip-address-android">Android</a>, and <a href="/en/blog/find-ip-address-iphone">iPhone</a>. To open your router's settings, which sit at a private address, use the <a href="/en/blog/router-login-192-168-1-1">router login guide</a>.</p>

<h2>Frequently asked</h2>
<h3>Is an IP address the same as a MAC address?</h3>
<p>No. A MAC address is a hardware identifier that stays within the local network; an IP address is a logical address used to route data across networks. They work together; see <a href="/en/blog/ip-address-vs-mac-address">IP vs MAC address</a>.</p>
<h3>Can two devices have the same IP address?</h3>
<p>Not on the same network at the same time; that causes a conflict. Different networks can reuse the same private addresses, and many devices can share one public address through NAT.</p>
<h3>Is it dangerous to share my IP address?</h3>
<p>Normally no. Websites you visit already see it. It becomes a concern only in specific cases, such as an attacker targeting a game or a stream, where a VPN helps.</p>

<h2>Key takeaways</h2>
<ul>
<li>An IP address is the numeric identifier for any device on the internet &mdash; it works like a postal address for data.</li>
<li>There are two main versions: IPv4 (still the most common) and IPv6 (the newer generation with a much larger address space).</li>
<li>Every device has both a private IP address (inside its local network) and a public IP address (visible to the internet).</li>
<li>An IP address can be static or dynamic, depending on the ISP's or server's configuration, and is usually given out automatically by DHCP.</li>
<li>It reveals your country, ISP and rough area, not your name or exact address.</li>
<li>Checking your current IP address takes seconds &mdash; just open the <a href="/en">homepage</a>.</li>
</ul>
HTML;
