<?php
declare(strict_types=1);
return <<<'HTML'
<p>You connect your VPN, the app says "protected", and you assume your real IP address is hidden. Usually it is &mdash; but not always. A <strong>leak</strong> means some of your traffic or lookups still go around the VPN tunnel and reveal your real IP address, your ISP or the sites you visit. It takes only a few minutes to check, and you already have the main tool: the <a href="/en">Show-IP.ir</a> lookup shows exactly what a website sees.</p>

<h2>The three kinds of leak</h2>
<ul>
<li><strong>IP leak.</strong> Your real public IP address is visible to websites. The usual causes are IPv6 traffic that the VPN does not cover, or the VPN dropping while the apps keep running.</li>
<li><strong>DNS leak.</strong> The VPN carries your traffic, but your device still asks your ISP's DNS server for the addresses of the sites you visit, so the ISP (and anyone watching that resolver) can see your browsing. See <a href="/en/blog/what-is-dns">what DNS is</a>.</li>
<li><strong>WebRTC leak.</strong> A browser feature used for video calls can be asked by a web page to reveal your local and sometimes real public IP addresses, even when a VPN is running.</li>
</ul>

<h2>Step 1: Record your normal IP (VPN off)</h2>
<p>With the VPN disconnected, open <a href="/en">Show-IP.ir</a> and note three things: the <strong>IP address</strong>, the <strong>country</strong> and the <strong>ISP / ASN</strong>. This is your real fingerprint, the one you want to hide.</p>

<h2>Step 2: Connect the VPN and check again</h2>
<p>Connect to a server, then reload Show-IP.ir (use a hard refresh). Now compare:</p>
<ul>
<li>The <strong>IP address</strong> should be different.</li>
<li>The <strong>country</strong> should match the server location you picked.</li>
<li>The <strong>ISP / ASN</strong> should be the VPN company or a datacenter, not your own ISP.</li>
<li>The <em>Security status</em> section may now flag it as a VPN / datacenter / proxy. That is the expected result &mdash; see <a href="/en/blog/proxy-vs-vpn-vs-tor">proxy vs VPN vs Tor</a>.</li>
</ul>
<p>If you still see your own IP, ISP or country, the VPN is not protecting that traffic. Reconnect, try another protocol or server, and check that the app is actually connected.</p>

<h2>Step 3: Check for an IPv6 leak</h2>
<p>Many networks have both IPv4 and IPv6 (<a href="/en/blog/ipv4-vs-ipv6">IPv4 vs IPv6</a>). Some VPNs tunnel only IPv4, so a site that supports IPv6 is reached directly, outside the tunnel. If Show-IP.ir shows a long IPv6 address that belongs to your own ISP while the VPN is on, you have an IPv6 leak. The fixes are to enable IPv6 protection in the VPN app, choose a VPN that supports IPv6, or disable IPv6 on your network adapter.</p>

<h2>Step 4: Check for a DNS leak</h2>
<p>Run this in a terminal (Windows Command Prompt, macOS or Linux) <strong>with the VPN connected</strong>:</p>
<pre><code>nslookup whoami.akamai.net</code></pre>
<p>The address returned is the DNS resolver that made the request on your behalf. Look that address up in any WHOIS or IP-lookup service. If it belongs to your normal ISP while the VPN is on, your DNS queries are leaking. If it belongs to the VPN provider or a public resolver you chose, you are fine. You can also use a dedicated DNS-leak test website, which does the same thing with more detail.</p>
<p>To fix it: turn on "DNS leak protection" in the VPN app, set a DNS server manually on your device (<a href="/en/blog/what-is-dns">how to change DNS</a>), or use encrypted DNS (DoH/DoT).</p>

<h2>Step 5: Check for a WebRTC leak</h2>
<p>Open a WebRTC leak test page in your browser with the VPN on. If it lists a public IP address that is your real one, the browser is exposing it. Ways to reduce this:</p>
<ul>
<li><strong>Firefox:</strong> set <code>media.peerconnection.enabled</code> to <code>false</code> on the <code>about:config</code> page (this turns off WebRTC, so video-call sites will stop working).</li>
<li><strong>Brave:</strong> Settings &rarr; Privacy and security &rarr; WebRTC IP handling policy.</li>
<li><strong>Chrome and other browsers:</strong> they have no simple built-in switch; use a trusted extension that limits WebRTC or the VPN's own browser extension.</li>
</ul>

<h2>Step 6: Test the kill switch</h2>
<p>A <strong>kill switch</strong> blocks all internet traffic if the VPN connection drops, so nothing leaks while it reconnects. Turn it on in the app, then simulate a failure (for example briefly disable and re-enable your Wi-Fi) while a page is loading. Traffic should stop rather than continue on your real connection.</p>

<h2>Why leaks happen</h2>
<ul>
<li>The VPN does not handle IPv6 or custom DNS.</li>
<li>"Split tunnelling" is on, so some apps deliberately bypass the VPN.</li>
<li>The browser has WebRTC enabled, or a browser extension makes its own network requests.</li>
<li>The VPN reconnected silently, or the app lost permission after an operating system update.</li>
</ul>

<h2>What a VPN still cannot hide</h2>
<p>Even a perfectly sealed VPN does not hide who you are when you log in, nor the cookies and browser fingerprint your device sends. For realistic expectations read <a href="/en/blog/how-vpn-changes-your-ip">how a VPN changes your IP</a>, <a href="/en/blog/can-ip-reveal-your-location">whether an IP can reveal your location</a> and <a href="/en/blog/how-to-hide-your-ip">how to hide your IP</a>.</p>

<h2>Key takeaways</h2>
<ul>
<li>Compare your IP, country and ISP on Show-IP.ir with the VPN off and on; all three should change.</li>
<li>Look separately for IPv6, DNS and WebRTC leaks &mdash; a VPN can pass the IP test and still leak DNS.</li>
<li>Enable the VPN's kill switch and leak protection, and recheck after updates.</li>
<li>A leak-free VPN hides your IP, not your identity.</li>
</ul>
HTML;
