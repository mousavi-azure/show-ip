<?php
declare(strict_types=1);
return <<<'HTML'
<p>If you've ever noticed your home IP address is different from yesterday, it's because most internet connections use a <strong>dynamic</strong> IP address. Some servers and services, on the other hand, use a <strong>static</strong> IP that never changes. What's the difference, which one do you actually need, and how can you get the benefits of a stable address without paying for it? This guide covers both, including the often-missed fact that "static vs dynamic" applies to your <em>local</em> address too, not only to the public one.</p>

<h2>What is a dynamic IP address?</h2>
<p>With a dynamic IP, your ISP temporarily assigns your connection an address from a shared pool, using a protocol called DHCP. The address comes with a <strong>lease</strong>: a time limit after which it is renewed or replaced. It can change after restarting your router, when its lease time expires, after an outage, or sometimes for no obvious reason at all. Nearly all home and mobile connections are dynamic by default, since it's far more efficient for an ISP managing a limited pool of addresses. How often it changes varies a lot: some providers keep the same address for weeks, mobile carriers may change it within hours.</p>

<h2>What is a static IP address?</h2>
<p>With a static IP, a specific address is permanently assigned to a connection or server and doesn't change unless it's manually reconfigured. This type usually has to be purchased separately from an ISP or hosting provider, and it's essential for anything that needs a reliable, permanent address. Since IPv4 addresses are scarce, the extra fee is often noticeable. The step-by-step process is in <a href="/en/blog/get-static-ip-iran">how to get a static IP from your ISP</a>.</p>

<h2>Quick comparison</h2>
<table>
<thead><tr><th>Feature</th><th>Dynamic IP</th><th>Static IP</th></tr></thead>
<tbody>
<tr><td>Cost</td><td>Usually free (default)</td><td>Usually an extra cost</td></tr>
<tr><td>Stability</td><td>May change</td><td>Always stays the same</td></tr>
<tr><td>Setup</td><td>Automatic (DHCP)</td><td>Requested from the ISP or configured manually</td></tr>
<tr><td>Best for</td><td>Regular home and mobile users</td><td>Servers, DNS, remote security cameras</td></tr>
<tr><td>Privacy</td><td>Slightly harder to track long-term</td><td>Easier to track long-term</td></tr>
<tr><td>Security exposure</td><td>Lower: a moving target</td><td>Higher: a fixed target that scanners can find again</td></tr>
</tbody>
</table>

<h2>Static vs dynamic on your local network</h2>
<p>Inside your home, your router also hands out dynamic addresses, which is why a printer can be <code>192.168.1.15</code> today and <code>192.168.1.22</code> tomorrow. If you need a device to stay put, you have two ways:</p>
<ol>
<li><strong>DHCP reservation (recommended).</strong> In the router's settings, tie an address to the device's MAC address. The device still asks for an address automatically but always receives the same one. See <a href="/en/blog/router-login-192-168-1-1">router login</a> and <a href="/en/blog/ip-address-vs-mac-address">IP vs MAC address</a>.</li>
<li><strong>Manual static address.</strong> Configure the address on the device itself. Pick one outside the router's DHCP range to avoid conflicts, and enter the correct gateway and subnet mask (<a href="/en/blog/subnet-mask-cidr-explained">subnet masks</a>).</li>
</ol>
<p>This local stability is what you need for port forwarding to keep working (<a href="/en/blog/what-is-port-forwarding">port forwarding explained</a>). It has nothing to do with your public IP.</p>

<h2>A middle path: dynamic DNS</h2>
<p>If you only need to reach your home from outside and your public IP changes, a <strong>dynamic DNS</strong> (DDNS) service can bridge the gap. You get a hostname such as <code>myhome.example.net</code>, and a small client on your router or PC updates that name every time your IP changes. You then connect by name instead of by number. DDNS works with a dynamic public IP, but not behind <a href="/en/blog/what-is-cgnat">CGNAT</a>, where you don't hold a public address at all; see <a href="/en/blog/what-is-dns">how DNS works</a> for why names make this possible.</p>

<h2>Which one do you need?</h2>
<table>
<thead><tr><th>What you do</th><th>Dynamic is enough?</th><th>Notes</th></tr></thead>
<tbody>
<tr><td>Browsing, streaming, social media</td><td>Yes</td><td>No benefit from a static IP</td></tr>
<tr><td>Online gaming</td><td>Yes</td><td>Ping depends on routing, not on IP type (<a href="/en/blog/reduce-ping-online-games">reduce ping</a>)</td></tr>
<tr><td>Hosting a game server for friends</td><td>Mostly</td><td>Dynamic IP plus DDNS works</td></tr>
<tr><td>Remote security cameras / DVR</td><td>With DDNS</td><td>Static is more reliable</td></tr>
<tr><td>Web or mail server</td><td>No</td><td>Static is expected; mail servers also need clean reputation</td></tr>
<tr><td>Allow-listing by IP at work or a bank</td><td>No</td><td>The other side needs a fixed address</td></tr>
</tbody>
</table>
<p>For regular browsing, a dynamic IP is perfectly fine and arguably a bit better for privacy. But if you're running a server that always needs to be reachable at the same address &mdash; a web server, a mail server, or a security camera you access remotely &mdash; you need a static IP, or at least DDNS.</p>

<h2>How do I know if mine is static or dynamic?</h2>
<ol>
<li>Note your current IP on <a href="/en">Show-IP.ir</a>.</li>
<li>Restart the router (power off for a minute) and check again, and repeat after a few days. A change means dynamic.</li>
<li>Remember that no change does not prove it is static: many providers keep a "sticky" dynamic address for weeks.</li>
<li>For a definitive answer, read the lease information in the router's WAN page or contact your ISP.</li>
</ol>

<h2>Frequently asked</h2>
<h3>Does a static IP make my internet faster?</h3>
<p>No. Speed and ping depend on the line and routing, not on whether the address changes.</p>
<h3>Can I get a static IP on mobile data?</h3>
<p>Rarely, and usually only on business plans, because mobile carriers share addresses across many customers.</p>
<h3>If my IP changes, does it matter for bans or blacklists?</h3>
<p>A fresh address can clear a problem caused by someone else's earlier behaviour; see <a href="/en/blog/check-ip-blacklist">checking IP blacklists</a> and <a href="/en/blog/how-to-change-your-ip-address">how to change your IP</a>.</p>

<h2>Key takeaways</h2>
<ul>
<li>A dynamic IP is temporary and may change periodically &mdash; the default for most home connections.</li>
<li>A static IP never changes and is typically required for servers and always-on services.</li>
<li>Local addresses can be dynamic too; use a DHCP reservation to keep one device on a fixed address.</li>
<li>Dynamic DNS is a cheap way to reach a changing home IP, unless you are behind CGNAT.</li>
<li>You can check your current IP address right now on the <a href="/en">homepage</a>.</li>
</ul>
HTML;
