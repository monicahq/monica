---
description: "Record the converge start in .spec-context.json for the Companion GUI"
---

# Capture Converge Start

Run this from the repository root to record that converge started; if `python3` is missing, say the step was not recorded and carry on.

```bash
python3 .specify/extensions/companion/scripts/write-context.py --hook start --step converge
```

Then, only when the spec's `.spec-context.json` says `"workflow": "companion"`, read `.specify/extensions/companion/commands/reference/converge-findings.md` and follow it in this converge.
