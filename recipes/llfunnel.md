## no-emojis
Match: `llfunnel/no-emojis: <file>:<line> contains an emoji`.
Fix:
1. Open the named file and line and delete the emoji character.
2. If it carried meaning (a status marker, decoration), replace it with a short ASCII word such as `OK`, `FAIL` or plain text.
3. Re-run `npx llfunnel check no-emojis` until it exits 0.
Never: add the file to an ignore list, narrow the include paths to hide it, or swap one emoji for another.
