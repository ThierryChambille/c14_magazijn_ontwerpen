<?php
$output = shell_exec('ipconfig');

if ($output === null) {
    die('Could not run ipconfig.');
}

$IP_ADDRESS = null;
$inWirelessSection = false;

foreach (preg_split('/\r\n|\r|\n/', $output) as $line) {
    if (preg_match('/^\s*(?:Wireless LAN|Ethernet|Tunnel) adapter\b.*:\s*$/i', $line)) {
        $inWirelessSection = preg_match('/^\s*Wireless LAN adapter\b/i', $line) === 1;
        continue;
    }

    if ($inWirelessSection && preg_match('/IPv4 Address[.\s]*:\s*([0-9.]+)/i', $line, $matches)) {
        $IP_ADDRESS = $matches[1];
        break;
    }
}

if ($IP_ADDRESS === null) {
    echo "Could not get IPv4 Address for the wireless adapter";
}