---
description: "Record the finish of clarify, analyze or checklist in .spec-context.json for the Companion GUI"
---

# Capture Step Finish

Run this from the repository root, passing the step that just finished (clarify, analyze or checklist) as `--step`; if `python3` is missing, say the step was not recorded and carry on.

```bash
python3 .specify/extensions/companion/scripts/write-context.py --hook finish --step <step>
```
