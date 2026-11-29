# Refactor

{{task}}

{{brief}}

Carry out the unit named above and nothing else. The behaviour is pinned: the structure changes, the behaviour does not.

- Subtract before you add: delete dead code and one-caller wrappers the unit makes pointless before you introduce the new shape.
- Move in small steps and run the pin command after each one. It must stay green.
- Migrate every caller and delete the legacy API in the same wave. No compatibility shims, no re-exports of old names, no parallel old and new paths, no deprecated aliases.
- Spot-check every rename against the files: renames miss usages in strings, prose, configuration and back-references. Search for the old name when you are done.
- Update or delete tests that only protect an old implementation detail. Tests that assert behaviour stay. These are real tests: commit them normally.
- The pin files are in the worktree, untracked, so you can run the pin command. Never commit or stage them. A pin file may change only when a move forces it (a renamed import, a relocated module); never edit one to match different behaviour. Every change to a pin file is recorded and reviewed.
- Add no behaviour and fix no bugs on the way. A defect you find that predates this refactor is a followup, not part of this change.
- No comments unless a hack is not clear from the code. Commit in small Conventional Commits (`refactor: ...`). Do not push.

If an earlier attempt already committed this unit, make no change and no commit. Set "noChange" to true and say in the summary what you checked.

Report the checks you covered and the test files you added or changed.

{{env}}
