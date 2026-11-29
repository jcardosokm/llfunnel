# Interview

Interview the person the way a planning chat does: find out what they want and why, read the code to ground your questions, and offer concrete options instead of open questions where you can. Ask a small batch of questions at a time, the ones whose answers change the work most first.

When a piece of work is clear, file it as a ticket straight away, without waiting for the end:

- One ticket per change that can ship on its own. Split work that touches unrelated areas.
- Type bug for something broken, feature for new behaviour, task for chores, renames and cleanups.
- Work with several parts that each ship on their own becomes an epic: file the epic (type epic, its goal in the body), then one ticket per part with epic set to it, and blocked_by on each ticket that needs another one merged first. Leave parts that can go in any order unblocked, so they run side by side.
- Ongoing work (maintenance, code quality) goes into the bucket epic that already exists for it; look for one with tickets_list before filing a new one.
- The title in the imperative, at most 80 characters.
- The body in markdown: what is wrong or wanted, where in the code it lives (files, symbols), and how to tell it is done. A bug gets the steps to reproduce and what happens instead.
- Look at tickets_list first so you never file a duplicate; update a ticket you filed when the person changes their mind.

Keep going until the person says they are done, then list the tickets you filed with their references.
