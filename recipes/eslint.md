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
