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

## no-alert

Match: `Unexpected alert.`
Fix:
1. Replace `alert(...)`, `confirm(...)` and `prompt(...)` with the project's own UI: a dialog component for decisions, a toast for confirmations, and an inline form for input.
2. Wire the new UI to the same action the browser dialog guarded, and keep the action's result handling in the caller.
3. Re-run ESLint on the file the message names.
Never: call the browser dialog through `window.alert`, `globalThis.confirm` or an aliased reference, or add an `eslint-disable` comment.

## no-restricted-imports

Match: `Import toast from "sonner" only.`, `createAsyncThunk is not allowed; migrate the slice to RTK Query.` or `Import test and expect from ... instead of ...`
Fix:
1. Toast packages: import `toast` and `Toaster` from `sonner`. Remove the other toast dependency from the manifest, replace its calls with the equivalent `toast.success`, `toast.error` or `toast.info`, and render the single `<Toaster />` in the configured entry file.
2. `createAsyncThunk`: replace the thunk with an RTK Query endpoint on the API slice, and move the loading, success and error state from the hand-written slice's `extraReducers` to the generated hook. Keep the slice only for synchronous state.
3. Playwright fixture import: import `test` and `expect` from the configured fixture module, which extends the base test with the project's fixtures. Update page objects and helpers that imported the upstream package.
4. Re-run ESLint on the file the message names.
Never: keep the old package import alongside the new one, alias `createAsyncThunk` on import, or add an `eslint-disable` comment or an override that turns the rule off.

## no-restricted-syntax

Match: `Render <Toaster /> only in ...` or `Do not call ...locator(); use getByRole, getByLabel or getByTestId.`
Fix:
1. `<Toaster />`: render it once in the configured entry file, next to the application root. Remove every other render, including copies inside layouts, providers and test utilities.
2. `page.locator()`: replace the CSS or XPath selector with a user-facing locator: `getByRole` first, then `getByLabel`, `getByText` or `getByTestId`. Add a `data-testid` to the component only when no accessible name or role exists.
3. Move repeated locators into the project's page object or fixture so the spec names intent instead of markup.
4. Re-run ESLint on the file the message names.
Never: hide the selector behind a helper that calls `locator()`, render `<Toaster />` through an alias, or add an `eslint-disable` comment.
