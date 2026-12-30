---
description: "Mark the active spec completed by hand (writes status: completed)"
---

# Mark Spec Complete

Run this from the repository root to mark a spec that finished implement as completed (a clean converge already does it on its own); if `python3` is missing, say the spec was not marked and carry on.

```bash
python3 .specify/extensions/companion/scripts/write-context.py --mark-complete --by ai
```

Then, only when `.specify/extensions.yml` lists a hook under `hooks.after_implement` from an extension other than `companion`, follow "Offers held until the build is finished" in `.specify/extensions/companion/commands/reference/speckit-hooks.md`. Otherwise say nothing more.
