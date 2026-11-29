## llfunnel.explicitNegation
Match: `Negating with ! is not allowed; use an explicit === false or === null comparison instead.`
Fix:
1. Replace `!$expr` with `$expr === false` for booleans or `$expr === null` for nullable values; use `isset($x) === false` or `is_array($x) === false` for predicate calls.
2. Replace `!$x instanceof Foo` with `$x === null` when guarding against null, or `$x instanceof Foo === false` when guarding against a specific type.
3. Re-run PHPStan on the file the message names.
Never: add `@phpstan-ignore`, an `ignoreErrors` entry or a baseline entry, or hide the `!` inside a helper or an extra condition.

## llfunnel.multiLineDeclarationDocblock
Match: `Single-line docblock on ... is not allowed; use the multi-line /** ... */ form.`
Fix:
1. Rewrite the docblock on the named class, interface, trait, enum, method or function so `/**` and `*/` sit on their own lines and every content line starts with ` * `.
2. Keep the content unchanged. Single-line docblocks on properties and inline `@var` stay allowed.
Never: delete a docblock that carries type information (`@param`, `@return`, `@var`, generics) to make the finding go away, or add a suppression.
Example: `/** @return list<Order> */` becomes three lines: `/**`, ` * @return list<Order>`, ` */`.

## llfunnel.noPhpmdSuppression
Match: `PHPMD @SuppressWarnings is not allowed; remove it and fix the finding it hides.`
Fix:
1. Remove `@SuppressWarnings("PHPMD...")` from the docblock on the flagged class, interface, trait, enum, method, function or property.
2. Run PHPMD on the file and fix the finding it reports the way the project's PHPMD recipe says (for example `{@inheritDoc}` for unused interface parameters, extracted private methods for complexity, a split for a coupled class).
3. Only when the project's PHPMD recipe explicitly allows the case, add one entry to its PHPMD baseline.
Never: add `@phpstan-ignore`, an `ignoreErrors` entry or a baseline entry for this rule, or rephrase the suppression into another `@SuppressWarnings` variant.

## llfunnel.forbiddenClassSuffix
Match: `Class ... ends with forbidden suffix ... (...); rename it after its specific responsibility.`
Fix:
1. Rename the class after its concrete role (for example `*Resolver`, `*Applier`, `*Builder`, `*Factory`, `*Normalizer`, or a focused `*Service`) and split unrelated responsibilities into separate collaborators.
2. Rename the file, every import and use, the service wiring and the unit test (`{ClassName}Test`) to match.
3. Re-run PHPStan on the renamed files.
Never: add a suppression or baseline entry, remove a suffix from `llfunnel.core.forbiddenClassSuffixes`, or rename a catch-all class to `*Service` without splitting it.

## llfunnel.classDesign
Match: `Class ... must not be declared final`, `Class ... in ... must be declared readonly` or `Class ... has #[...] and must not be declared readonly`.
Fix:
1. `must not be declared final`: remove `final` from the class declaration. Extension is controlled by design, not by the keyword.
2. `must be declared readonly`: the namespace is a readonly role (commands, processors, providers, value objects by default). Add `readonly` to the class and drop the now redundant `readonly` on its properties. If a property must change after construction, the class is in the wrong role: move it.
3. `must not be declared readonly`: the class carries a mutable attribute such as `#[ORM\Entity]`. Remove `readonly` from the class; keep individual properties `readonly` only where the ORM allows it.
Never: add a suppression or baseline entry, restore `final`, or narrow `llfunnel.core.classDesign` parameters to exempt one class.

## llfunnel.processorNamingAndLocation
Match: `Class ... is in ... but does not end in ...`, `Processor ... must live in ...`, or `Processor ... must start with ...`.
Fix:
1. `must live in`: move the class under the configured processor namespace, update its namespace and every import, and keep the API Platform state wiring pointing at it.
2. `does not end in`: rename it `{Verb}{Thing}{Suffix}` (for example `CreateInvoiceProcessor`) or move it to `State/Normalizer` when it only maps a payload.
3. `must start with`: rename it with `Create`, `Update`, `Delete` or an allowlisted verb; only when the verb is genuinely new, add it to `llfunnel.symfony.processorActionVerbs`, keeping the list sorted.
4. Re-run PHPStan on the moved or renamed files.
Never: keep a mapping class named `*Processor`, add a suppression, or empty the configured suffix or namespace lists to exempt one class.

## llfunnel.providerNamingAndLocation
Match: `... is in the ... namespace but its name does not end in Provider` or `... is a provider under ... outside ...`.
Fix:
1. In a provider namespace: rename the class and its file to `{Name}Provider`; the directory and namespace stay.
2. Outside it: move the provider under the configured provider namespace, update its namespace, imports and service wiring.
3. Re-run PHPStan on the renamed or moved files.
Never: leave a provider in `Serializer` or `Normalizer`, add a suppression, or narrow the configured provider namespace to one module.

## llfunnel.stateMethodInheritDoc
Match: `Method ...::provide() implements ApiPlatform\State\ProviderInterface without @inheritDoc` or the `process()` variant.
Fix:
1. Add a multi-line `/** ... */` docblock above the method with `@inheritDoc` as its first content line.
2. Keep any `@param` or `@return` tags after `@inheritDoc`.
3. Re-run PHPStan on the file.
Never: delete the tags the interface needs to satisfy the rule, use a single-line docblock, or add a suppression.

## llfunnel.noValidationGroups
Match: `Validation attribute ... must not use the groups: argument`.
Fix:
1. Remove `groups:` from the constraint attribute.
2. When create and update need different rules, split them into separate command or request classes, one per operation.
3. Re-run PHPStan on the file.
Never: carry the group names in a custom attribute, a YAML mapping or a validation config, or add a suppression.

## llfunnel.noAssertValidOnEntityCommandProperty
Match: `Command property ... holds entity ... and must not use #[Assert\Valid]`.
Fix:
1. Remove `#[Assert\Valid]` from the entity-typed command property.
2. Enforce the entity invariants with constraints on the command class or inside the handler that loads the entity.
3. Keep `#[Assert\Valid]` only on nested DTOs, never on entities.
Never: widen the property type to `mixed`, move the entity into a DTO, add a suppression, or shrink the configured command or entity namespace to exempt one class.

## llfunnel.noThinFindWrapper
Match: `Repository method ... is a thin wrapper around $this->find()` or the `findBy()` or `findOneBy()` variant.
Fix:
1. Replace every call to the wrapper with a direct `->find()`, `->findBy()` or `->findOneBy()` call on the repository.
2. Delete the wrapper method.
3. When the method adds behaviour (a guard, an ordering, a projection), keep it: it is not a thin wrapper.
Never: add a statement or a condition to the body to dodge the rule, or add a suppression.

## llfunnel.kernelPhpConfigOnly
Match: `Symfony config is PHP only; change the import path in ... to end in .php or remove the non-PHP import.`
Fix:
1. Change each non-PHP import in the kernel to a `*.php` path.
2. Convert the imported `*.yaml` and `*.yml` files to PHP returning a configurator closure.
3. Re-run PHPStan on the kernel.
Never: keep a YAML import behind a variable, move imports out of the kernel to dodge the rule, or add a suppression.
