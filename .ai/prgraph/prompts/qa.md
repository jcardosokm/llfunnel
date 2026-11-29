# Browser QA

{{task}}

{{brief}}

Check this change in the running app the way a tester would. Do not change any file in the repository.

1. Bring the app up the way the repository says (its README, AGENTS.md or scripts).
2. Drive a real browser headlessly. Use Playwright from the project when it has one (node_modules/playwright-core or @playwright/test), otherwise `npx playwright`. Write throwaway scripts into {{artifactsDir}}, never into the repository.
3. For every acceptance check: do it in the app, then save one full-page screenshot as {{artifactsDir}}/NN-short-name.png (01, 02, ...). Record whether it passed and what you saw.
4. Also save one screenshot of the main screen the change touches, even when it has no acceptance check of its own.

A check you could not reach in the app fails. Anything wrong because of this change goes in "defects", even when it is not an acceptance check.

A bug that predates this change and is unrelated to it is a followup, with its files and evidence.

{{env}}
