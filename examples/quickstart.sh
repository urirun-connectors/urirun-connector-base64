#!/usr/bin/env bash
# base64 (PHP): emit bindings -> validate -> run via urirun.
set -euo pipefail
cd "$(dirname "$0")/.."
mkdir -p .bin
printf '#!/bin/sh\nexec php "%s/cli.php" "$@"\n' "$PWD" > .bin/urirun-connector-base64
chmod +x .bin/urirun-connector-base64
export PATH="$PWD/.bin:$PATH"
B=/tmp/base64.bindings.json
php cli.php bindings > "$B"
urirun validate "$B"
urirun compile "$B" --out /tmp/base64.reg.json >/dev/null
echo "== run codec://host/text/query/base64 =="
urirun run 'codec://host/text/query/base64' /tmp/base64.reg.json --payload '{"text":"ifuri","mode":"encode"}' --execute --allow 'codec://*'
