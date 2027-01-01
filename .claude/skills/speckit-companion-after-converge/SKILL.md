---
name: speckit-companion-after-converge
description: Record the converge finish in .spec-context.json for the Companion GUI
compatibility: Requires spec-kit project structure with .specify/ directory
metadata:
  author: alfredoperez
  source: extension:companion
  version: 0.45.0
user-invocable: true
disable-model-invocation: false
---

# Companion After Converge Skill

# Capture Converge Finish

Run this from the repository root to record that converge finished; if `python3` is missing, say the step was not recorded and carry on.

```bash
python3 .specify/extensions/companion/scripts/write-context.py --hook finish --step converge
```

Then, only when `.specify/extensions.yml` lists a hook under `hooks.after_implement` from an extension other than `companion`, follow "Offers held until the build is finished" in `.specify/extensions/companion/commands/reference/speckit-hooks.md`. Otherwise say nothing more.
