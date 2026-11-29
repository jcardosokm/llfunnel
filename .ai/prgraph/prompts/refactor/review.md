# Review the refactor

{{task}}

Review this branch against {{base}} (`git diff {{base}}...HEAD`). Do not change any file.

{{brief}}

This change is a refactor: it must change structure and nothing else. Check, in this order:

1. Behaviour is unchanged. Compare what the old and the new code do, not only what the pin covers. A changed result, error, default, ordering, side effect or public signature that the pin does not catch is "blocking".
2. Nothing new is added: no new feature, no new option, no fix for a bug that was there before (a bug found on the way belongs in "followups", with its files and evidence).
3. No compatibility shim, re-export of an old name, deprecated alias, parallel old and new path, or dead code left behind. Search for the names that were moved or deleted.
4. The pin was not weakened. Read the pin file changes in the brief: each must be forced by a move, never made to fit a different behaviour. A weakened or deleted pin is "blocking".
5. Tests that only protected old implementation details were updated or deleted; tests of behaviour are intact.
6. Reader load. The success measure of a refactor is that the code is easier to read: fewer concepts, branches, layers and files to hold in your head. Judge the whole change and set "readerLoad" to "lower", "same" or "higher". A diff that only moves code around, adds indirection or renames without a gain is "same". Explain your judgement in "readerLoadReason". Anything but "lower" stops the run for a person.

Severity: "blocking" must change before merge; "should" is worth changing but not another round; "nit" is cosmetic. Every finding names file and line. An empty "findings" list is a valid result.
