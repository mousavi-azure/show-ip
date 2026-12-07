<?php
declare(strict_types=1);
return <<<'HTML'
<p>A Mac has two kinds of IP address, just like every other computer: a <strong>local IP</strong> that identifies it inside your home or office network, and a <strong>public IP</strong> that websites see. macOS lets you find the local one in System Settings or in Terminal, and the public one with any browser. This guide covers both on current and older macOS versions, explains the Terminal commands, and fixes the common problems &mdash; a <code>169.254</code> address, an IP that keeps changing, or a public address that does not look like yours.</p>

<h2>Local IP vs public IP</h2>
<table>
<thead><tr><th></th><th>Local IP</th><th>Public IP</th></tr></thead>
<tbody>
<tr><td>Example</td><td><code>192.168.1.12</code></td><td><code>203.0.113.42</code></td></tr>
<tr><td>Visible to</td><td>Your own network only</td><td>The whole internet</td></tr>
<tr><td>Given by</td><td>Your router</td><td>Your internet provider</td></tr>
<tr><td>Found with</td><td>System Settings or Terminal</td><td>A website such as Show-IP.ir</td></tr>
</tbody>
</table>
<p>They are different on purpose: the router translates between them, as described in <a href="/en/blog/private-vs-public-ip">Private vs Public IP</a>.</p>

<h2>Find your public IP</h2>
<p>Open the <a href="/en">Show-IP.ir homepage</a> in Safari, Chrome or any other browser. It shows the public IP, country, city, ISP and a security check for the connection you are using right now. In Terminal the same site returns only the address:</p>
<pre><code>curl show-ip.ir</code></pre>

<h2>Find your local IP in System Settings</h2>
<h3>macOS Ventura (13) and newer</h3>
<ol>
<li>Open the Apple menu &rarr; <strong>System Settings</strong> &rarr; <strong>Wi-Fi</strong> (or <strong>Ethernet</strong>).</li>
<li>Click <strong>Details…</strong> next to the network you are connected to.</li>
<li>Open the <strong>TCP/IP</strong> tab. <strong>IP address</strong> is your local IP, and <strong>Router</strong> is your gateway.</li>
</ol>
<h3>macOS Monterey (12) and older</h3>
<ol>
<li>Apple menu &rarr; <strong>System Preferences</strong> &rarr; <strong>Network</strong>.</li>
<li>Select Wi-Fi or Ethernet on the left; the IP address is shown on the right.</li>
<li>For the router address and subnet mask, click <strong>Advanced…</strong> &rarr; <strong>TCP/IP</strong>.</li>
</ol>
<p>A shortcut on many versions: hold <code>Option</code> and click the Wi-Fi icon in the menu bar &mdash; it lists the IP address and router.</p>

<h2>Find your local IP in Terminal</h2>
<p>Open Terminal (Spotlight &rarr; "Terminal") and use one of these:</p>
<pre><code>ipconfig getifaddr en0              # local IP of en0 (Wi-Fi on most MacBooks)
networksetup -getinfo Wi-Fi         # IP, subnet mask, router and MAC for Wi-Fi
ifconfig | grep "inet "             # every IPv4 address on the Mac
route -n get default                # gateway and the interface that uses it</code></pre>
<p>The interface name matters. On most MacBooks Wi-Fi is <code>en0</code>, but on a Mac mini or iMac the wired port is often <code>en0</code> and Wi-Fi is <code>en1</code>. If <code>ipconfig getifaddr en0</code> prints nothing, try <code>en1</code>, or list every port with <code>networksetup -listallhardwareports</code> (look for "Hardware Port: Wi-Fi" and its "Device:" line).</p>
<table>
<thead><tr><th>Output of <code>ifconfig</code></th><th>What it is</th></tr></thead>
<tbody>
<tr><td><code>lo0</code> &mdash; <code>127.0.0.1</code></td><td>Loopback, not your network address</td></tr>
<tr><td><code>en0</code> / <code>en1</code></td><td>Wi-Fi and Ethernet</td></tr>
<tr><td><code>utun…</code></td><td>VPN and system tunnels</td></tr>
<tr><td><code>bridge…</code>, <code>awdl0</code></td><td>Virtual bridges and AirDrop; ignore them</td></tr>
</tbody>
</table>

<h2>Troubleshooting</h2>
<h3>The IP starts with 169.254</h3>
<p>That is a self-assigned address: the Mac asked the router for an address and got no reply, so it works only locally and has no internet. Turn Wi-Fi off and on, restart the router, then in <strong>Details… &rarr; TCP/IP</strong> click <strong>Renew DHCP Lease</strong>. Still stuck? Check that the router's DHCP server is on (<a href="/en/blog/router-login-192-168-1-1">router login guide</a>).</p>
<h3>The IP keeps changing</h3>
<p>On recent macOS versions each Wi-Fi network has a <strong>Private Wi-Fi address</strong> setting (Fixed, Rotating or Off). When the hardware address changes, the router sees a new device and may hand out a new local IP. Setting it to <em>Fixed</em> for your home network, or giving the Mac a DHCP reservation in the router, keeps the address stable. More on the link between the two in <a href="/en/blog/ip-address-vs-mac-address">IP vs MAC address</a>. If it is the <em>public</em> IP that changes, see <a href="/en/blog/static-vs-dynamic-ip">static vs dynamic IP</a>.</p>
<h3>The public IP in Safari looks wrong</h3>
<p>If you have iCloud+ with <strong>Private Relay</strong> turned on, Safari sends its traffic through Apple's relay, so websites &mdash; including Show-IP.ir &mdash; see a relay address and a rough location instead of your real ones. Chrome or Terminal may show a different address for the same reason. A VPN has the same effect (<a href="/en/blog/how-vpn-changes-your-ip">how a VPN changes your IP</a>).</p>

<h2>Frequently asked</h2>
<h3>Why is my Mac's IP different from the one Show-IP.ir shows?</h3>
<p>Because one is private to your network and the other is the single public address your router shares among all devices. That is expected.</p>
<h3>Can I find my IP without Wi-Fi?</h3>
<p>A local IP exists as soon as you have any network link (Ethernet, a hotspot). Without a connection there is no usable IP and no public address at all.</p>
<h3>Do I need Terminal at all?</h3>
<p>No. System Settings and the browser cover everyday needs. Terminal is useful for scripts, remote sessions and quick checks.</p>

<h2>Key takeaways</h2>
<ul>
<li>Public IP: open <a href="/en">Show-IP.ir</a> or run <code>curl show-ip.ir</code>.</li>
<li>Local IP: System Settings &rarr; Wi-Fi/Ethernet &rarr; Details… &rarr; TCP/IP, or <code>ipconfig getifaddr en0</code>.</li>
<li>If <code>en0</code> prints nothing, try <code>en1</code> or run <code>networksetup -listallhardwareports</code>.</li>
<li>169.254.x.x means no DHCP reply: renew the lease or restart the router.</li>
<li>Private Relay or a VPN can make the public IP differ from your real connection.</li>
</ul>
HTML;
