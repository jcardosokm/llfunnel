# llfunnel

Shared PHPStan rules and frontend config for the owner's projects. Two packages, one version: Composer at the root, npm in `js/`.

## Layout

- `src/PHPStan/Rules/<Set>/`: one rule per file, namespace `Llfunnel\PHPStan\Rules\<Set>`. `src/PHPStan/Support/` holds shared helpers.
- `config/<set>.neon`: the opt-in set. Every project value is a parameter with a schema in `config/parameters.neon`.
- `tests/PHPStan/Rules/<Set>/`: one `RuleTestCase` per rule, fixtures under `Fixture/`.
- `js/src`: preset (`preset.ts`), plugin (`plugin/`), stylelint config (`stylelint/`), CLI (`cli/`).
- `recipes/`: fix recipes per rule id, in the recipe-library format.

## Rules of the house

- Ported rules keep the behaviour of their original; only identifiers, messages, namespaces and hardcoded values change. Identifiers are `llfunnel.<rule>`, ESLint ids are `llfunnel/<rule>`, CLI checks are `llfunnel check <name>`.
- Adding a rule means: the class, its `RuleTestCase` with fixtures proving the violation and the clean case, the neon registration, a recipe section, and a config schema entry if it needs a parameter.
- No `@phpstan-ignore`, no baseline, no suppression, no ratchet. llfunnel's own core rules run on llfunnel.
- No code comments unless a hack needs one.
- Never force-push. Never sign or co-author a commit.

## Checks

```bash
composer test && composer check:phpstan
cd js && npm run check && npm run build
```

CI runs exactly that on GitHub-hosted `ubuntu-latest` runners.

## Releases

`vX.Y.Z` tags attach the npm tarball to a GitHub release and are what Composer resolves. Bump both versions (root `composer.json` is versionless, tag only; `js/package.json` carries the version) before tagging.
