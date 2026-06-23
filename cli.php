<?php
// Author: Tom Sapletta · https://tom.sapletta.com
// Part of the ifURI solution.
//
// A urirun connector written in PHP. urirun connectors are polyglot: the runtime
// only needs a v2 bindings JSON document and an executable the argv-template
// adapter can invoke. This CLI emits its own bindings/manifest and answers the
// codec:// route.

declare(strict_types=1);

const CONNECTOR_ID = 'base64';
const ROUTE_B64 = 'codec://host/text/query/base64';

function emit($payload): void
{
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
}

function bindings(): array
{
    return [
        'version' => 'urirun.bindings.v2',
        'bindings' => [
            ROUTE_B64 => [
                'adapter' => 'argv-template',
                'argv' => ['urirun-connector-base64', 'base64', '--mode', '{mode}', '--text', '{text}'],
                'inputSchema' => [
                    'type' => 'object',
                    'additionalProperties' => false,
                    'title' => 'base64Input',
                    'properties' => [
                        'mode' => ['type' => 'string', 'enum' => ['encode', 'decode'], 'default' => 'encode', 'title' => 'Mode'],
                        'text' => ['type' => 'string', 'default' => '', 'title' => 'Text'],
                    ],
                ],
                'kind' => 'command',
                'meta' => ['connector' => CONNECTOR_ID, 'label' => 'Base64 encode/decode'],
                'uri' => ROUTE_B64,
            ],
        ],
    ];
}

function manifest(): array
{
    return json_decode(file_get_contents(__DIR__ . '/connector.manifest.json'), true);
}

function flag_value(array $args, string $name): ?string
{
    $count = count($args);
    for ($i = 0; $i < $count - 1; $i++) {
        if ($args[$i] === '--' . $name) {
            return $args[$i + 1];
        }
    }
    return null;
}

$args = array_slice($argv, 1);
$command = $args[0] ?? '';

if ($command === 'base64') {
    $mode = flag_value($args, 'mode') ?? 'encode';
    $text = flag_value($args, 'text') ?? '';
    if ($mode === 'decode') {
        $result = base64_decode($text, true);
        if ($result === false) {
            emit(['ok' => false, 'connector' => CONNECTOR_ID, 'mode' => $mode, 'error' => 'invalid base64 input']);
            exit(2);
        }
    } else {
        $mode = 'encode';
        $result = base64_encode($text);
    }
    emit(['ok' => true, 'connector' => CONNECTOR_ID, 'mode' => $mode, 'inputLength' => strlen($text), 'result' => $result]);
    exit(0);
}

if ($command === 'bindings') {
    emit(bindings());
    exit(0);
}

if ($command === 'manifest') {
    emit(manifest());
    exit(0);
}

fwrite(STDERR, "usage: urirun-connector-base64 {base64|bindings|manifest}\n");
exit(1);
