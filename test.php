<?php
// Author: Tom Sapletta · https://tom.sapletta.com
declare(strict_types=1);
$cli = __DIR__ . '/cli.php';
function run(string $cli, array $args): array {
    $cmd = 'php ' . escapeshellarg($cli) . ' ' . implode(' ', array_map('escapeshellarg', $args));
    return json_decode(shell_exec($cmd), true);
}
$enc = run($cli, ['base64', '--mode', 'encode', '--text', 'hello']);
assert($enc['ok'] === true && $enc['result'] === 'aGVsbG8=');
$dec = run($cli, ['base64', '--mode', 'decode', '--text', 'aGVsbG8=']);
assert($dec['ok'] === true && $dec['result'] === 'hello');
$b = run($cli, ['bindings']);
assert($b['version'] === 'urirun.bindings.v2');
assert(isset($b['bindings']['codec://host/text/query/base64']));
$m = run($cli, ['manifest']);
assert($m['id'] === 'base64');
echo "ok - urirun-connector-base64\n";
