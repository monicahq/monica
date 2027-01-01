# What converge does with each finding

Read this before a converge in a Companion run. It settles two kinds of finding; every other finding becomes a task, as converge says.

- **Only something to write down.** The code does what was asked, and the finding only wants words in the spec, the plan or the task list. It is not actionable: append no task. Record a note, and let the spec complete:

  ```bash
  python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --concern '{"note": "To write down: <what>", "step": "converge", "kind": "note"}'
  ```

- **Code nobody asked for** (`unrequested`). Ask one question for each, and wait: `<what the code does> was not asked for. Remove it or keep it?` To remove it, append the task and build it. To keep it, append no task and record the answer:

  ```bash
  python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --decision '{"decision": "Kept: <what>", "why": "<their words>", "by": "you"}'
  ```

  **Unattended** (the input or `.spec-context.json` says `unattended: true`, or the input says `workflow engine step`): ask nothing and append the task that removes it.
