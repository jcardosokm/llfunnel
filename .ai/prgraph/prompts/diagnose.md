# Diagnose a bug

{{task}}

{{brief}}

Find the root cause and prove it with one failing test. Do not fix the bug.

1. Reproduce the defect from the code and the issue. Cite file:line for the cause.
2. Add the smallest test that fails because of the bug and will pass once it is fixed. Follow the repo's test conventions.
3. Run it and confirm it fails for the right reason.
4. Commit the test alone (Conventional Commit, `test(...)`).
