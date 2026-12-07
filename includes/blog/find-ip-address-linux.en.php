<?php
declare(strict_types=1);
return <<<'HTML'
<p>On Linux you will usually be in a terminal, sometimes on a server with no screen at all, and "what is my IP?" has two different answers: the <strong>local IP</strong> your machine has on its network, and the <strong>public IP</strong> the internet sees. This guide gives you the commands for both on Ubuntu, Debian, Fedora, Arch and friends, explains how to read the output, and covers what to do when the address is missing, wrong or keeps changing.</p>

<h2>Find your public IP</h2>
<p>If you have a desktop, open the <a href="/en">Show-IP.ir homepage</a> in a browser. On a headless server or over SSH, the same site answers a plain command-line request with just your address:</p>
<pre><code>curl show-ip.ir
curl show-ip.ir/ip
wget -qO- show-ip.ir</code></pre>
<p>Run on a server, this returns the <em>server's</em> public address, which is usually what you want to know. If you are connected to a VPN, a proxy or a tunnel, it returns the address of that exit point instead, which makes it a handy VPN check (see <a href="/en/blog/check-vpn-ip-dns-webrtc-leak">how to test a VPN for leaks</a>).</p>

<h2>Find your local IP</h2>
<p>The modern tool is <code>ip</code> from the <code>iproute2</code> package, installed on practically every distribution:</p>
<pre><code>ip addr show                 # every interface with all of its addresses
ip -4 -brief addr            # compact, IPv4 only, one line per interface
ip -4 addr show wlan0        # only one interface
hostname -I                  # just the addresses, space-separated</code></pre>
<p>In the long output, the line that starts with <code>inet</code> holds the IPv4 address with its prefix length, for example <code>inet 192.168.1.23/24</code>. The <code>/24</code> is the subnet mask in <a href="/en/blog/subnet-mask-cidr-explained">CIDR notation</a>. Lines starting with <code>inet6</code> are IPv6 addresses.</p>
<p>On desktops managed by NetworkManager you can also run <code>nmcli device show</code> and read the <code>IP4.ADDRESS</code>, <code>IP4.GATEWAY</code> and <code>IP4.DNS</code> lines in one place.</p>

<h2>The old way: ifconfig</h2>
<p><code>ifconfig</code> comes from the older <code>net-tools</code> package. It still works if installed, and many tutorials use it, but newer systems no longer ship it by default. If you see "command not found", use <code>ip addr</code> instead &mdash; or install the package (<code>sudo apt install net-tools</code> on Debian/Ubuntu).</p>
<table>
<thead><tr><th>Task</th><th>Modern command</th><th>Old command</th></tr></thead>
<tbody>
<tr><td>Show addresses</td><td><code>ip addr</code></td><td><code>ifconfig</code></td></tr>
<tr><td>Show the routing table / gateway</td><td><code>ip route</code></td><td><code>route -n</code></td></tr>
<tr><td>Show neighbours (ARP)</td><td><code>ip neigh</code></td><td><code>arp -a</code></td></tr>
<tr><td>Show open sockets</td><td><code>ss -tulpn</code></td><td><code>netstat -tulpn</code></td></tr>
</tbody>
</table>

<h2>Reading interface names</h2>
<ul>
<li><code>lo</code> &mdash; the loopback interface, always <code>127.0.0.1</code>. It is not your network address.</li>
<li><code>eth0</code>, <code>enp3s0</code>, <code>eno1</code> &mdash; wired Ethernet. Modern systemd names encode the hardware location.</li>
<li><code>wlan0</code>, <code>wlp2s0</code> &mdash; Wi-Fi.</li>
<li><code>docker0</code>, <code>br-...</code>, <code>virbr0</code> &mdash; virtual bridges created by Docker or virtualization; their addresses are not your LAN address.</li>
<li><code>tun0</code>, <code>wg0</code> &mdash; VPN tunnels (OpenVPN, WireGuard).</li>
</ul>
<p>Pick the interface that is <code>UP</code> and has the default route. Your gateway &mdash; usually the router &mdash; is shown by <code>ip route | grep default</code>; the address after <code>via</code> is what you type to open the router page (<a href="/en/blog/router-login-192-168-1-1">router login guide</a>).</p>

<h2>Troubleshooting</h2>
<h3>The interface has no IPv4 address</h3>
<p>Check that the link is up (<code>ip link</code>), then ask for a new lease. With NetworkManager: <code>nmcli connection down "NAME" &amp;&amp; nmcli connection up "NAME"</code> (get the name from <code>nmcli connection show</code>). On a server with systemd-networkd: <code>networkctl renew eth0</code>. On very old setups: <code>sudo dhclient -r &amp;&amp; sudo dhclient</code>.</p>
<h3>The address starts with 169.254</h3>
<p>That is a link-local fallback: the machine asked for an address and no DHCP server answered. Check the cable or Wi-Fi password, restart the router, and make sure its DHCP server is enabled. Until then the machine can talk only to neighbours on the same segment, with no internet.</p>
<h3>The IP keeps changing</h3>
<p>A DHCP lease may change after a reboot or when it expires. For a server, set a static address in NetworkManager (<code>nmcli</code>), netplan or <code>/etc/network/interfaces</code>, or &mdash; simpler and safer &mdash; give the machine a DHCP reservation in the router, so it always gets the same address. The reservation works by MAC address; see <a href="/en/blog/ip-address-vs-mac-address">IP vs MAC address</a>. If your <em>public</em> IP changes, that comes from your ISP: <a href="/en/blog/static-vs-dynamic-ip">static vs dynamic IP</a>.</p>
<h3>Local and public IP disagree and I cannot connect from outside</h3>
<p>Your server sits behind NAT or even CGNAT. Forwarding a port on the router (<a href="/en/blog/what-is-port-forwarding">port forwarding</a>) works only when your connection has a true public address; compare the two as explained in the <a href="/en/blog/what-is-cgnat">CGNAT article</a>.</p>

<h2>Frequently asked</h2>
<h3>Why does <code>hostname -I</code> print several addresses?</h3>
<p>One per interface address: Wi-Fi, Ethernet, Docker bridges, VPN tunnels and IPv6 all appear. Use <code>ip -4 -brief addr</code> to see which interface each belongs to.</p>
<h3>Which command works on every distribution?</h3>
<p><code>ip addr</code> on anything modern and <code>hostname -I</code> on most; <code>ifconfig</code> only where net-tools is installed.</p>

<h2>Key takeaways</h2>
<ul>
<li>Public IP: <code>curl show-ip.ir</code> (or the <a href="/en">homepage</a> in a browser). Local IP: <code>ip addr show</code>, <code>ip -4 -brief addr</code> or <code>hostname -I</code>.</li>
<li><code>ifconfig</code> is legacy; <code>ip</code> replaces it.</li>
<li>Ignore <code>lo</code> (127.0.0.1) and virtual bridges when you want your LAN address.</li>
<li>169.254.x.x means DHCP failed; a DHCP reservation in the router is the cleanest way to keep a stable local IP.</li>
</ul>
HTML;
