<?php
declare(strict_types=1);
return <<<'HTML'
<p>You type <code>example.com</code>, press Enter, and a page appears. But computers do not route traffic by names &mdash; they use <a href="/en/blog/what-is-an-ip-address">IP addresses</a>. The system that quietly translates one into the other, thousands of times a day, is <strong>DNS</strong> (the Domain Name System). When it is slow, broken or filtered, "the internet is down" even though your connection is fine. This guide explains how DNS works, which public DNS servers exist, and how to change yours.</p>

<h2>What DNS does</h2>
<p>DNS is the internet's phone book. It maps a human-friendly name such as <code>example.com</code> to the numeric address a server actually has, such as <code>203.0.113.10</code> (an IPv4 address from the range reserved for documentation) or an IPv6 address. Without it you would have to remember a number for every site you visit &mdash; and the number can change when a site moves hosting.</p>

<h2>How a lookup works, step by step</h2>
<ol>
<li><strong>Browser cache.</strong> The browser first checks if it already knows the answer.</li>
<li><strong>Operating system cache.</strong> If not, it asks the OS, which keeps its own cache.</li>
<li><strong>Recursive resolver.</strong> Still unknown? The request goes to the DNS server your device is configured to use &mdash; usually your ISP's, or a public one such as <code>8.8.8.8</code>.</li>
<li><strong>Root server.</strong> If the resolver does not know either, it asks a root server, which points it to the servers for the right top-level domain (<code>.com</code>, <code>.ir</code>, ...).</li>
<li><strong>TLD server.</strong> The TLD server points to the domain's own <em>authoritative</em> name servers.</li>
<li><strong>Authoritative server.</strong> It gives the final answer: the IP address.</li>
<li><strong>Caching.</strong> Every step along the way stores the answer for a number of seconds called the <em>TTL</em> (time to live), so the next lookup is almost instant.</li>
</ol>

<h2>Common DNS record types</h2>
<table>
<thead><tr><th>Record</th><th>What it holds</th></tr></thead>
<tbody>
<tr><td><code>A</code></td><td>An IPv4 address for a name</td></tr>
<tr><td><code>AAAA</code></td><td>An IPv6 address for a name</td></tr>
<tr><td><code>CNAME</code></td><td>An alias that points one name to another name</td></tr>
<tr><td><code>MX</code></td><td>The mail servers that accept email for the domain</td></tr>
<tr><td><code>TXT</code></td><td>Free text, used for domain verification and email security (SPF, DKIM)</td></tr>
<tr><td><code>NS</code></td><td>The authoritative name servers for the domain</td></tr>
</tbody>
</table>

<h2>Why your choice of DNS server matters</h2>
<ul>
<li><strong>Speed.</strong> A slow or overloaded resolver delays the start of every page load, even though the actual download is fast. See also <a href="/en/blog/reduce-ping-online-games">how to reduce lag</a>.</li>
<li><strong>Reliability.</strong> If your ISP's resolver fails, sites stop loading while the connection itself is up. Switching resolver often fixes it instantly.</li>
<li><strong>Privacy.</strong> The resolver sees every domain you look up. Traditional DNS is unencrypted; <strong>DNS over HTTPS (DoH)</strong> and <strong>DNS over TLS (DoT)</strong> encrypt these queries so the network cannot read them.</li>
<li><strong>Filtering.</strong> Some resolvers block malware or adult domains; some networks interfere with DNS answers. Availability and behaviour of any resolver varies from country to country.</li>
</ul>

<h2>Popular public DNS resolvers</h2>
<table>
<thead><tr><th>Provider</th><th>IPv4 addresses</th><th>Private DNS hostname</th></tr></thead>
<tbody>
<tr><td>Google Public DNS</td><td><code>8.8.8.8</code>, <code>8.8.4.4</code></td><td><code>dns.google</code></td></tr>
<tr><td>Cloudflare</td><td><code>1.1.1.1</code>, <code>1.0.0.1</code></td><td><code>one.one.one.one</code></td></tr>
<tr><td>Quad9 (blocks known malicious domains)</td><td><code>9.9.9.9</code>, <code>149.112.112.112</code></td><td><code>dns.quad9.net</code></td></tr>
<tr><td>OpenDNS</td><td><code>208.67.222.222</code>, <code>208.67.220.220</code></td><td>&mdash;</td></tr>
</tbody>
</table>
<p>Which one is fastest depends on where you are and which ISP you use, so it is worth trying two or three and comparing.</p>

<h2>How to change your DNS server</h2>
<h3>Windows 11</h3>
<p>Settings &rarr; Network &amp; internet &rarr; Wi-Fi (or Ethernet) &rarr; your network's properties &rarr; <em>DNS server assignment</em> &rarr; Edit &rarr; Manual &rarr; turn on IPv4 and enter a preferred and alternate server.</p>
<h3>Android 9 and newer</h3>
<p>Settings &rarr; Network &amp; internet &rarr; <em>Private DNS</em> &rarr; "Private DNS provider hostname" and enter a hostname such as <code>dns.google</code>. (Menu names vary slightly between manufacturers.)</p>
<h3>iPhone</h3>
<p>Settings &rarr; Wi-Fi &rarr; tap the <em>(i)</em> next to your network &rarr; Configure DNS &rarr; Manual &rarr; add the server addresses.</p>
<h3>On the router</h3>
<p>Changing the DNS in your router's settings (see <a href="/en/blog/router-login-192-168-1-1">how to log in to your router</a>) applies it to every device on the network at once.</p>

<h2>Useful DNS commands</h2>
<pre><code>nslookup example.com          # ask your resolver for an address (Windows/macOS/Linux)
ipconfig /all                 # Windows: shows which DNS servers you use
ipconfig /flushdns            # Windows: clear the DNS cache
resolvectl flush-caches       # Linux (systemd-resolved): clear the cache
sudo dscacheutil -flushcache; sudo killall -HUP mDNSResponder    # macOS: clear the cache</code></pre>

<h2>Common DNS errors</h2>
<ul>
<li><strong><code>DNS_PROBE_FINISHED_NXDOMAIN</code> / "server IP address could not be found":</strong> the name did not resolve &mdash; a typo, an expired domain, or a failing resolver. Try another DNS server.</li>
<li><strong>Some sites work, some do not:</strong> often a stale cache; flush it as shown above.</li>
<li><strong>Everything fails but pinging <code>8.8.8.8</code> works:</strong> the connection is fine and DNS is the problem. The <a href="/en/blog/ping-and-traceroute-guide">ping and traceroute guide</a> shows how to separate the two.</li>
</ul>

<h2>Key takeaways</h2>
<ul>
<li>DNS translates domain names into IP addresses, and caches answers to stay fast.</li>
<li>Your resolver affects speed, reliability and privacy, and it is easy to change on any device or at the router.</li>
<li>DoH/DoT encrypt DNS queries; ordinary DNS is readable by the network.</li>
<li>If sites will not load but you can reach an IP address directly, suspect DNS first.</li>
</ul>
HTML;
