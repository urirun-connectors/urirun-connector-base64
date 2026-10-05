<?php
/**
 * Test Dockuri UDS daemon and latency compliance for urirun-connector-base64.
 */

declare(strict_types=1);

$sock = sys_get_temp_dir() . '/test_dockuri_b64_' . uniqid() . '.sock';
putenv("DOCKURI_SOCKET=$sock");

$proc = proc_open("php " . __DIR__ . "/cli.php daemon", [
    0 => ['pipe', 'r'],
    1 => ['pipe', 'w'],
    2 => STDERR
], $pipes, __DIR__, ['DOCKURI_SOCKET' => $sock]);

// Wait for socket to appear
for ($i = 0; $i < 50; $i++) {
    if (file_exists($sock)) break;
    usleep(20000);
}

if (!file_exists($sock)) {
    fwrite(STDERR, "Worker failed to initialize socket\n");
    proc_terminate($proc);
    exit(1);
}

function call_uds(string $sock, array $payload): array {
    $client = stream_socket_client("unix://$sock", $errno, $errstr, 1);
    if (!$client) {
        throw new RuntimeException("Could not connect: $errstr");
    }
    $t0 = microtime(true);
    fwrite($client, json_encode($payload) . "\n");
    $line = fgets($client);
    $dur = (microtime(true) - $t0) * 1000.0;
    fclose($client);
    $res = json_decode($line, true);
    $res['_dur_ms'] = $dur;
    return $res;
}

try {
    // 1. Probe ping
    $ping = call_uds($sock, ['id' => 'p1', 'proc' => '__ping__', 'args' => []]);
    echo "✓ Ping OK in " . round($ping['_dur_ms'], 3) . " ms (budget <= 2.0 ms)\n";
    if ($ping['_dur_ms'] > 2.0) {
        throw new RuntimeException("Latency budget exceeded: " . $ping['_dur_ms'] . " ms");
    }

    // 2. Encode
    $text = "Hello Wellmanifest Dockuri!";
    $enc = call_uds($sock, ['id' => 'e1', 'proc' => 'base64.encode', 'args' => ['text' => $text]]);
    echo "✓ Encode OK in " . round($enc['_dur_ms'], 3) . " ms: " . $enc['result']['result'] . "\n";
    $b64 = $enc['result']['result'];

    // 3. Decode
    $dec = call_uds($sock, ['id' => 'd1', 'proc' => 'base64.decode', 'args' => ['text' => $b64]]);
    echo "✓ Decode OK in " . round($dec['_dur_ms'], 3) . " ms: " . $dec['result']['result'] . "\n";

    if ($dec['result']['result'] !== $text) {
        throw new RuntimeException("Decoded text mismatch");
    }
    echo "✓ All Dockuri Fast-IPC tests passed!\n";
} finally {
    proc_terminate($proc);
    if (file_exists($sock)) @unlink($sock);
}
