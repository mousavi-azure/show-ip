<?php
declare(strict_types=1);
return <<<'HTML'
<p>Plenty of <a href="/en">Show-IP.ir</a> visitors open the page and see the wrong city — a different city in the same province, or even a different region entirely. This article explains how IP-based geolocation actually works and why it has real limits.</p>

<h2>How does IP geolocation work?</h2>
<p>No IP address carries GPS coordinates on its own. Geolocation services (including the one behind this site) build their data from carrier registration records (RIR/WHOIS), network data, and aggregated databases, then assign an approximate location to each IP range — not the exact position of one specific user.</p>

<h2>Why is the city or location wrong?</h2>
<ul>
<li><strong>Carrier-grade NAT (CGNAT):</strong> thousands of mobile users share a handful of public IP addresses; the registered location is usually the carrier's core infrastructure, not where you actually are.</li>
<li><strong>Internal carrier routing:</strong> your traffic may first hop to a central hub (say, the capital) and pick up its exit IP there, even if you're physically somewhere else.</li>
<li><strong>Stale databases:</strong> ownership of IP ranges changes over time, and geolocation databases take a while to catch up.</li>
<li><strong>Using a VPN or proxy:</strong> if a VPN is on, the shown location is the VPN server's location, not yours — that's exactly what a VPN is supposed to do.</li>
<li><strong>Cloud/datacenter connections:</strong> if you're connecting through a cloud server, the location shown is that datacenter's, which could be in a different country entirely.</li>
</ul>

<h2>So how accurate is IP geolocation?</h2>
<p>It's usually very accurate at the <strong>country</strong> level (95%+), reasonably good at the <strong>region/province</strong> level, but never reliable down to the <strong>exact city or street</strong> — because that data simply doesn't exist in an IP address. Any service claiming street-level accuracy from an IP alone is only estimating.</p>

<h2>So what's the map on this site actually good for?</h2>
<p>The home page map shows the approximate registered location for your IP range — useful for understanding where your traffic "appears" to come from (for foreign services, geo-restricted content, or VPN troubleshooting). If you want your actual precise location, use the "Use my precise location" button — that reads your browser's GPS, not your IP, and it's never sent anywhere.</p>

<h2>Key takeaways</h2>
<ul>
<li>IP location is an estimate based on range ownership, not a direct trace of your device.</li>
<li>In Iran, carrier CGNAT is the most common reason the wrong city shows up.</li>
<li>Accuracy is high at the country level and limited at the city level.</li>
<li>For your real, exact position, use the browser GPS button instead of the IP result.</li>
</ul>
HTML;
