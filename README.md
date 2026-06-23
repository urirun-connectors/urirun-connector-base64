# urirun-connector-base64 (PHP)

A polyglot [urirun](https://github.com/if-uri/urirun) connector written in PHP.
It proves connectors are language-agnostic: urirun only needs a v2 bindings
document and an executable to invoke.

Catalog page: <https://connect.ifuri.com/connectors/base64>

## Route

| URI | Operation |
| --- | --- |
| `codec://host/text/query/base64` | Base64 encode/decode text (`mode`: encode\|decode) |

## Use

```bash
php cli.php base64 --mode encode --text hello   # -> aGVsbG8=
php cli.php bindings > b64.bindings.json
urirun compile b64.bindings.json --out b64.registry.json
urirun run 'codec://host/text/query/base64' b64.registry.json \
  --payload '{"mode":"encode","text":"hello"}' --execute --allow 'codec://*'
```

## Test

```bash
php test.php
```

## License

Released under the terms in [LICENSE](LICENSE).
