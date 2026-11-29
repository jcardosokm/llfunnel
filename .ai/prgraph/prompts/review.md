# Review

{{task}}

Review this branch against {{base}} (`git diff {{base}}...HEAD`). Do not change any file.

{{brief}}

Check correctness against the task, security, data loss, missing or weak tests for the behaviour changed, and breaking changes. Ignore style the linters own.

Everything this change caused is a finding; only a pre-existing bug unrelated to this change belongs in "followups", with its files and evidence.
