<?php
declare(strict_types=1);
return <<<'HTML'
<p>"The internet is slow" can mean a dozen different things: weak Wi-Fi, a congested ISP, a broken DNS server or a problem far away on the route to a game server. Two small command-line tools, <strong>ping</strong> and <strong>traceroute</strong>, let you tell these apart in a minute &mdash; no special software needed. This guide shows how to run them, how to read the output, and a simple order of tests that finds where a connection breaks.</p>

<h2>What ping does</h2>
<p><code>ping</code> sends a small test packet (an ICMP "echo request") to an address and waits for the reply. It reports how long the round trip took in milliseconds &mdash; the <strong>latency</strong> or "ping time" &mdash; and whether any packets were lost. It is the quickest way to learn: <em>is that machine reachable, and how far away is it in network terms?</em></p>

<h2>How to run it</h2>
<ul>
<li><strong>Windows:</strong> open Command Prompt and type <code>ping 8.8.8.8</code>. It sends 4 packets by default; use <code>ping -t 8.8.8.8</code> to keep going until you press <kbd>Ctrl</kbd>+<kbd>C</kbd>.</li>
<li><strong>macOS / Linux:</strong> open Terminal and type <code>ping 8.8.8.8</code>. It runs until you press <kbd>Ctrl</kbd>+<kbd>C</kbd>; use <code>ping -c 4 8.8.8.8</code> to send exactly four.</li>
</ul>
<p>You can ping an IP address or a domain name (<code>ping example.com</code>). Pinging a name also tests <a href="/en/blog/what-is-dns">DNS</a>, because the name has to be resolved first.</p>

<h2>Reading the output</h2>
<pre><code>Pinging 8.8.8.8 with 32 bytes of data:
Reply from 8.8.8.8: bytes=32 time=18ms TTL=117
Reply from 8.8.8.8: bytes=32 time=17ms TTL=117
Reply from 8.8.8.8: bytes=32 time=21ms TTL=117
Reply from 8.8.8.8: bytes=32 time=18ms TTL=117

Ping statistics for 8.8.8.8:
    Packets: Sent = 4, Received = 4, Lost = 0 (0% loss),
Approximate round trip times in milli-seconds:
    Minimum = 17ms, Maximum = 21ms, Average = 18ms</code></pre>
<ul>
<li><strong>time</strong> &mdash; round-trip latency. Lower is better.</li>
<li><strong>TTL</strong> &mdash; "time to live", the number of hops a packet may still make. It also hints at the remote operating system.</li>
<li><strong>Lost / % loss</strong> &mdash; packets that never came back. On a healthy link this is 0%.</li>
<li><strong>Min / Max / Average</strong> &mdash; a large gap between them means <em>jitter</em> (unstable latency), which hurts calls and games even when the average looks fine.</li>
</ul>

<h2>What counts as a good ping?</h2>
<p>Distance matters &mdash; signals cannot beat the speed of light in fibre &mdash; so judge against where the server is:</p>
<ul>
<li><strong>Under 20&ndash;30 ms:</strong> excellent, typical for a nearby server on a wired connection.</li>
<li><strong>30&ndash;80 ms:</strong> good for browsing, video calls and most games.</li>
<li><strong>80&ndash;150 ms:</strong> noticeable in fast-paced games.</li>
<li><strong>Over 150 ms, or any steady packet loss:</strong> something is wrong, or the server is very far away.</li>
</ul>
<p>For gaming specifics, see <a href="/en/blog/reduce-ping-online-games">how to reduce ping in online games</a>.</p>

<h2>A step-by-step test order</h2>
<p>Ping things in order, from your own computer outward. The first one that fails shows where the problem is:</p>
<ol>
<li><code>ping 127.0.0.1</code> &mdash; your own network stack. If this fails, the problem is on your computer.</li>
<li><code>ping</code> your router (the <em>default gateway</em>; find it as described in <a href="/en/blog/router-login-192-168-1-1">how to log in to your router</a>). Failure or high times here point to your Wi-Fi or cable.</li>
<li><code>ping 8.8.8.8</code> &mdash; reaches the internet without needing DNS. If this works but step 4 fails, the issue is DNS.</li>
<li><code>ping example.com</code> &mdash; tests name resolution on top.</li>
</ol>

<h2>What traceroute does</h2>
<p>Ping tells you <em>whether</em> and <em>how fast</em>; <strong>traceroute</strong> shows <em>the path</em>. It sends packets with a TTL of 1, then 2, then 3 and so on. Each router along the path subtracts one from the TTL, and the router where it reaches zero replies "time exceeded" &mdash; revealing itself. Repeating this gives you a list of every hop between you and the destination.</p>
<ul>
<li><strong>Windows:</strong> <code>tracert example.com</code> (and <code>pathping example.com</code> for a slower but more detailed report with loss per hop).</li>
<li><strong>macOS / Linux:</strong> <code>traceroute example.com</code>. The <code>mtr</code> tool, if installed, combines ping and traceroute live.</li>
</ul>

<h2>Reading a traceroute</h2>
<pre><code> 1    1 ms    1 ms    1 ms  192.168.1.1
 2    9 ms    8 ms    9 ms  10.20.0.1
 3   14 ms   15 ms   14 ms  isp-core.example.net [203.0.113.1]
 4   *        *        *     Request timed out.
 5   31 ms   30 ms   32 ms  edge1.transit.example [198.51.100.7]
 6   35 ms   34 ms   35 ms  203.0.113.80</code></pre>
<ul>
<li><strong>Hop 1</strong> is your own router. A slow first hop means a Wi-Fi or local problem.</li>
<li><strong><code>*  *  *</code> (timed out)</strong> does not automatically mean a fault. Many routers simply do not answer these probes while still forwarding your traffic fine &mdash; as hop 4 does above, since later hops respond.</li>
<li><strong>A latency jump that stays high</strong> from one hop onward is where the delay is introduced. If a single hop is slow but the next ones are fine, that router is just low priority for answering probes.</li>
<li>Hop names and addresses often reveal the network each hop belongs to &mdash; paste an address into a WHOIS or IP-lookup service to see who owns it, and read <a href="/en/blog/what-is-asn">what an ASN is</a> to make sense of the company name you get back.</li>
</ul>

<h2>Limits of these tools</h2>
<ul>
<li>Some servers and firewalls block ICMP, so a failed ping does not always mean the server is down.</li>
<li>Ping measures latency, not speed. A connection can have low ping and low bandwidth, or the reverse.</li>
<li>Test against the server you actually use (for example a game's regional server), not just a public DNS address.</li>
</ul>

<h2>Key takeaways</h2>
<ul>
<li><code>ping</code> measures round-trip time and packet loss; <code>tracert</code>/<code>traceroute</code> shows every hop on the path.</li>
<li>Test in order &mdash; localhost, router, <code>8.8.8.8</code>, then a domain &mdash; to find where the failure is.</li>
<li>Look at packet loss and the min/max gap (jitter), not only the average.</li>
<li>Timeouts in the middle of a traceroute are often harmless; a delay that continues to the end is not.</li>
</ul>
HTML;
