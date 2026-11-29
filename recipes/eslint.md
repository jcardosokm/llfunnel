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
