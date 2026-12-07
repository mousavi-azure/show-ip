<?php
declare(strict_types=1);
return <<<'HTML'
<p>If you've ever looked at an IP address, it probably looked something like <code>203.0.113.42</code> &mdash; that's an <strong>IPv4</strong> address. But the internet is gradually moving to a newer generation called <strong>IPv6</strong>, which looks like <code>2001:db8::1</code>. Here's what's different, why the change is happening, which one you're probably using, and what it means for privacy and for the problems you may run into.</p>

<h2>What is IPv4?</h2>
<p>IPv4 is made of four numbers between 0 and 255, separated by dots (like <code>192.168.1.10</code>). Under the hood that is a 32-bit number, which provides about <strong>4.3 billion</strong> unique addresses (2<sup>32</sup>). That seemed enormous in the 1980s, but it has run out in practice: the central registry handed out its last free blocks in 2011, and the regional registries followed over the next years. New customers now often receive a shared address or buy one second-hand. Part of the answer was <a href="/en/blog/private-vs-public-ip">private addresses and NAT</a>, and later <a href="/en/blog/what-is-cgnat">CGNAT</a>, which lets many customers share one public IPv4 address.</p>

<h2>What is IPv6?</h2>
<p>IPv6 was designed to remove that shortage. It is a 128-bit number written as eight groups of four hexadecimal digits, separated by colons:</p>
<pre><code>2001:0db8:85a3:0000:0000:8a2e:0370:7334</code></pre>
<p>That structure provides roughly <strong>340 undecillion</strong> addresses (2<sup>128</sup>, about 3.4&times;10<sup>38</sup>) &mdash; enough to give every device on Earth, and every grain of sand, many addresses of its own. Because the addresses are long, there are two shortening rules:</p>
<ol>
<li>Leading zeros in a group can be dropped: <code>0db8</code> becomes <code>db8</code>.</li>
<li>One run of all-zero groups can be replaced by <code>::</code> (only once per address).</li>
</ol>
<p>So <code>2001:0db8:0000:0000:0000:0000:0000:0001</code> is written <code>2001:db8::1</code>.</p>
<table>
<thead><tr><th>IPv6 range</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td><code>::1</code></td><td>Loopback (like <code>127.0.0.1</code>)</td></tr>
<tr><td><code>fe80::/10</code></td><td>Link-local: automatic, works only on the local link</td></tr>
<tr><td><code>fc00::/7</code></td><td>Unique local: the IPv6 counterpart of private addresses</td></tr>
<tr><td><code>2000::/3</code></td><td>Global unicast: normal public addresses</td></tr>
<tr><td><code>2001:db8::/32</code></td><td>Reserved for documentation and examples</td></tr>
</tbody>
</table>

<h2>Key differences</h2>
<table>
<thead><tr><th>Feature</th><th>IPv4</th><th>IPv6</th></tr></thead>
<tbody>
<tr><td>Address length</td><td>32 bits</td><td>128 bits</td></tr>
<tr><td>Format</td><td>Dotted decimal (192.168.1.1)</td><td>Colon-separated hex (2001:db8::1)</td></tr>
<tr><td>Address count</td><td>~4.3 billion</td><td>Effectively unlimited</td></tr>
<tr><td>NAT (address sharing)</td><td>Usually required</td><td>Usually unnecessary</td></tr>
<tr><td>Configuration</td><td>Manual or DHCP</td><td>Automatic (SLAAC) or DHCPv6</td></tr>
<tr><td>Typical home subnet</td><td>/24 (254 hosts), see <a href="/en/blog/subnet-mask-cidr-explained">CIDR</a></td><td>/64 (a huge block per network)</td></tr>
<tr><td>Broadcast</td><td>Yes</td><td>No &mdash; multicast instead</td></tr>
<tr><td>Support today</td><td>Universal</td><td>Growing, not yet universal</td></tr>
</tbody>
</table>

<h2>Why hasn't everyone switched to IPv6 yet?</h2>
<p>A full migration requires updating routers, ISPs, servers, and legacy software, and the two protocols cannot talk to each other directly. Instead of a switch-over day, the internet runs <strong>dual-stack</strong>: devices and servers have both kinds of address and use whichever works, preferring IPv6 when it is available. Other bridges exist &mdash; tunnels, and translators such as NAT64 &mdash; for networks that are IPv6-only. Meanwhile, NAT and CGNAT keep IPv4 alive, with the side effects of shared reputation and no inbound connections (<a href="/en/blog/what-is-port-forwarding">port forwarding</a> fails).</p>

<h2>Which one am I using?</h2>
<p>Open the <a href="/en">Show-IP.ir homepage</a>. The address shown is the one your device used to reach the site: dots mean that connection was IPv4, colons mean IPv6. Many networks run both, so the same device can show either one depending on the site. You can also look on the device itself &mdash; <code>ipconfig</code> on Windows, <code>ip -6 addr</code> on Linux &mdash; as described in the guides for <a href="/en/blog/find-ip-address-windows">Windows</a> and <a href="/en/blog/find-ip-address-linux">Linux</a>; IPv6 lines are called "IPv6 Address" or <code>inet6</code>.</p>

<h2>Privacy and security: what changes with IPv6</h2>
<ul>
<li><strong>Privacy extensions.</strong> Modern systems create temporary IPv6 addresses that rotate, so the address websites see is not a permanent fingerprint of your device.</li>
<li><strong>No NAT is not "no firewall".</strong> With IPv6 every device can have a public address, so the router's firewall must still block unsolicited inbound traffic. Home routers do this by default.</li>
<li><strong>VPN leaks.</strong> A VPN that only handles IPv4 can leave IPv6 traffic outside the tunnel and reveal your real address; test it with the <a href="/en/blog/check-vpn-ip-dns-webrtc-leak">VPN leak check</a>.</li>
<li><strong>Location.</strong> IPv6 does not reveal a more exact location than IPv4; it still maps to a provider and a rough region (<a href="/en/blog/can-ip-reveal-your-location">what an IP can reveal</a>).</li>
</ul>

<h2>Frequently asked</h2>
<h3>Is IPv6 faster than IPv4?</h3>
<p>Not by itself; speed depends on the network path. It can feel better where IPv4 sits behind CGNAT, because IPv6 traffic avoids that extra translation.</p>
<h3>Should I disable IPv6?</h3>
<p>Usually no. Disabling it can break some services and does not make you safer. If a specific problem points to IPv6 (for example a VPN leak), fix it in the VPN or router first.</p>
<h3>Will IPv4 stop working?</h3>
<p>No. IPv4 will be around for many years; the two will coexist.</p>

<h2>Key takeaways</h2>
<ul>
<li>IPv4 is older, more common, and limited to about 4.3 billion addresses.</li>
<li>IPv6 is newer, written in hexadecimal with colons, and effectively never runs out of addresses.</li>
<li>Most networks today run both simultaneously (dual-stack).</li>
<li>NAT and CGNAT are what let IPv4 networks keep working despite the address shortage.</li>
<li>If an IP result on <a href="/en">Show-IP.ir</a> has colons it is IPv6; test your VPN for IPv6 leaks.</li>
</ul>
HTML;
