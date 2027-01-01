---
name: speckit-companion-before-step
description: Capture a spec-kit step's start into .spec-context.json for the Companion
  GUI
compatibility: Requires spec-kit project structure with .specify/ directory
metadata:
  author: alfredoperez
  source: extension:companion
  version: 0.45.0
user-invocable: true
disable-model-invocation: false
---

# Companion Before Step Skill

# Capture Step Start

Run this from the repository root, passing the step that is about to run (specify, clarify, plan, tasks, analyze, checklist or implement) as `--step`; if `python3` is missing, say the step was not recorded and carry on.

```bash
python3 .specify/extensions/companion/scripts/write-context.py --hook start --step <step>
```

When it prints `not starting`, the plan still waits for the person: do not run the step, and write no tasks and no code. Repeat the question on the `Decide:` line of the feature's `plan.md`, say the plan command takes the answer, and end your turn.
