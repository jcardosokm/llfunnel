# Ban empty-array comparisons

## Problem

`$items === []` and its variants compare a value with an array literal even when the value is not known to be an array, and they invite the loose `== []` shortcut. The intent "the collection is empty" is only explicit when it is written with `count()`.

No core rule covers array comparisons today. `config/core.neon` holds negation, docblock, PHPMD, class suffix and class design rules only.

Goal: a core PHPStan rule that reports every comparison against an empty array literal and tells the author to use `count()`.

## Decision

Add `Llfunnel\PHPStan\Rules\Core\NoEmptyArrayComparisonRule`, a `readonly` class implementing `Rule<BinaryOp>`.

- It flags `Identical` (`===`), `NotIdentical` (`!==`), `Equal` (`==`) and `NotEqual` (`!=`) when either operand is an empty array literal.
- `[]` and `array()` are the same literal: `Array_` with zero items.
- `EMPTY_MESSAGE` (`count() === 0`) is reported for `===` and `==`; `NON_EMPTY_MESSAGE` (`count() !== 0`) for `!==` and `!=`.
- Identifier: `llfunnel.noEmptyArrayComparison`.
- No constructor and no parameter. The rule carries no project-specific value, so `config/parameters.neon` and its schema stay unchanged.
- It is registered in `config/core.neon` with the `phpstan.rules.rule` tag.
- It is documented in `recipes/phpstan.md` under `## llfunnel.noEmptyArrayComparison`.

Because the core set runs on llfunnel itself, the branch also migrates the six existing empty-array comparisons in `src/`, and the rule writes its own item check as `count($expr->items) === 0`.

## Alternatives rejected

- Ban only `=== []`: `!== []`, `== []` and `!= []` are the same smell, and one operator swap would dodge the rule.
- Also ban `empty($x)`: `empty()` also means null, `0`, `''` and `false`; replacing it changes behaviour instead of style.
- Gate on the PHPStan type of the other operand: the rule is about the literal, and the message already tells the author to narrow non-arrays. A type gate would silently allow `mixed === []`.
- A parameter for operators or an allow list: no project has asked for it; only project values belong in `config/parameters.neon`.
- One rule per operator: four classes, four recipes and four neon entries for one message.
- Rewrite `[]` as `array()` or as `empty()`: `array()` is the same literal, and `empty()` hides the type.

## Patterns it builds on

- `src/PHPStan/Rules/Core/ExplicitNegationRule.php:17`: a `readonly` core rule with `IDENTIFIER`, `MESSAGE` and `TIP` constants.
- `src/PHPStan/Rules/Core/ExplicitNegationRule.php:36`: `processNode()` returns a `RuleErrorBuilder` error with identifier and tip.
- `src/PHPStan/Rules/Symfony/KernelPhpConfigOnlyRule.php:126`: `processNode()` narrows a broader node type with `instanceof` before acting.
- `tests/PHPStan/Rules/Core/ExplicitNegationRuleTest.php:16`: a `RuleTestCase` with one invalid fixture and one valid fixture.
- `config/core.neon:8`: core service registration with `tags: [phpstan.rules.rule]`.
- `recipes/phpstan.md:1`: the recipe format (`Match:`, `Fix:`, `Never:`).
- `tests/RecipesCoverageTest.php:13`: every identifier in `src/` must have a recipe heading.
- `phpstan-dist.neon:16`: fixtures stay outside llfunnel's own analysis, so fixture violations never need migrating.

## Messages

```php
public const string IDENTIFIER = 'llfunnel.noEmptyArrayComparison';

public const string EMPTY_MESSAGE = 'Comparing to an empty array is not allowed; use count() === 0 instead.';

public const string NON_EMPTY_MESSAGE = 'Comparing to an empty array is not allowed; use count() !== 0 instead.';

public const string TIP = 'Replace $x === [] with count($x) === 0 and $x !== [] with count($x) !== 0; '
    . 'for == and != narrow the value to an array first.';
```

## Behaviour

| Expression | Reported | Suggested replacement |
|---|---|---|
| `$x === []`, `[] === $x` | yes | `count($x) === 0` |
| `$x !== []`, `[] !== $x` | yes | `count($x) !== 0` |
| `$x == []`, `[] == $x` | yes | `count($x) === 0` |
| `$x != []`, `[] != $x` | yes | `count($x) !== 0` |
| `$x === array()`, `array() !== $x` | yes | same count comparisons |
| `$x === [1]`, `$x === [0]`, `$x === $empty` | no | |
| `count($x) === 0`, `count($x) !== 0` | no | |
| `$x <=> []`, `in_array($x, [], true)` | no | out of scope |
| `[] === []` | yes, once | count comparison |

- The reported line is the comparison's start line.
- Each `BinaryOp` node is visited once, so a double-literal or nested comparison reports once per comparison node.
- The rule does not consult `Scope`; it is purely syntactic, like `ExplicitNegationRule`.
- `getNodeType()` returns `BinaryOp::class` and `processNode()` narrows to the four comparison classes. The test cases cover every operator, so a dispatch regression fails the test.

## Units

### u1: Strict comparisons and the rule skeleton

Create the rule for `Identical` and `NotIdentical` with short `[]` on either side, the `RuleTestCase`, the invalid and valid fixtures, and the recipe section.

Acceptance:

- `composer test` passes, including `NoEmptyArrayComparisonRuleTest` and `RecipesCoverageTest`.
- `InvalidStrictComparison.php.fixture` reports one `llfunnel.noEmptyArrayComparison` error per `=== []`, `[] ===`, `!== []` and `[] !==` line.
- Positive lines carry `EMPTY_MESSAGE`, negative lines `NON_EMPTY_MESSAGE`.
- `ValidComparison.php` reports nothing for `$x === [1]`, `$x === $empty`, `count($x) === 0` and `$x <=> []`.

### u2: Loose comparisons and long array syntax

Extend the matcher to `Equal` and `NotEqual` and to `array()` on either side, with a second invalid fixture and a second test method.

Acceptance:

- `InvalidLooseAndLongComparison.php.fixture` reports one error for each of `== []`, `!= []`, `=== array()` and `!== array()`.
- `[] === []` reports exactly one error on its line.
- The strict fixture expectations from u1 are unchanged.
- `composer test` passes.

### u3: Migrate llfunnel's own empty-array comparisons

Replace the six occurrences in `src/` with count comparisons:

- `src/PHPStan/Rules/Symfony/ProviderNamingAndLocationRule.php:58-59`
- `src/PHPStan/Rules/Symfony/ProcessorNamingAndLocationRule.php:63`
- `src/PHPStan/Rules/Symfony/KernelPhpConfigOnlyRule.php:119`
- `src/PHPStan/Rules/Symfony/KernelPhpConfigOnlyRule.php:130`
- `src/PHPStan/Rules/Phpunit/TestClassCoversOneClassRule.php:82`
- `src/PHPStan/Rules/Phpunit/TestClassCoversOneClassRule.php:91`

The fixture `tests/PHPStan/Rules/Symfony/Fixture/NoThinFindWrapper/NonRepositoryClass.php:19` stays as it is: fixtures are excluded from analysis and it belongs to another rule.

Acceptance:

- `git grep -nE '=== \[\]|!== \[\]' -- src` returns no match.
- The existing tests for the four changed rules still pass.
- `composer check:phpstan` passes at level max.
- The diff adds no `@phpstan-ignore`, `ignoreErrors` entry or baseline entry.

### u4: Register the rule in the core set

Add the service to `config/core.neon` and verify it on the real codebase.

Acceptance:

- `config/core.neon` registers `NoEmptyArrayComparisonRule` with `tags: [phpstan.rules.rule]`.
- `composer check:phpstan` passes with the rule active on `src/` and `tests/`.
- A temporary `$x === []` in a `src/` file makes PHPStan report `llfunnel.noEmptyArrayComparison`; removing it restores a clean run.
- `composer test` still passes.

## Verification

```bash
composer test
composer check:phpstan
git grep -nE '=== \[\]|!== \[\]' -- src
```
