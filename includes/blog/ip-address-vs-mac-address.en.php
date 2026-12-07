<?php
declare(strict_types=1);
return <<<'HTML'
<p>Every device on a network has two kinds of address, and they are often confused: the <strong>IP address</strong> and the <strong>MAC address</strong>. Both identify a device, but they do very different jobs, live at different layers of the network and behave differently when you move from one Wi-Fi network to another. Understanding the difference makes router settings, DHCP reservations and privacy features much easier to follow.</p>

<h2>What is a MAC address?</h2>
<p>A <strong>MAC address</strong> (Media Access Control address) is a 48-bit identifier built into a network interface &mdash; the Wi-Fi chip or Ethernet port. It is written as six pairs of hexadecimal digits:</p>
<pre><code>00:1A:2B:3C:4D:5E</code></pre>
<p>The first three pairs are the <strong>OUI</strong>, which identifies the manufacturer; the rest is assigned by that manufacturer. A MAC address is used only <em>inside the local network</em> (the "link layer") so that devices on the same Wi-Fi or Ethernet segment can deliver frames to each other.</p>

<h2>What is an IP address?</h2>
<p>An IP address is a logical address given to a device by the network it joins, typically automatically by DHCP. It is what allows routers to move traffic across the internet. If you need a refresher, read <a href="/en/blog/what-is-an-ip-address">what an IP address is</a>. Unlike a MAC address, it changes when you change networks.</p>

<h2>Key differences</h2>
<table>
<thead><tr><th></th><th>MAC address</th><th>IP address</th></tr></thead>
<tbody>
<tr><td>Layer</td><td>Data link (layer 2)</td><td>Network (layer 3)</td></tr>
<tr><td>Assigned by</td><td>The hardware manufacturer (built in)</td><td>The network / DHCP server / ISP</td></tr>
<tr><td>Changes when you change networks?</td><td>No (unless randomised, see below)</td><td>Yes</td></tr>
<tr><td>Length</td><td>48 bits</td><td>32 bits (IPv4) or 128 bits (IPv6)</td></tr>
<tr><td>Where it is used</td><td>Within one local network</td><td>Across the whole internet</td></tr>
<tr><td>Example</td><td><code>00:1A:2B:3C:4D:5E</code></td><td><code>192.168.1.20</code></td></tr>
</tbody>
</table>

<h2>How the two work together</h2>
<p>When your laptop wants to send data to <code>192.168.1.20</code> on the same network, it knows the IP address but the Ethernet or Wi-Fi hardware needs a MAC address. It asks the whole network, "Who has 192.168.1.20?" using <strong>ARP</strong> (Address Resolution Protocol; IPv6 uses a similar mechanism called NDP). The owner replies with its MAC address and the data is delivered.</p>
<p>When the destination is on the internet, your device sends the frame to the MAC address of the <em>router</em>. At each hop the MAC addresses are rewritten for the next link, while the destination IP address stays the same from end to end. This is why the MAC address never travels beyond your local network.</p>

<h2>Can websites see my MAC address?</h2>
<p>No. A MAC address does not leave your local network, so websites and the servers you connect to only see your public IP address (try it on <a href="/en">Show-IP.ir</a>). Your router and other devices on the same Wi-Fi can see your MAC, and so can the Wi-Fi network operator &mdash; which is one reason phones now randomise it.</p>

<h2>How to find your MAC address</h2>
<ul>
<li><strong>Windows:</strong> run <code>ipconfig /all</code> and read <em>Physical Address</em>, or run <code>getmac</code>.</li>
<li><strong>macOS:</strong> System Settings &rarr; Wi-Fi &rarr; Details &rarr; Hardware address (it may show a "Private Wi-Fi address" instead).</li>
<li><strong>Linux:</strong> run <code>ip link</code> and look at <code>link/ether</code>.</li>
<li><strong>Android:</strong> Settings &rarr; About phone &rarr; Status information (or Wi-Fi details) &rarr; Wi-Fi MAC address. Menu names vary by manufacturer.</li>
<li><strong>iPhone:</strong> Settings &rarr; General &rarr; About &rarr; Wi-Fi Address, or the Wi-Fi network's details screen.</li>
</ul>

<h2>Randomised ("private") MAC addresses</h2>
<p>Because a fixed MAC address lets a network recognise the same device over time, modern systems create a different, random MAC address for each Wi-Fi network: <em>Private Wi-Fi Address</em> on iPhone, <em>randomised MAC</em> on Android, and <em>Random hardware addresses</em> on Windows. This protects privacy, but it can confuse features that rely on a stable MAC, such as a DHCP reservation or a MAC filter &mdash; if a device suddenly gets a new local IP on a network, check this setting.</p>

<h2>Where MAC addresses matter in practice</h2>
<ul>
<li><strong>DHCP reservation.</strong> Your router can be told "always give this MAC address the IP 192.168.1.50". That is the clean way to give a printer, camera or server a fixed local address &mdash; see <a href="/en/blog/static-vs-dynamic-ip">static vs dynamic IP</a> and <a href="/en/blog/router-login-192-168-1-1">logging in to your router</a>. It is also a prerequisite for <a href="/en/blog/what-is-port-forwarding">port forwarding</a>.</li>
<li><strong>MAC filtering.</strong> Some routers can allow only listed MAC addresses. It is a weak control: MAC addresses are sent in the clear on the Wi-Fi network and are easy to copy, so it should never replace a strong Wi-Fi password.</li>
<li><strong>Network inventory.</strong> The OUI part helps administrators identify unknown devices on a network by manufacturer.</li>
</ul>

<h2>Key takeaways</h2>
<ul>
<li>A MAC address identifies a network card inside the local network; an IP address identifies a device on a network and routes traffic across the internet.</li>
<li>MAC addresses stay on the local network. Websites only see your public IP.</li>
<li>ARP translates an IP address into a MAC address on the local network.</li>
<li>Phones and PCs now use random MAC addresses per Wi-Fi network for privacy, which can affect DHCP reservations and MAC filters.</li>
</ul>
HTML;
