<?php
declare(strict_types=1);
return <<<'HTML'
<p>Maybe your IP got blocked by a website, you want a different location, or you simply want a fresh address. Whatever the reason, there are several reliable ways to change your <strong>public IP address</strong> &mdash; the one websites see &mdash; and each works in a different situation. This guide covers all of them, explains why some fail, and shows how to confirm that the change actually happened.</p>

<h2>First, check what your IP is right now</h2>
<p>Open the <a href="/en">Show-IP.ir home page</a> and note your IP address, country and ISP. You will compare against this after each attempt. If you are not sure what the different kinds of IP are, read <a href="/en/blog/private-vs-public-ip">private vs public IP</a> first: the methods below change the <em>public</em> address, not the <code>192.168.x.x</code> address your router gives your phone or laptop.</p>

<h2>Method 1: Restart your modem or router</h2>
<p>Most home connections receive a <a href="/en/blog/static-vs-dynamic-ip">dynamic IP</a> that is leased to the router for a period of time. Powering the router off for a few minutes (some guides say 5&ndash;10, longer if the lease is still valid) and on again often gets you a new one.</p>
<ul>
<li>It does <strong>not</strong> work if your ISP gave you a static IP, or if your ISP's system hands the same address back to the same router.</li>
<li>Unplug the power, wait, then plug it back in &mdash; a quick "restart" button sometimes keeps the old lease.</li>
</ul>

<h2>Method 2: Switch to another network</h2>
<p>The simplest change of all: move to a different connection. Switch from home Wi-Fi to your phone's mobile hotspot, or connect to a different Wi-Fi network. Your IP will be the one belonging to that network. Mobile operators usually put many customers behind a small pool of shared addresses (see <a href="/en/blog/what-is-cgnat">what is CGNAT</a>), so a mobile IP can also change from one session to the next.</p>

<h2>Method 3: Toggle airplane mode (mobile data)</h2>
<p>On a phone using mobile data, turn airplane mode on for 10&ndash;20 seconds, then off. The device reconnects and is frequently assigned a different address from the operator's pool. This is quick but not guaranteed.</p>

<h2>Method 4: Use a VPN</h2>
<p>A VPN routes your traffic through a server run by the VPN provider, so websites see <em>that server's</em> IP and location instead of yours. It is the most flexible option: pick a server in the country you want and your apparent location changes with it. Read <a href="/en/blog/how-vpn-changes-your-ip">how a VPN changes your IP address</a> for what happens under the hood. Two caveats: you are trusting the provider with your traffic, and VPN addresses are shared and sometimes flagged by websites (see <a href="/en/blog/check-ip-blacklist">checking an IP blacklist</a>). Rules about VPN use differ between countries and services, so make sure it is allowed where you are.</p>

<h2>Method 5: Use a proxy</h2>
<p>A proxy forwards the traffic of one browser or app and shows the proxy's IP to the site. It is fast and simple but usually <strong>not encrypted</strong>, and it only covers what you configure. Compare the options in <a href="/en/blog/proxy-vs-vpn-vs-tor">proxy vs VPN vs Tor</a>.</p>

<h2>Method 6: Use Tor Browser</h2>
<p>Tor sends your traffic through several volunteer relays; sites see the address of the last one (the exit node). Choosing "New Identity" or "New Tor circuit for this site" gives you a different exit. It is strong for anonymity, but slower, and many sites treat Tor exit addresses with suspicion.</p>

<h2>Method 7: Ask your ISP</h2>
<p>If you need a permanent change, contact your provider. You can ask for a new dynamic address, or &mdash; if you need the opposite &mdash; a fixed one. Our guide on <a href="/en/blog/get-static-ip-iran">getting a static public IP</a> explains the process and the wording to use.</p>

<h2>How to confirm the change worked</h2>
<ol>
<li>Reload <a href="/en">Show-IP.ir</a> (a hard refresh avoids cached pages).</li>
<li>Compare the IP address with the one you wrote down.</li>
<li>Check the country, city and <strong>ISP / ASN</strong>. With a VPN you should see the VPN company or a datacenter network; after a router restart you should still see your own ISP. If you want to understand that line, see <a href="/en/blog/what-is-asn">what an ASN is</a>.</li>
<li>If you used a VPN or proxy, the <em>Security status</em> section may flag it as a VPN/proxy/datacenter &mdash; that is expected, and it confirms the traffic is going through it.</li>
</ol>

<h2>What changing your IP does not do</h2>
<ul>
<li>It does not make you anonymous. Logins, cookies, browser fingerprints and the apps you use can still identify you.</li>
<li>It does not change the private address inside your home network. That is controlled by your router's DHCP settings.</li>
<li>It will not fix an account ban or a permanent block that is tied to your account or device rather than your address.</li>
<li>If you are on CGNAT, a new address may simply be another shared one &mdash; and its previous users' reputation comes with it.</li>
</ul>

<h2>Key takeaways</h2>
<ul>
<li>Restarting the router, switching networks and toggling airplane mode are the quickest ways to get a new dynamic IP.</li>
<li>A VPN is the best way to choose a location; a proxy is lighter but less secure; Tor is the most anonymous but slowest.</li>
<li>Always verify the result with an IP lookup, and check the ISP/ASN line, not just the number.</li>
<li>Your IP is only one of many identifiers &mdash; changing it is not the same as being anonymous.</li>
</ul>
HTML;
