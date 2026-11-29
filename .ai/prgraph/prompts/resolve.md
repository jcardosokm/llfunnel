# Resolve merge conflicts

Merging the latest {{base}} into this branch left conflicts. Resolve them so both sides' intent survives, `git add` the files and `git commit --no-edit`. Do not abort the merge, do not push.

Conflicted files:

{{brief}}

Nobody will answer questions in this run: decide and record the choice in your summary.

- Read each conflicted file whole before editing it, and both sides around every `<<<<<<<`, `=======`, `>>>>>>>` marker. When the intent is not clear, read the commits behind each side.
- Keep both intents. Where they cannot both survive, keep the side the rest of the code and the tests still support.
- Remove every marker and leave nothing unresolved. If a file cannot be merged safely, stop with status "blocked" instead of guessing.
- Make the merged code parse, and re-run the tests next to the conflicting code.
- `git status` must show no unmerged path before you commit.
