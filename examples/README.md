# Examples

Each folder is laid over a new project: copy its files there to run it. A new project holds none of them, and the CI
runs `orbel check` on each one.

| Example | Shows |
| --- | --- |
| [`flat/`](flat) | The default form of a domain, `src/Users/`: a file per role. A business rule of the model, a unique value, `If-Match`, seeds |
| [`layered/`](layered) | A domain in layers, `src/Orders/`, for one whose rules weigh more than its storage: a pure `Domain`, a port and its SQL adapter, errors with their own problem `type`, a version as `ETag`, and a `POST` that is safe to send twice |

```bash
composer create-project orbel/php my-api && cd my-api
git clone --depth 1 https://github.com/orbelhq/php /tmp/orbel-php
cp -R /tmp/orbel-php/examples/layered/. .
composer dump-autoload && ./orbel migrate && ./orbel check
```
