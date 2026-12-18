# Contributing to the Orbel PHP skeleton

This repository is the starting point of an Orbel project. The rules, the branch model and the review
process are those of the core: read [its contributing guide](https://github.com/orbelhq/php-framework/blob/0.x/CONTRIBUTING.md).

## Issues

Issues are open on the core only: [orbelhq/php-framework/issues](https://github.com/orbelhq/php-framework/issues).
Mention that the skeleton is concerned.

## Your first contribution

You need no access to the organization: work on your own fork.

```bash
# 1. Fork orbelhq/php on GitHub, then:
git clone https://github.com/<you>/php.git && cd php
git remote add upstream https://github.com/orbelhq/php.git
git switch -c fix/users-example upstream/0.x

# 2. Run the API and the checks, with Docker or without
./orbel up                                 # http://localhost:8000
composer install && ./orbel check          # style, static analysis and tests

# 3. One commit, then open the pull request against 0.x
git commit -s -m "fix(users): return 404 for a deleted user"
git push -u origin fix/users-example
```

A pull request holds exactly one commit, passes `./orbel check` and the CI, and is merged after the
approval of the maintainer named in `.github/CODEOWNERS`.
