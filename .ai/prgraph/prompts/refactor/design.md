# Design the refactor

{{task}}

{{brief}}

Write the design of this refactor as a markdown file under docs/specs/<name>.md and a matching graph under docs/specs/<name>.graph.json, and commit both (`docs(spec): ...`). Do not change production code in this stage. The behaviour is pinned (see the brief): the structure changes, the behaviour does not.

The spec states:

- The structure the code is missing, and the target shape: what the module layout, types and call graph should be if it were built today. The reshape must delete branches, duplicated paths or invalid states, not add indirection. Boring code that is already clear stays as it is.
- What to delete first: dead code, one-caller wrappers, redundant validators, orphan references. Subtract before you add.
- 1 to {{maxUnits}} units. Each unit is a behaviour-preserving slice that leaves the pin green on its own, with 2 to 5 checks a reviewer can observe. For an API reshape, a unit migrates every caller and deletes the old API in the same wave: no compatibility shims, no parallel old and new paths.
- How reader load drops: what a person reading this code has to hold in their head before and after.

No new behaviour. A bug or a missing feature you find on the way is not part of this design: leave it out, and name it in the spec's "Out of scope" section so it can be split out.

The graph is the same JSON as a feature design's: nodes (the classes, modules and functions involved, with "status" new, modified, removed or context and the "unitId" that touches them) and edges. Use real names and exact signatures.

Report "specPath", "graphPath", and the same "units" in the verdict.
