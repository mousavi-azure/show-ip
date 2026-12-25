<?php
declare(strict_types=1);
/**
 * Homepage explainer (English): crawlable text that answers the head queries
 * ("what is my IP", "IP lookup") and links into the blog clusters.
 * Returns an HTML string, like includes/blog/*.php.
 */
return <<<'HTML'
<h2>What does this page tell you about your IP address?</h2>
<p>Show-IP.ir shows the <strong>public IP address</strong> your connection uses on the internet, then looks up public information about it. Here is what each part of the result means:</p>
<ul>
<li><strong>IP address</strong> &mdash; the number every website sees when you connect. New to the concept? Read <a href="/en/blog/what-is-an-ip-address">what an IP address is</a> and the difference between <a href="/en/blog/ipv4-vs-ipv6">IPv4 and IPv6</a>.</li>
<li><strong>Country, region and city</strong> &mdash; estimated from IP databases, not GPS, so they can be off by a city or more. See <a href="/en/blog/ip-geolocation-accuracy">why the IP map is sometimes wrong</a> and <a href="/en/blog/can-ip-reveal-your-location">what an IP can really reveal about your location</a>.</li>
<li><strong>ISP and ASN</strong> &mdash; the company and network that provide your connection; <a href="/en/blog/what-is-asn">what an ASN is</a>.</li>
<li><strong>Time zone, currency, language and calling code</strong> &mdash; regional details linked to the detected country.</li>
<li><strong>Security status</strong> &mdash; whether the address looks like a VPN, proxy, Tor exit node or datacenter. Compare <a href="/en/blog/proxy-vs-vpn-vs-tor">proxy vs VPN vs Tor</a> and learn how to <a href="/en/blog/check-ip-blacklist">check if an IP is blacklisted</a>.</li>
</ul>

<h2>Why is this IP different from the one in my router or phone settings?</h2>
<p>Your phone or laptop has a <em>private</em> address such as <code>192.168.1.20</code> that exists only inside your home network (<a href="/en/blog/private-vs-public-ip">private vs public IP</a>). The address shown above is the <em>public</em> one that the internet sees. If your router's WAN address is also different from it, your provider is probably sharing one address between many customers &mdash; that is called <a href="/en/blog/what-is-cgnat">CGNAT</a>, and it explains many wrong locations and port-forwarding problems. You can look at your router's settings with our <a href="/en/blog/router-login-192-168-1-1">router login guide</a>.</p>

<h2>Which country is my IP address in?</h2>
<p>The country of your IP is shown at the top of this page, next to its flag. With a VPN on you see the VPN server's country, not yours. Turn the VPN off and reload to see your own address.</p>

<h2>What is my phone's IP address?</h2>
<p>Open this page on the phone: the address above is its public IP, and it differs between mobile data and Wi-Fi. For the phone's local address see the <a href="/en/blog/find-ip-address-android">Android guide</a> or the <a href="/en/blog/find-ip-address-iphone">iPhone guide</a>.</p>

<h2>Where the data comes from, and how accurate it is</h2>
<p>The IP address is read directly from your connection. Country, city, ISP and security status come from the ipdata.co database, with a built-in country database as a fallback. They are estimates, not GPS or an official registration lookup. See <a href="/en/about">about this site</a>.</p>

<h2>What can you do with this information?</h2>
<ul>
<li><strong>Check that your VPN works</strong> &mdash; the IP, country and ISP should all change. Follow the <a href="/en/blog/check-vpn-ip-dns-webrtc-leak">VPN leak check</a>.</li>
<li><strong>Get a new address</strong> &mdash; <a href="/en/blog/how-to-change-your-ip-address">7 ways to change your IP</a>, or <a href="/en/blog/get-static-ip-iran">get a static IP</a> if you need one that never changes.</li>
<li><strong>Reach a camera or server from outside</strong> &mdash; start with <a href="/en/blog/what-is-port-forwarding">port forwarding</a>.</li>
<li><strong>Diagnose a slow connection</strong> &mdash; use <a href="/en/blog/ping-and-traceroute-guide">ping and traceroute</a>, check your <a href="/en/blog/what-is-dns">DNS</a>, or <a href="/en/blog/reduce-ping-online-games">reduce ping in games</a>.</li>
<li><strong>Plan or check a network</strong> &mdash; use the subnet calculator below and read <a href="/en/blog/subnet-mask-cidr-explained">subnet masks and CIDR explained</a>.</li>
</ul>
HTML;
