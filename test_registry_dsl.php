<?php
declare(strict_types=1);

$root = __DIR__;
$manifest = json_decode(file_get_contents($root . '/connector.manifest.json'), true, 512, JSON_THROW_ON_ERROR);
$projPath = $root . '/generated/base64-routes.projection.json';
$metaPath = $root . '/generated/base64-routes.projection.json.meta.json';
$toonPath = $root . '/generated/base64-routes.toon';
$specPath = $root . '/connector.registry.policy';

foreach ([$projPath, $metaPath, $toonPath] as $f) {
    if (!is_file($f)) {
        fwrite(STDERR, "Missing artifact: $f\n");
        exit(1);
    }
}

$proj = json_decode(file_get_contents($projPath), true, 512, JSON_THROW_ON_ERROR);
$meta = json_decode(file_get_contents($metaPath), true, 512, JSON_THROW_ON_ERROR);

$expected = $manifest['routes'];
sort($expected);
$actual = array_map(static fn($e) => $e['uri'], $proj['entries']);
sort($actual);
if ($expected !== $actual) {
    fwrite(STDERR, "Route mismatch\n");
    exit(1);
}
if ($meta['entryCount'] !== count($expected)) {
    fwrite(STDERR, "entryCount mismatch\n");
    exit(1);
}
foreach ($proj['entries'] as $entry) {
    $expectedEffects = str_contains($entry['uri'], '/command/') ? ['write'] : ['read'];
    if ($entry['effects'] !== $expectedEffects) {
        fwrite(STDERR, "Effects mismatch for " . $entry['uri'] . "\n");
        exit(1);
    }
}

$checks = [
    [$meta['artifactSha256'], 'sha256:' . hash_file('sha256', $projPath)],
    [$meta['specSha256'], 'sha256:' . hash_file('sha256', $specPath)],
    [$meta['extraArtifacts'][0]['artifactSha256'], 'sha256:' . hash_file('sha256', $toonPath)],
];
foreach ($checks as [$want, $got]) {
    if ($want !== $got) {
        fwrite(STDERR, "Hash mismatch: $want != $got\n");
        exit(1);
    }
}
echo "PHP-REGISTRY-DSL-PASS\n";
