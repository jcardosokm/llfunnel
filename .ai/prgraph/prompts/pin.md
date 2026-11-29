# Pin the behaviour

{{task}}

{{brief}}

This is a refactor: the structure will change and the behaviour must not. Before anything moves, pin the behaviour of the area the task names. Do not change any production code and do not restructure anything in this stage.

1. Read the area the task names and learn its contract: what it takes in, what it returns or writes, what its callers depend on, its edge cases and its errors. Aim at the stable public entry points (exported functions, CLI commands, HTTP routes, rendered output), not at private helpers the refactor is about to move or delete.
2. Write the pin as characterization tests, or as an equivalence harness (a script that records the current outputs for a fixed set of inputs and compares them on every run). Capture what the code does today, including its quirks; do not fix them. Follow the repository's test conventions. Type checking and linting are not a pin.
3. Put the pin in new files only, never in an existing file. The pipeline keeps copies of the pin files outside the branch and puts them back, untracked, while agent stages run: do not commit them and do not stage them.
4. Run the pin on the code as it is and confirm it passes. A pin that fails on the untouched base is worthless.

Report "pinCommand": the exact shell command, run from the repository root, that runs only the pin and exits non-zero on any change in behaviour. Report "pinPaths": every pin file, as repo-relative paths. Report "contract": a short summary of the behaviour the pin holds, for the agents that follow.

If the area cannot be pinned (no stable entry point, behaviour that depends on a service you cannot run, output that is not deterministic and cannot be normalised), do not guess: report status "blocked" and say what stops you.
