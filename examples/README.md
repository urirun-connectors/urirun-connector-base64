# base64 connector — examples

PHP base64 connector.

## Install
```bash
# PHP base64 connector. Build/install it, then run via urirun (quickstart.sh sets up the shim).
```
`urirun install` resolves catalog ids via connect.ifuri.com; `--catalog <url>` points at a
local/on-prem registry; a full package name / git URL / path falls back to `pip install`.

## Run
```bash
# PHP base64 connector. (codec://) — no Python entry point, so emit bindings from its CLI:
php cli.php bindings > /tmp/base64.b.json
urirun compile /tmp/base64.b.json --out /tmp/base64.reg.json
urirun run 'codec://host/text/query/base64' /tmp/base64.reg.json --payload '{"text": "ifuri", "mode": "encode"}' --execute --allow 'codec://*'
```

## Inspect the runtime (no path — like error:// / log://)
```bash
urirun list | grep 'codec://'                                   # this connector's routes
urirun run 'registry://local/routes/query/list' --payload '{"scheme":"codec"}' --allow 'registry://*'
urirun run 'registry://local/bindings/query/show' --payload '{"uri":"codec://host/text/query/base64"}' --allow 'registry://*'   # full typed contract
urirun errors                                                      # recent runtime errors (error://)
```

## Generate a client / API surface from the binding
```bash
urirun discover | urirun gen openapi - --out openapi.json   # OpenAPI 3 (one path per route)
urirun discover | urirun gen proto   - --out service.proto  # protobuf + gRPC (typed rpc per route)
urirun discover | urirun gen client  - --out client.py      # typed Python client
```
