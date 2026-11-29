## llfunnel/no-array-index-key
Match: `List keys must never be the array index` or `@eslint-react/no-array-index-key` in an ESLint run.
Fix:
1. Give the mapped item a stable identity: its id, slug or another unique field (`key={order.id}`), or a joined composite (`key={`${row.accountId}:${row.date}`}`).
2. When the list has no identity, change the data so it does: generate an id where the row is created, not where it is rendered.
Never: silence the rule, put an index in a composite key, or use `crypto.randomUUID()` inside render (it changes every render and remounts the subtree).

## llfunnel/no-forward-ref, llfunnel/no-context-provider, llfunnel/no-use-context
Match: `@eslint-react/no-forward-ref`, `no-context-provider` or `no-use-context`.
Fix:
1. `forwardRef`: take `ref` as a normal prop in React 19 and pass it to the element; drop the wrapper.
2. `<Ctx.Provider value={x}>`: render `<Ctx value={x}>` instead.
3. `useContext(Ctx)`: call `use(Ctx)` instead.
Never: keep the legacy form behind a component wrapper, or disable the rule for a shadcn file (fix the file; it is yours).

## llfunnel/no-dark-variant
Match: `No dark: variants` naming a token such as `dark:bg-black`.
Fix:
1. Delete the `dark:` utility. The semantic token it pairs with (`bg-background`, `text-foreground`, `border-border`, ...) already resolves per mode.
2. If the design truly needs a different value per mode, add a token to the theme and use that token in both modes.
Never: add a `dark` variant list to the rule, use `[data-theme]` selectors instead, or move the pair into a CSS file the rule does not see.

## llfunnel/no-rgba-or-important
Match: `No rgba()` or `No !important or !-prefixed class`.
Fix:
1. `rgba(0, 0, 0, 0.5)` becomes `rgb(0 0 0 / 50%)`, or a semantic token with an alpha modifier (`bg-foreground/50`).
2. `!p-0` or `!important` means a specificity fight. Remove it and fix the cascade: the component should own its padding, or the parent should pass a variant/class instead of overriding.
Never: add `!important` in CSS to beat the utility, or raise specificity with repeated class names.

## llfunnel/no-tailwind-palette
Match: `No raw palette class` naming a token such as `bg-white` or `text-gray-600`.
Fix:
1. Replace the palette utility with the semantic token for the role: `bg-white` -> `bg-card` or `bg-background`, `text-gray-600` -> `text-muted-foreground`, `text-red-600` -> `text-destructive`, `border-slate-200` -> `border-border`.
2. If no token fits, add one to the theme (a CSS variable plus its `@theme` entry), not a one-off palette class.
Never: extend the palette regex to allow a family, or hide the class in a template fragment the rule cannot read.

## llfunnel/no-hardcoded-text
Match: `No hardcoded user-facing text` on JSX text or on placeholder/title/aria-label/alt/label.
Fix:
1. Add the string to the project's translation catalogue and use the key: `<button>{t('orders.save')}</button>`, `placeholder={t('orders.search')}`.
2. Keep punctuation, numbers and symbols as they are; they carry no translation.
Never: move the text into a constant or a variable to dodge the rule, or disable it for one file.

## llfunnel/no-fetch-in-effect
Match: `No fetch or apiClient inside useEffect`.
Fix:
1. Move the request into the project's query layer (RTK Query endpoint, TanStack Query hook, or an existing data hook) and read its state in the component.
2. If the request is an action rather than data, call it from an event handler, not from an effect.
Never: wrap the fetch in a `useCallback` or a helper defined in the component and keep calling it from the effect, and never disable the rule for a file. A helper defined outside the component and only referenced in the effect is not detected; do not rely on that.
## llfunnel/no-hardcoded-text
Match: `Hardcoded text "..."` or `Hardcoded <attribute> "...": move it to a translation key and pass t() instead.`
Fix:
1. Add the text to the translation catalogue under a key that names its place and purpose, for example `common.save` or `search.placeholder`.
2. Render it through the translation helper: `{t('common.save')}` for element text and `placeholder={t('search.placeholder')}` for an attribute.
3. Keep numbers, punctuation and symbols literal: `<span>3</span>` and `title="—"` are allowed.
Never: leave the literal in place, wrap it in a variable or a template string that still contains the words, or move it into an attribute outside the configured `attributes` list to avoid the report.

## llfunnel/no-fetch-in-effect
Match: `Do not call fetch() inside useEffect(): move the request into the query layer, not into an effect.`
Fix:
1. Move the request into the query layer: a query hook or loader keyed by its inputs and cached by the query client.
2. In the effect, subscribe to or read the query result instead of issuing the request; when the component needs the data during render, call the query hook at the top level.
3. Trigger a revalidation from the event that invalidates the data, not from an effect that fires on every render.
Never: keep the call in the effect behind a flag, an early return or a `void` operator, and do not add a suppression.
Note: a helper defined outside the component and only called inside the effect is not detected by the rule; the request still belongs in the query layer, so apply this recipe when writing it.
