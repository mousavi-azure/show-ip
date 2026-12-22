<?php
declare(strict_types=1);
return <<<'HTML'
<p>Every IPv4 address is really two addresses packed into one: the <strong>network</strong> the device lives on, and the <strong>host</strong> number inside that network. The <strong>subnet mask</strong> (or its shorter form, <strong>CIDR notation</strong> like <code>/24</code>) is what tells a device where one ends and the other begins. This guide explains both from scratch, with a cheat sheet and a worked example you can check with the <a href="/en/tools/subnet-calculator">free subnet calculator</a> on Show-IP.ir.</p>

<h2>What is a subnet mask?</h2>
<p>A subnet mask is a 32-bit number written like an IP address, for example <code>255.255.255.0</code>. In binary it is a run of <code>1</code>s followed by a run of <code>0</code>s:</p>
<pre><code>255.255.255.0  =  11111111.11111111.11111111.00000000</code></pre>
<p>Every <code>1</code> marks a bit that belongs to the <strong>network part</strong>; every <code>0</code> marks a bit of the <strong>host part</strong>. To find the network a device is on, it performs a bitwise AND between its IP address and the mask. For <code>192.168.1.10</code> with mask <code>255.255.255.0</code> the result is <code>192.168.1.0</code> &mdash; the network address.</p>

<h2>What is CIDR notation?</h2>
<p>Writing the full mask every time is clumsy, so we count the <code>1</code>s instead and write the number after a slash: <code>192.168.1.10/24</code> means "the first 24 bits are the network". <strong>CIDR</strong> (Classless Inter-Domain Routing) was introduced in 1993 to replace the old fixed Class A/B/C system (<code>/8</code>, <code>/16</code>, <code>/24</code> only), which wasted huge numbers of addresses. With CIDR a network can be any size from <code>/0</code> to <code>/32</code>.</p>

<h2>CIDR cheat sheet</h2>
<p>The more bits in the network part, the fewer remain for hosts. The number of addresses in a block is <code>2<sup>(32 &minus; prefix)</sup></code>; two of them (the network and broadcast addresses) are reserved, so usable hosts are two fewer.</p>
<table>
<thead><tr><th>CIDR</th><th>Subnet mask</th><th>Total addresses</th><th>Usable hosts</th></tr></thead>
<tbody>
<tr><td><code>/8</code></td><td><code>255.0.0.0</code></td><td>16,777,216</td><td>16,777,214</td></tr>
<tr><td><code>/16</code></td><td><code>255.255.0.0</code></td><td>65,536</td><td>65,534</td></tr>
<tr><td><code>/20</code></td><td><code>255.255.240.0</code></td><td>4,096</td><td>4,094</td></tr>
<tr><td><code>/22</code></td><td><code>255.255.252.0</code></td><td>1,024</td><td>1,022</td></tr>
<tr><td><code>/23</code></td><td><code>255.255.254.0</code></td><td>512</td><td>510</td></tr>
<tr><td><code>/24</code></td><td><code>255.255.255.0</code></td><td>256</td><td>254</td></tr>
<tr><td><code>/25</code></td><td><code>255.255.255.128</code></td><td>128</td><td>126</td></tr>
<tr><td><code>/26</code></td><td><code>255.255.255.192</code></td><td>64</td><td>62</td></tr>
<tr><td><code>/27</code></td><td><code>255.255.255.224</code></td><td>32</td><td>30</td></tr>
<tr><td><code>/28</code></td><td><code>255.255.255.240</code></td><td>16</td><td>14</td></tr>
<tr><td><code>/29</code></td><td><code>255.255.255.248</code></td><td>8</td><td>6</td></tr>
<tr><td><code>/30</code></td><td><code>255.255.255.252</code></td><td>4</td><td>2</td></tr>
</tbody>
</table>

<h2>Worked example: 192.168.10.77/26</h2>
<p>Let's find everything about the network that contains <code>192.168.10.77/26</code>.</p>
<ol>
<li><strong>Mask:</strong> <code>/26</code> = <code>255.255.255.192</code>.</li>
<li><strong>Block size:</strong> in the interesting octet, <code>256 &minus; 192 = 64</code>. Subnets therefore start at 0, 64, 128 and 192.</li>
<li><strong>Which block holds .77?</strong> The one starting at 64 (it covers 64&ndash;127).</li>
<li><strong>Network address:</strong> <code>192.168.10.64</code>.</li>
<li><strong>Broadcast address:</strong> the last address of the block, <code>192.168.10.127</code>.</li>
<li><strong>Usable range:</strong> <code>192.168.10.65</code> to <code>192.168.10.126</code> &mdash; 62 hosts.</li>
</ol>
<p>Type the same address and prefix into the <a href="/en/tools/subnet-calculator">calculator</a> and you will get exactly these values, which is a good way to practise.</p>

<h2>Network, broadcast and usable addresses</h2>
<ul>
<li>The <strong>network address</strong> (all host bits 0) names the subnet itself and cannot be given to a device.</li>
<li>The <strong>broadcast address</strong> (all host bits 1) reaches every host in the subnet and cannot be given to a device either.</li>
<li>Everything in between is assignable. Two special cases: <code>/31</code> is allowed on point-to-point links (RFC 3021) and has two usable addresses, and <code>/32</code> is a single host.</li>
</ul>

<h2>Why it matters in real life</h2>
<ul>
<li><strong>Who can talk directly:</strong> two devices in the same subnet exchange traffic directly; anything outside the subnet goes through the <em>default gateway</em> (your router &mdash; see <a href="/en/blog/router-login-192-168-1-1">how to log in to it</a>).</li>
<li><strong>Home networks</strong> are almost always <code>192.168.x.0/24</code>, one of the <a href="/en/blog/private-vs-public-ip">private address ranges</a>.</li>
<li><strong>Firewall and VPN rules</strong> use CIDR to allow or block whole ranges at once, e.g. "allow <code>10.0.0.0/8</code>".</li>
<li><strong>Cloud networks</strong> (VPCs) require you to plan subnets up front; choosing a block that is too small is painful to fix later.</li>
<li><strong>Wildcard masks</strong>, used in some router ACLs, are just the mask inverted: <code>/24</code> becomes <code>0.0.0.255</code>.</li>
</ul>

<h2>Common mistakes</h2>
<ul>
<li>A <strong>wrong mask on one device</strong> makes it think the gateway is "elsewhere", so it can reach some machines but not others.</li>
<li><strong>Overlapping subnets</strong> (for example <code>10.0.0.0/16</code> and <code>10.0.5.0/24</code> at two sites joined by VPN) cause routing that silently goes to the wrong place.</li>
<li>Forgetting that <strong>two addresses are reserved</strong> when sizing a network: 30 devices need at least a <code>/27</code> (30 usable), and a <code>/27</code> leaves zero room to grow.</li>
</ul>

<h2>Try it yourself</h2>
<p>Take the IP address Show-IP.ir shows for your own router or computer, pick a prefix such as <code>/24</code> or <code>/27</code>, and run it through the <a href="/en/tools/subnet-calculator">subnet calculator</a>. If you are still getting comfortable with the basics, read <a href="/en/blog/what-is-an-ip-address">what an IP address is</a> and <a href="/en/blog/ipv4-vs-ipv6">IPv4 vs IPv6</a> first.</p>

<h2>Key takeaways</h2>
<ul>
<li>A subnet mask splits an IPv4 address into a network part (1s) and a host part (0s).</li>
<li>CIDR (<code>/24</code>) simply counts the 1s; usable hosts = 2<sup>(32&minus;prefix)</sup> &minus; 2.</li>
<li>To find a subnet: compute the block size (256 minus the mask octet), find the block that holds the address, then the first address is the network and the last is the broadcast.</li>
<li>Devices in the same subnet talk directly; everything else goes through the default gateway.</li>
</ul>
HTML;
