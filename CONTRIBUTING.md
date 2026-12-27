# Contributing to the Orbel PHP skeleton

This repository is the starting point of an Orbel project. The rules, the branch model and the review process are
those of the core: read [its contributing guide](https://github.com/orbelhq/php-framework/blob/3.x/CONTRIBUTING.md).

## Issues

Issues are open on the core only: [orbelhq/php-framework/issues](https://github.com/orbelhq/php-framework/issues).
Mention that the skeleton is concerned.

## What the skeleton holds

The skeleton holds no framework code: every feature lives in the core,
[`orbel/framework`](https://github.com/orbelhq/php-framework/blob/3.x/ARCHITECTURE.md). The skeleton is the project a
user gets from `composer create-project`, so it starts empty: `src/` has no domain. The folders are listed in the
[README](README.md#project-structure).

A request goes through `public/index.php`, which serves the API that `bootstrap/` declares with the settings of the
environment and of `.env`. The tests build the same API, with a database in memory.

| To change | Edit | Keep in sync |
| --- | --- | --- |
| A rule or a convention for projects | `AGENTS.md` | The skills in `.ai/skills/` that apply it |
| A recipe for AI agents | `.ai/skills/<name>/SKILL.md` | The skills table of `AGENTS.md` |
| An example domain | `examples/flat/`, `examples/layered/` | Its tests, beside it, and the skills that quote it |
| The required core version | `composer.json` (`orbel/framework`) | The version line of the README |
| A framework feature | Nothing here: open it on the core | — |
| The Docker image | `Dockerfile`, `compose.yaml` | The stub `api.yaml` of Capsule, which writes `compose.yaml` again |

`examples/` is out of the archive that Composer downloads. The CI runs `composer check` on the project alone, then
with each example laid over it: `cp -R examples/flat/. .` in a copy of the repository does the same.

## Your first contribution

You need no access to the organization: work on your own fork.

```bash
# 1. Fork orbelhq/php on GitHub, then:
git clone https://github.com/<you>/php.git && cd php
git remote add upstream https://github.com/orbelhq/php.git
git switch -c fix/users-example upstream/3.x

# 2. Run the API and the checks, with Docker or without
orbel up                                   # http://localhost:8000
composer install && composer check         # bypasses, style, static analysis, tests and audit

# 3. One commit, then open the pull request against 3.x
git commit -s -m "fix(users): return 404 for a deleted user"
git push -u origin fix/users-example
```

Do not commit `composer.lock` here, so that a new project starts with the latest versions: each project commits its own.

A pull request holds exactly one commit, passes `composer check` and the CI, and is merged after the
approval of a maintainer of the team named in `.github/CODEOWNERS`.
