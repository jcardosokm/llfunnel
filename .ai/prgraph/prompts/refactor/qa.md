# Check the refactor against the real artifact

{{task}}

{{brief}}

This is a refactor, so the check is equivalence, not exploration: show that the real artifact behaves as it did before the change. Do not change any file in the repository.

1. Bring the app or tool up the way the repository says (its README, AGENTS.md or scripts).
2. Build the baseline from the base branch where you can: check it out into a scratch worktree under {{artifactsDir}} (`git worktree add`, remove it when you are done) or replay a recorded baseline. Then run the same inputs through the old and the new code and diff the outputs: a CLI's output and exit codes, an API's responses, the screens a user sees (headless Playwright, screenshots saved as {{artifactsDir}}/NN-short-name.png).
3. Cover the surfaces the diff touches and the contract in the brief. One check per surface; "pass" means old and new are the same.
4. Write throwaway scripts into {{artifactsDir}}, never into the repository.

Declare every screenshot in "artifacts" (the "file" name in {{artifactsDir}}, a "title", and the "check" it proves). A difference between old and new that the refactor did not intend is a "defect" with severity "blocking", one per file. A surface you cannot run is a failed check with the reason in "note". When nothing a user or caller can observe is touched, return an empty "checks" list and say so in the summary.

A bug that predates this change and is unrelated to it is a followup, with its files and evidence.

{{env}}
