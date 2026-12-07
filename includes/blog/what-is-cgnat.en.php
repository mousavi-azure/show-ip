<?php
declare(strict_types=1);
return <<<'HTML'
<p>If the city on your IP lookup is wrong, you keep getting CAPTCHAs, or a security camera refuses to be reachable from outside no matter how you configure the router, the cause is often the same thing: <strong>CGNAT</strong>. It is one of the most common reasons "my IP is not really mine" &mdash; and it is becoming more common every year. This article explains what it is, how to check whether you are behind it, and what you can do about it.</p>

<h2>Why CGNAT exists: IPv4 ran out</h2>
<p>IPv4 has only about 4.3 billion addresses (2<sup>32</sup>) &mdash; far fewer than the number of phones, laptops, TVs and cameras online. Since 2011 the regional internet registries have been running out of free IPv4 blocks. Providers could not give every customer a public address any more, so they started sharing: <strong>Carrier-Grade NAT</strong> (CGNAT, also called Large-Scale NAT) puts hundreds or thousands of subscribers behind one small pool of public IP addresses.</p>

<h2>How it differs from the NAT in your router</h2>
<p>Your home router already performs NAT: all your devices share the router's single public address (see <a href="/en/blog/private-vs-public-ip">private vs public IP</a>). With CGNAT there is a <em>second</em> layer. Your router's "WAN" address is itself not public &mdash; it is a private or shared address, and the provider's equipment translates it again before traffic reaches the internet:</p>
<pre><code>Your device  192.168.1.20
   -> your router   WAN 100.72.14.9      (shared range, not public)
      -> ISP CGNAT  203.0.113.45         (the public IP websites see)
         -> internet</code></pre>
<p>The range <code>100.64.0.0/10</code> (that is, <code>100.64.0.0</code> to <code>100.127.255.255</code>) is reserved specifically for this purpose by RFC 6598.</p>

<h2>How to tell if you are behind CGNAT</h2>
<ol>
<li>Open the <a href="/en">Show-IP.ir home page</a> and note your public IP.</li>
<li>Log in to your router (here is <a href="/en/blog/router-login-192-168-1-1">how to log in to the router</a>) and find the <strong>WAN IP address</strong> on the status page.</li>
<li>Compare the two.
  <ul>
  <li><strong>Same address:</strong> you have a real public IP. No CGNAT.</li>
  <li><strong>Different address:</strong> you are behind NAT at your provider. A WAN address starting with <code>100.64</code>&ndash;<code>100.127</code> is a clear sign of CGNAT; a <code>10.x</code>, <code>172.16&ndash;31.x</code> or <code>192.168.x</code> WAN address means the provider is using ordinary private space for the same purpose.</li>
  </ul>
</li>
</ol>
<p>As a rule of thumb, <strong>mobile data is almost always CGNAT</strong>, and many fixed-line providers use it too.</p>

<h2>What CGNAT changes for you</h2>
<ul>
<li><strong>Wrong location.</strong> The public address belongs to the provider's gateway, which may be in another city. See <a href="/en/blog/ip-geolocation-accuracy">why the IP map shows the wrong city</a>.</li>
<li><strong>Shared reputation.</strong> Hundreds of strangers use the same public IP. If one of them abuses a service, everyone sharing the address may get CAPTCHAs or blocks (<a href="/en/blog/check-ip-blacklist">checking IP blacklists</a>).</li>
<li><strong>No inbound connections.</strong> You cannot <a href="/en/blog/what-is-port-forwarding">forward a port</a> on a connection that is not yours alone, so CCTV, remote desktop, game servers and self-hosting do not work from outside.</li>
<li><strong>Stricter game NAT type.</strong> Peer-to-peer games and consoles may report "Strict" NAT, causing matchmaking and voice-chat problems.</li>
<li><strong>Changing addresses.</strong> The public IP you appear as may change frequently, and many customers share it at once.</li>
</ul>

<h2>Workarounds</h2>
<ul>
<li><strong>Ask for a public (or static) IP.</strong> Many providers sell it as an add-on and it removes you from CGNAT. Our guide on <a href="/en/blog/get-static-ip-iran">getting a static public IP</a> explains how to ask.</li>
<li><strong>Use IPv6.</strong> Providers that run CGNAT for IPv4 often give customers IPv6 addresses that are not translated. If both ends support it, that is a direct path (read <a href="/en/blog/ipv4-vs-ipv6">IPv4 vs IPv6</a>).</li>
<li><strong>Reverse tunnel or a small VPS.</strong> Your device connects <em>out</em> to a server with a public IP, and you reach the device through that server. Tools such as WireGuard, SSH tunnels or tunnel services do this without needing an open port at home.</li>
<li><strong>A VPN for gaming.</strong> A VPN with port forwarding, or a better-routed path, can sometimes improve the NAT type &mdash; see <a href="/en/blog/reduce-ping-online-games">reducing ping in online games</a>.</li>
</ul>

<h2>Is CGNAT a privacy feature?</h2>
<p>It does make it harder for a random website to link one address to one household, but that is a side effect, not protection. The provider still keeps records mapping time, address and port to your subscription, and it does not hide anything else about your traffic. For real privacy see <a href="/en/blog/how-to-hide-your-ip">how to hide your IP address</a>.</p>

<h2>Key takeaways</h2>
<ul>
<li>CGNAT = your provider puts many customers behind a shared public IPv4 address because free addresses ran out.</li>
<li>Compare your router's WAN IP with the IP shown by an online lookup; if they differ (or WAN starts with <code>100.64&ndash;100.127</code>) you are behind CGNAT.</li>
<li>It explains wrong locations, CAPTCHAs, strict game NAT and broken port forwarding.</li>
<li>Fixes: a public/static IP from the provider, IPv6, or a tunnel through a server that has a public address.</li>
</ul>
HTML;
