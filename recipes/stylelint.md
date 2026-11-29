## declaration-no-important
Match: `Unexpected !important` from stylelint.
Fix:
1. Remove `!important` and fix the cascade: the component owns its declaration, or the consumer passes a variant/utility class instead of overriding.
2. When a third-party stylesheet wins, scope the override under the component's own class instead of escalating importance.
Never: add a stylelint-disable comment, or rewrite the property with a higher specificity selector that repeats the element name.

## function-disallowed-list (rgba)
Match: `Unexpected function "rgba"` from stylelint.
Fix:
1. Write the color as `rgb(0 0 0 / 50%)`, or use a semantic custom property with an alpha: `color-mix(in oklab, var(--color-foreground) 50%, transparent)`.
2. If the color has no token, add one to the theme and use the token.
Never: add `rgba` back to the allow list, or hex-with-alpha as a silent substitute when the point was a themed color.

## *
Match: any other stylelint finding from the shared config.
Fix:
1. Fix the CSS the rule names. The shared config follows stylelint-config-standard; Tailwind at-rules (`@theme`, `@apply`, `@custom-variant`, `@layer`, `@plugin`, `@reference`) are already allowed.
2. Keep one blank line before a rule unless it is the first nested rule.
Never: add a stylelint-disable comment, or remove a rule from the shared config for one project; tell llfunnel instead.
