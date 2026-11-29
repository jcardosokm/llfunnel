# llfunnel

Shared rules that keep LLM-written code close to the owner's conventions. One private repository, two packages versioned together:

- `jcardosokm/llfunnel`: PHPStan rules, installed with Composer.
- `@jcardosokm/llfunnel`: ESLint preset and plugin, stylelint config, CLI checks, installed from GitHub Packages.

The PHP side ships opt-in neon sets. Including a set turns its rules on; nothing loads by itself.

| Set | File | Applies to |
|---|---|---|
| Core | `config/core.neon` | Any PHP project |
| DDD | `config/ddd.neon` | Projects with `{Module}/{Layer}` modules |
| Symfony | `config/symfony.neon` | Symfony, API Platform, Doctrine |
| PHPUnit | `config/phpunit.neon` | PHPUnit test suites |

## Composer

Add the repository and require the package:

```bash
composer config repositories.llfunnel vcs https://github.com/jcardosokm/llfunnel
composer require --dev jcardosokm/llfunnel:^0.1
```

Composer authenticates the private repository with a GitHub token. Put it in `COMPOSER_AUTH` (CI) or in `~/.composer/auth.json`:

```json
{ "github-oauth": { "github.com": "ghp_..." } }
```

A token with `repo` scope is enough; for CI prefer a fine-grained token limited to `jcardosokm/llfunnel` with Contents: read.

Include a set in PHPStan and set its parameters:

```neon
includes:
    - vendor/jcardosokm/llfunnel/config/parameters.neon
    - vendor/jcardosokm/llfunnel/config/core.neon

parameters:
    llfunnel:
        rootNamespace: Acme
        testNamespace: Acme\Tests
        core:
            forbiddenClassSuffixes: [Manager, Helper, Util, Utils]
            classDesign:
                forbidFinal: true
                readonlyNamespaceSegments:
                    - Application\Command
                    - State\Processor
                    - State\Provider
                    - Domain\ValueObject
                mutableClassAttributes:
                    - Doctrine\ORM\Mapping\Entity
```

`testNamespace` is optional; when set, test classes are exempt from the class rules. Every value the rules need is a parameter: no project value is compiled into the code. Include `config/parameters.neon` once before any set: it holds every default and the single schema, because PHPStan refuses to include the same file twice and keeps only one `parametersSchema` per key. A set file carries only its services.

The DDD set uses the same `rootNamespace` and `testNamespace`, plus its own `ddd` values:

```neon
includes:
    - vendor/jcardosokm/llfunnel/config/parameters.neon
    - vendor/jcardosokm/llfunnel/config/core.neon
    - vendor/jcardosokm/llfunnel/config/ddd.neon

parameters:
    llfunnel:
        rootNamespace: Acme
        ddd:
            layers:
                application: Application
                domain: Domain
                infrastructure: Infrastructure
            forbiddenDomainPrefixes: [ApiPlatform, Symfony\Component\HttpFoundation, Symfony\Component\HttpKernel]
            forbiddenApplicationPrefixes: [ApiPlatform]
            exemptNamespaces: [Acme\Security]
            repositoryBaseClass: Acme\Shared\Infrastructure\Doctrine\Repository\ServiceEntityRepository
```

The Symfony set is included the same way with `config/symfony.neon`. Its `llfunnel.symfony` defaults follow the `Infrastructure\ApiPlatform\State` conventions; set `kernelClass` and `repositoryBaseClass` to your own classes, and override the suffix, namespace, verb, command and entity values when your layout differs.

The PHPUnit set is `config/phpunit.neon`. It uses `testNamespace` and `llfunnel.phpunit.forbiddenAttributes`; its two rules cover one class per test and the ban on `#[AllowMockObjectsWithoutExpectations]`.

The package is a `phpstan-extension`, but it ships no `phpstan.neon` or `phpstan.neon.dist` at its root (llfunnel's own analysis uses `phpstan-dist.neon`), so `phpstan/extension-installer` never turns a set on by surprise.

## npm

The package is published to GitHub Packages on every `v*` tag. Point the `@jcardosokm` scope at GitHub Packages in the consumer's `.npmrc`:

```
@jcardosokm:registry=https://npm.pkg.github.com
//npm.pkg.github.com/:_authToken=${NODE_AUTH_TOKEN}
```

Install:

```bash
npm install --save-dev @jcardosokm/llfunnel:^0.1
```

`NODE_AUTH_TOKEN` needs `read:packages`, and the package must grant the consumer repository access (Package settings, Manage access). A repository's own `GITHUB_TOKEN` cannot read another repository's private package unless that access is granted.

### Docker

`npm ci` with dev dependencies needs the token. Pass it as a BuildKit secret and never as an `ARG` or `ENV`:

```dockerfile
RUN --mount=type=secret,id=node_auth_token,env=NODE_AUTH_TOKEN \
    npm ci
```

```bash
docker build --secret id=node_auth_token,src="$HOME/.npm-token" .
```

Composer inside the image runs with `--no-dev`, so it needs no token: the PHP rules are a dev dependency.

### ESLint

```js
import { llfunnelPreset } from '@jcardosokm/llfunnel'

export default [
  ...llfunnelPreset({
    files: ['src/**/*.{ts,tsx}'],
    tsFiles: ['src/**/*.{ts,tsx}'],
    tailwindCss: 'src/index.css',
    tsconfigRootDir: import.meta.dirname,
    ignores: ['src/vendor'],
  }),
  // project-local entries only
]
```

The preset owns the plugins and their wiring: `@eslint/js`, `typescript-eslint`, `@eslint-react`, `eslint-plugin-react-hooks` (with the compiler rules authoritative), `eslint-plugin-react-refresh`, `eslint-plugin-react-you-might-not-need-an-effect`, `eslint-plugin-tailwindcss`, `@eslint-community/eslint-plugin-eslint-comments` and `eslint-config-prettier`. Consumers drop those dependencies and Renovate bumps them here.

### Core rules

The preset does not turn the llfunnel rules on. Add the core set after it:

```js
import { llfunnelCore, llfunnelPreset } from '@jcardosokm/llfunnel'

export default [
  ...llfunnelPreset({
    tailwindCss: 'src/index.css',
    tsconfigRootDir: import.meta.dirname,
  }),
  ...llfunnelCore(),
]
```

`llfunnelCore` turns `llfunnel/no-tailwind-palette`, `llfunnel/no-dark-variant`, `llfunnel/no-rgba-or-important`, `llfunnel/no-hardcoded-text` and `llfunnel/no-fetch-in-effect` on at `error`. Override one rule's options under `rules`, keyed by rule name:

```js
llfunnelCore({
  rules: {
    noHardcodedText: { attributes: ['placeholder', 'title'], allowedText: '^(?:OK|\\P{L}+)$' },
    noFetchInEffect: { clientNames: ['fetch', 'http'], hookNames: ['useEffect', 'useLayoutEffect'] },
  },
})
```

### Opt-in ESLint entries

Four entries cover the rules that only some projects want. Each returns a flat-config array to append after `llfunnelPreset`; every entry sets its own `files`, so it still applies when the preset is narrower.

```js
import {
  llfunnelNoAsyncThunk,
  llfunnelNoRawLocator,
  llfunnelPlaywrightFixture,
  llfunnelPreset,
  llfunnelSonner,
} from '@jcardosokm/llfunnel'

export default [
  ...llfunnelPreset({
    files: ['src/**/*.{ts,tsx}'],
    tailwindCss: 'src/index.css',
    tsconfigRootDir: import.meta.dirname,
  }),
  ...llfunnelSonner({ forbiddenToastPackages: ['notistack'] }),
  ...llfunnelNoAsyncThunk(),
  ...llfunnelPlaywrightFixture({ fixtureModule: './e2e/fixtures' }),
  ...llfunnelNoRawLocator(),
]
```

| Entry | Enforces | Options |
|---|---|---|
| `llfunnelSonner` | No `alert()`, `toast` imported only from `sonner`, `<Toaster />` only in the entry file | `entryFile`, `forbiddenToastPackages` |
| `llfunnelNoAsyncThunk` | No `createAsyncThunk`; the slice migrates to RTK Query | `exemptFiles` |
| `llfunnelPlaywrightFixture` | Specs import `test` and `expect` from the project fixture, not `@playwright/test` | `fixtureModule` (required), `specFiles`, `forbiddenModules` |
| `llfunnelNoRawLocator` | Specs use role, label or test id locators instead of `page.locator()` | `specFiles`, `pageNames` |

### Stylelint

```json
{ "extends": ["@jcardosokm/llfunnel/stylelint"] }
```

Or with options, when a project needs today's looser behaviour: `sharedStylelintConfig({ forbidImportant: false })`.

### CLI checks

```bash
npx llfunnel list
npx llfunnel check no-emojis --include src --include docs --exclude src/vendor
```

One line per failure, naming the rule and the fix; exit 1 when anything fails.

## Compatibility

The package is tested against both ends of its declared peer ranges, not only the versions llfunnel develops on. CI packs the tarball and installs it into a throwaway consumer for each combination:

| ESLint | TypeScript |
|---|---|
| 10.0 | 5.8 |
| 10.0 | 6.0 |
| latest 10.x | 5.8 |
| latest 10.x | 6.0 |

Each combination runs a real `eslint` with `llfunnelPreset` and `llfunnelCore` and must report the core rules, runs `llfunnel list`, and imports the stylelint config. One extra run installs no stylelint, because it is an optional peer.

The TypeScript ceiling follows typescript-eslint: today it is `<6.1`, so TypeScript 7 is not claimed until the parser supports it. The ESLint range is 10 only; the plugins the preset owns do not all support 9.

## Recipes

`recipes/<tool>.md` holds one fix recipe per rule id, in the format the `recipe.sh` fix-recipe libraries use (`Match:`, `Fix:`, `Never:`). A project's own section with the same id replaces the package's.

## Development

```bash
composer install
composer test                 # RuleTestCase tests for every PHP rule
composer check:phpstan        # level max, core set on llfunnel itself

cd js
npm ci
npm run check                 # tsc, ESLint, vitest
npm run build
```
