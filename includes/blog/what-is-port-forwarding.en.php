<?php
declare(strict_types=1);
return <<<'HTML'
<p>Your router keeps every device in your home hidden behind one public address. That is good for safety, but it creates a problem: when someone on the internet tries to reach your security camera, game server or remote desktop, the router has no idea which device they mean, so it drops the connection. <strong>Port forwarding</strong> is how you tell it. This guide explains the idea, walks through the setup, and covers the safety and troubleshooting steps most tutorials skip.</p>

<h2>How NAT and ports work</h2>
<p>An IP address identifies a machine; a <strong>port</strong> (a number from 1 to 65535) identifies a specific service on it. A web server listens on port 80 or 443, SSH on 22, and so on. A connection is therefore described by an address <em>and</em> a port, such as <code>203.0.113.5:8080</code>.</p>
<p>Your router uses NAT: all devices share its one public address (see <a href="/en/blog/private-vs-public-ip">private vs public IP</a>). Outgoing connections are tracked automatically so replies find their way back, but an <em>unsolicited incoming</em> connection has nowhere to go. A forwarding rule adds one:</p>
<pre><code>Internet  ->  203.0.113.5:8080   (router's public IP, external port)
Router rule:  8080  ->  192.168.1.50:80
Device 192.168.1.50 receives it on port 80</code></pre>

<h2>What you need before you start</h2>
<ol>
<li><strong>A real public IP on the router.</strong> If you are behind carrier-grade NAT, forwarding on your own router cannot work &mdash; read <a href="/en/blog/what-is-cgnat">what CGNAT is</a> and compare your router's WAN IP with the one on <a href="/en">Show-IP.ir</a>. A <a href="/en/blog/get-static-ip-iran">static IP</a> makes the address predictable.</li>
<li><strong>A fixed local IP for the target device.</strong> If the device's address changes, the rule points to the wrong place. Use a DHCP reservation in the router or a static address on the device (<a href="/en/blog/static-vs-dynamic-ip">static vs dynamic IP</a>).</li>
<li><strong>The port number and protocol (TCP, UDP or both)</strong> the application uses &mdash; check its documentation.</li>
</ol>

<h2>Step-by-step setup</h2>
<ol>
<li><strong>Log in to your router</strong> &mdash; see <a href="/en/blog/router-login-192-168-1-1">how to log in to your router</a>.</li>
<li><strong>Find the section</strong> named <em>Port Forwarding</em>, <em>Virtual Server</em>, <em>NAT</em> or <em>Applications &amp; Gaming</em> (the name varies by brand).</li>
<li><strong>Create a rule</strong> with: a name, the protocol, the external port, the internal IP of the device, and the internal port. External and internal ports can be the same or different.</li>
<li><strong>Save</strong> (some routers need a restart).</li>
<li><strong>Allow it on the device's firewall</strong> as well, otherwise the device will drop the connection itself.</li>
<li><strong>Test from outside</strong> &mdash; use mobile data, not your home Wi-Fi, and connect to your public IP and the external port.</li>
</ol>

<h2>Common ports</h2>
<table>
<thead><tr><th>Port</th><th>Protocol</th><th>Typical use</th></tr></thead>
<tbody>
<tr><td><code>22</code></td><td>TCP</td><td>SSH (remote shell)</td></tr>
<tr><td><code>80</code> / <code>443</code></td><td>TCP</td><td>HTTP / HTTPS websites</td></tr>
<tr><td><code>554</code></td><td>TCP/UDP</td><td>RTSP, used by many IP cameras</td></tr>
<tr><td><code>3389</code></td><td>TCP</td><td>Windows Remote Desktop (RDP)</td></tr>
<tr><td><code>8080</code></td><td>TCP</td><td>Alternate web / admin interfaces</td></tr>
<tr><td><code>25565</code></td><td>TCP</td><td>Minecraft: Java Edition server</td></tr>
<tr><td><code>51820</code></td><td>UDP</td><td>WireGuard VPN (default)</td></tr>
</tbody>
</table>

<h2>Security: forward only what you must</h2>
<p>Every forwarded port is a door opened to the whole internet, and scanners find open ports within minutes.</p>
<ul>
<li><strong>Do not expose Remote Desktop (3389) directly.</strong> It is a common target for brute-force and ransomware attacks. Use a VPN into your network instead and reach the PC through it.</li>
<li>Use <strong>strong, unique passwords</strong> and two-factor authentication wherever the service supports it. Change default camera and NAS passwords immediately.</li>
<li>Keep the device and router <strong>firmware updated</strong>.</li>
<li>Using a non-standard external port reduces noise from bots, but it is not real security.</li>
<li>Consider alternatives that need no open port: a VPN you host (WireGuard), a mesh VPN, or a tunnel service.</li>
<li>Remove rules you no longer use.</li>
</ul>

<h2>Troubleshooting: "port closed" even though the rule exists</h2>
<ul>
<li><strong>CGNAT.</strong> The most common cause. If the router's WAN IP is not your public IP, no rule on your router can work.</li>
<li><strong>Double NAT.</strong> A modem and a router, each doing NAT. Forward on both, or put the first device in bridge mode.</li>
<li><strong>Wrong internal IP.</strong> The device got a new address. Use a reservation.</li>
<li><strong>The service is not listening.</strong> Check on the device: <code>netstat -ano</code> (Windows) or <code>ss -tlnp</code> (Linux) should show the port in LISTEN state.</li>
<li><strong>Firewall.</strong> The Windows/Linux firewall or antivirus is blocking it.</li>
<li><strong>Testing from inside the network.</strong> Many routers do not support "hairpin" access to your own public IP from the LAN. Test from mobile data.</li>
<li><strong>ISP blocking.</strong> Some providers block inbound ports such as 80 or 25 on home lines. Try another external port.</li>
</ul>

<h2>Port forwarding, port triggering and UPnP</h2>
<p><strong>Port forwarding</strong> is a permanent rule you set manually. <strong>Port triggering</strong> opens a port only temporarily after the device makes an outgoing connection on a trigger port. <strong>UPnP</strong> lets applications open ports on the router automatically &mdash; convenient for games, but any program on your network can use it, so many security guides recommend turning it off if you do not need it.</p>

<h2>Key takeaways</h2>
<ul>
<li>Port forwarding maps an external port on your router's public IP to an internal IP and port on one device.</li>
<li>It needs a real public IP (not CGNAT) and a fixed local address for the device.</li>
<li>Test from outside your network, and forward as few ports as possible.</li>
<li>Prefer a VPN over exposing services like Remote Desktop directly to the internet.</li>
</ul>
HTML;
