<?php
declare(strict_types=1);
return <<<'HTML'
<p>On Windows there are two different IP addresses you might be asked for: the <strong>local IP</strong> your PC has inside your home or office network, and the <strong>public IP</strong> the rest of the internet sees. They are found in different places, and mixing them up is the most common reason an answer "does not work". This guide shows how to find each one on Windows 10 and Windows 11 &mdash; through Settings, Command Prompt and PowerShell &mdash; and how to fix the usual problems, such as an address starting with <code>169.254</code> or an IP that keeps changing.</p>

<h2>Local IP vs public IP: which one do you need?</h2>
<table>
<thead><tr><th></th><th>Local (private) IP</th><th>Public IP</th></tr></thead>
<tbody>
<tr><td>Example</td><td><code>192.168.1.5</code></td><td><code>203.0.113.42</code></td></tr>
<tr><td>Who assigns it</td><td>Your router (DHCP)</td><td>Your internet provider</td></tr>
<tr><td>Who can see it</td><td>Devices on your own network</td><td>Every website and server you contact</td></tr>
<tr><td>Where to find it</td><td>Windows Settings, <code>ipconfig</code></td><td>An online tool such as Show-IP.ir</td></tr>
<tr><td>Needed for</td><td>Printers, file sharing, router login, port forwarding</td><td>Remote access, game servers, checking a VPN</td></tr>
</tbody>
</table>
<p>If you want the background, <a href="/en/blog/private-vs-public-ip">Private vs Public IP</a> explains why one network can show both.</p>

<h2>Find your public IP</h2>
<p>Open the <a href="/en">Show-IP.ir homepage</a> in any browser. Your public IP, country, city, ISP and connection security status appear immediately &mdash; nothing to install. Show-IP.ir always shows the address of the connection you are using right now, which is exactly what you want when you are checking your own connection or a VPN.</p>
<p>From a terminal, the same site returns just the address as plain text:</p>
<pre><code>curl.exe show-ip.ir                  # Command Prompt or PowerShell
Invoke-RestMethod show-ip.ir/ip      # PowerShell</code></pre>
<p>Use <code>curl.exe</code> (with the extension) in PowerShell, because plain <code>curl</code> there is an alias for a different command.</p>

<h2>Find your local IP in Settings</h2>
<h3>Windows 11</h3>
<ol>
<li>Open <strong>Settings</strong> &rarr; <strong>Network &amp; internet</strong>.</li>
<li>Choose <strong>Wi-Fi</strong> or <strong>Ethernet</strong>, depending on how you are connected.</li>
<li>Open the <strong>Properties</strong> of the connected network (for Wi-Fi: <em>&lt;network name&gt; properties</em>).</li>
<li>Scroll to the bottom: the line <strong>IPv4 address</strong> is your local IP.</li>
</ol>
<h3>Windows 10</h3>
<ol>
<li>Open <strong>Settings</strong> &rarr; <strong>Network &amp; Internet</strong> &rarr; <strong>Wi-Fi</strong> (or <strong>Ethernet</strong>).</li>
<li>Click the name of the connected network.</li>
<li>In the <strong>Properties</strong> section, read <strong>IPv4 address</strong>.</li>
</ol>
<p>Another quick spot: open <strong>Task Manager</strong> (<code>Ctrl + Shift + Esc</code>) &rarr; <strong>Performance</strong> &rarr; <strong>Wi-Fi</strong> or <strong>Ethernet</strong>; the IPv4 and IPv6 addresses are listed under the graph.</p>

<h2>Find your local IP from the command line</h2>
<p>Press <code>Win + R</code>, type <code>cmd</code> and press Enter, then run one of these:</p>
<pre><code>ipconfig                  # short summary of every adapter
ipconfig /all             # full detail: MAC address, DHCP server, lease times, DNS
Get-NetIPConfiguration    # PowerShell: IP, gateway and DNS per adapter
Get-NetIPAddress -AddressFamily IPv4    # PowerShell: every IPv4 address on the PC</code></pre>
<p>The first two work in Command Prompt; the last two need PowerShell. Here is how to read the output of <code>ipconfig</code>:</p>
<table>
<thead><tr><th>Line</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td><strong>IPv4 Address</strong></td><td>Your PC's local IP on this adapter</td></tr>
<tr><td><strong>Subnet Mask</strong></td><td>Defines the size of your local network, for example <code>255.255.255.0</code> (see <a href="/en/blog/subnet-mask-cidr-explained">subnet masks and CIDR</a>)</td></tr>
<tr><td><strong>Default Gateway</strong></td><td>Your router's address &mdash; the one you type to open its settings (<a href="/en/blog/router-login-192-168-1-1">router login guide</a>)</td></tr>
<tr><td><strong>DHCP Server</strong> (in <code>/all</code>)</td><td>The device that handed you the address, usually the router</td></tr>
<tr><td><strong>Lease Obtained / Expires</strong></td><td>How long the address is yours before it is renewed</td></tr>
</tbody>
</table>
<p>Look at the right adapter: <em>Wireless LAN adapter Wi-Fi</em> or <em>Ethernet adapter Ethernet</em> is the real connection. Entries such as <em>vEthernet</em>, <em>VirtualBox</em> or a VPN adapter are virtual and show different addresses.</p>

<h2>Troubleshooting</h2>
<h3>The IP starts with 169.254</h3>
<p>An address like <code>169.254.23.7</code> means Windows asked for an address and nobody answered, so it gave itself a "link-local" one that works only on the cable or Wi-Fi segment and has no internet. Try, in order: restart the router and the PC, reconnect the cable or Wi-Fi, then run <code>ipconfig /release</code> followed by <code>ipconfig /renew</code>. If it persists, the router's DHCP server may be off or full; check it as described in the <a href="/en/blog/router-login-192-168-1-1">router guide</a>.</p>
<h3>The IP keeps changing</h3>
<p>Local addresses come from a DHCP "lease" and may change after a restart. Two things make it happen more often: Windows' <em>Random hardware addresses</em> Wi-Fi option (a new MAC address looks like a new device &mdash; see <a href="/en/blog/ip-address-vs-mac-address">IP vs MAC address</a>) and a short lease time. To keep one address, create a DHCP reservation for the PC in the router. If instead your <em>public</em> IP changes, that is normal for most providers &mdash; read <a href="/en/blog/static-vs-dynamic-ip">static vs dynamic IP</a>.</p>
<h3>There is no IPv4 address at all</h3>
<p>You may be on the wrong adapter, the adapter may be disabled, or the line may say "Media disconnected". Turn the adapter off and on, or run <code>ipconfig /renew</code>. Connectivity problems after you have an address are best diagnosed with the <a href="/en/blog/ping-and-traceroute-guide">ping and traceroute guide</a>.</p>

<h2>Frequently asked</h2>
<h3>Why is my local IP different from the IP shown on Show-IP.ir?</h3>
<p>They are different layers. Your local IP only exists inside your network, while the address on Show-IP.ir is your public IP that your router shares with every device at home. This is completely normal.</p>
<h3>Can I find my IP without an internet connection?</h3>
<p>Your local IP, yes &mdash; <code>ipconfig</code> works offline. Your public IP needs a working connection because it is determined from the outside.</p>
<h3>Does a VPN change my local IP?</h3>
<p>No. A VPN changes the public IP seen by websites and adds a virtual adapter with its own address; your Wi-Fi adapter keeps its local IP. See <a href="/en/blog/how-vpn-changes-your-ip">how a VPN changes your IP</a>.</p>

<h2>Key takeaways</h2>
<ul>
<li>Public IP: open <a href="/en">Show-IP.ir</a> (or run <code>curl.exe show-ip.ir</code>). Local IP: Settings &rarr; Network &amp; internet, or <code>ipconfig</code>.</li>
<li>The two are always different, and that is normal; the router translates between them.</li>
<li>Default Gateway in <code>ipconfig</code> is your router's address.</li>
<li>An address starting with <code>169.254</code> means DHCP failed: restart the router, then <code>ipconfig /release</code> and <code>/renew</code>.</li>
<li>For a stable local address use a DHCP reservation; for a stable public one see <a href="/en/blog/get-static-ip-iran">getting a static IP</a>.</li>
</ul>
HTML;
