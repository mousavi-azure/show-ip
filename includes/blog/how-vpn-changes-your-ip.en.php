<?php
declare(strict_types=1);
return <<<'HTML'
<p>Turn a VPN on, and within seconds your public IP address changes. But what's actually happening behind the scenes, how real is that change, and what does it <em>not</em> protect? This guide follows a request step by step, shows who can see what with and without a VPN, explains how websites still recognise VPN addresses, and gives you a quick way to confirm that yours is doing its job.</p>

<h2>What a VPN actually does to your IP</h2>
<p>A VPN (Virtual Private Network) creates an encrypted tunnel between your device and a server somewhere else in the world. All of your internet traffic first passes through that tunnel and exits from the VPN server. A simplified view:</p>
<pre><code>Without VPN:  your device -> your ISP -> website            (website sees your ISP's IP)
With VPN:     your device -> [encrypted tunnel] -> VPN server -> website
                                                   (website sees 198.51.100.7, the VPN server's IP)</code></pre>
<p>As a result:</p>
<ul>
<li>Websites and services you visit see the VPN server's IP address &mdash; not your real one.</li>
<li>The location shown also reflects the VPN server's location, not your actual location.</li>
<li>Your ISP can still see that you're connected to a VPN server, but the traffic content itself is encrypted and unreadable.</li>
</ul>

<h2>Who sees what</h2>
<table>
<thead><tr><th>Who</th><th>Without a VPN</th><th>With a VPN</th></tr></thead>
<tbody>
<tr><td>The website</td><td>Your public IP, ISP and rough location</td><td>The VPN server's IP, ISP (the VPN host) and location</td></tr>
<tr><td>Your ISP</td><td>Which sites you contact</td><td>Only that you talk to a VPN server, and how much data</td></tr>
<tr><td>Someone on the same Wi-Fi</td><td>Unencrypted traffic and the sites you contact</td><td>Encrypted traffic to the VPN server</td></tr>
<tr><td>The VPN provider</td><td>&mdash;</td><td>Your real IP and, technically, the sites you visit</td></tr>
</tbody>
</table>
<p>In other words, a VPN moves trust from your ISP to your VPN provider; it does not remove it.</p>

<h2>How the connection works (briefly)</h2>
<ol>
<li>The VPN app authenticates with the server and agrees on encryption keys.</li>
<li>The app adds a virtual network adapter and sends your traffic into it, encrypted. Your normal local IP stays the same (<a href="/en/blog/private-vs-public-ip">private vs public IP</a>).</li>
<li>The server decrypts the traffic and forwards it to the destination using its own public address, then sends the replies back through the tunnel.</li>
</ol>
<p>Common protocols are <strong>WireGuard</strong> (modern and fast), <strong>OpenVPN</strong> (mature and flexible) and <strong>IKEv2</strong> (good on phones when switching networks). A <strong>kill switch</strong> blocks all traffic if the tunnel drops, so your real IP does not slip out.</p>

<h2>How is a VPN different from a proxy?</h2>
<p>Both change your apparent IP address, but a proxy usually only routes traffic from one specific app or browser and often doesn't encrypt it, while a VPN routes your device's entire traffic through an encrypted tunnel. That's why a VPN is generally considered more reliable for privacy than a free proxy. A full comparison with Tor is in <a href="/en/blog/proxy-vs-vpn-vs-tor">Proxy vs VPN vs Tor</a>.</p>

<h2>How do websites detect that an IP belongs to a VPN?</h2>
<p>Specialized services maintain lists of IP ranges belonging to known datacenters and VPN providers. When your IP address appears on one of those lists, it gets flagged as "datacenter/VPN." Signs they look for:</p>
<ul>
<li><strong>A hosting-company network.</strong> The address belongs to a datacenter rather than a home ISP (see <a href="/en/blog/what-is-asn">what an ASN is</a>).</li>
<li><strong>Many users on one address.</strong> VPN servers share an IP among hundreds of people, and some of them behave badly, which can earn CAPTCHAs or blocks (<a href="/en/blog/check-ip-blacklist">IP blacklists</a>).</li>
<li><strong>Mismatches.</strong> A browser language or time zone that does not fit the IP's country is a hint.</li>
<li><strong>Leaks.</strong> DNS requests or WebRTC that reveal your real address (see the <a href="/en/blog/check-vpn-ip-dns-webrtc-leak">VPN leak test</a>).</li>
</ul>
<p>You can try the detection on your own connection right now: open the <a href="/en">Show-IP.ir homepage</a> and check the "Security Check" section &mdash; if a VPN is active, "VPN / Datacenter" will usually flip to "Yes." Remember that Show-IP.ir reports on the address you are connecting from, so it checks your own VPN; it is not a tool for looking up other people's addresses.</p>

<h2>What changes and what stays the same</h2>
<table>
<thead><tr><th>Item</th><th>Changes with a VPN?</th></tr></thead>
<tbody>
<tr><td>Public IP, country, city, ISP/ASN seen by sites</td><td>Yes &mdash; they become the VPN server's</td></tr>
<tr><td>Local IP (192.168.x.x) and MAC address</td><td>No</td></tr>
<tr><td>Browser cookies, logins, fingerprint</td><td>No</td></tr>
<tr><td>Speed and ping</td><td>Usually a bit worse; sometimes better on a well-chosen route</td></tr>
<tr><td>DNS</td><td>Should go through the VPN; check for leaks</td></tr>
</tbody>
</table>

<h2>Does a VPN completely hide your IP address?</h2>
<p>A VPN hides your real address from the websites you visit, but that's not the same as being completely anonymous &mdash; your VPN provider can, in theory, still see your connection unless it has a genuine no-log policy, and logging in to accounts still identifies you. For a full comparison of ways to hide your IP &mdash; including VPN, Tor, and proxies &mdash; read <a href="/en/blog/how-to-hide-your-ip">How to Hide Your IP Address</a>.</p>

<h2>Quick test: is my VPN changing my IP?</h2>
<ol>
<li>Open <a href="/en">Show-IP.ir</a> with the VPN off and note the IP, country and ISP.</li>
<li>Connect the VPN and refresh. The IP, country and ISP should all be different.</li>
<li>Run the <a href="/en/blog/check-vpn-ip-dns-webrtc-leak">leak check</a> once, and again after you switch servers or networks.</li>
</ol>

<h2>Frequently asked</h2>
<h3>Does a VPN give me a static IP?</h3>
<p>Usually not: you share a server address with other users. Some providers sell a <em>dedicated IP</em> for an extra fee, which is useful for allow-lists and avoiding shared-IP CAPTCHAs.</p>
<h3>Will a VPN lower my ping in games?</h3>
<p>Rarely, and only when your ISP's route is bad. Normally it adds a little latency; see <a href="/en/blog/reduce-ping-online-games">reducing ping</a>.</p>
<h3>Can a VPN change my IP to a particular city?</h3>
<p>It changes it to where the server is. Location databases may still place a server inaccurately (<a href="/en/blog/ip-geolocation-accuracy">geolocation accuracy</a>).</p>

<h2>Key takeaways</h2>
<ul>
<li>A VPN replaces your real IP address with the VPN server's address and encrypts your traffic between you and the server.</li>
<li>The location shown reflects the VPN server's location, not your actual one.</li>
<li>Your VPN provider can see what your ISP no longer sees, so choose one you trust.</li>
<li>Services can detect a VPN connection by checking known IP ranges, and leaks can still expose you.</li>
<li>You can see your IP change and VPN detection status right now on <a href="/en">Show-IP.ir</a>.</li>
</ul>
HTML;
