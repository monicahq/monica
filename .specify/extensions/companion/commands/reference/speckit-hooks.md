# Stock spec-kit extension hooks

Read this only when `.specify/extensions.yml` registers hooks for the running step.

Companion runs **on top of** stock spec-kit, so a project's installed spec-kit **extensions** (git, and any others in `.specify/extensions.yml`) must fire on a Companion run exactly as on a stock `/speckit.*` run. That is separate from Companion's own node-hooks in `.specify/companion.yml`; both fire. Like the rest of the pipeline this must **never fail the host command**: a missing file or an anchor with no entries is skipped silently, and an unreadable file is reported once, then the run continues.

Let `<step>` be this command's phase: `specify`, `plan`, `tasks`, or `implement`. Run the pass twice: `hooks.before_<step>` **now, before any of the work below**, and `hooks.after_<step>` once this command's work is fully reported, before handing off.

- **Read `.specify/extensions.yml`.** Absent, or carrying no entries for that anchor: skip silently. If the YAML cannot be parsed or is invalid, do not skip silently: tell the user that `.specify/extensions.yml` could not be read (include the parser error) and that no hooks were checked, including any mandatory (`optional: false`) hooks registered there, then continue normally. Skip a hook that is `enabled: false` (no `enabled` field means enabled), and any hook whose `extension` is `companion`: those record a stock run's lifecycle, which this command records in its own body, so dispatching them would rewrite what this step just wrote. A hook with a non-empty `condition` is left to the HookExecutor and never evaluated by you; no condition, or a null or empty one, is executable.
- **Emit one block per executable hook.** An optional hook (`optional: true`):

  ```
  ## Extension Hooks

  **Optional Pre-Hook**: {extension}
  Command: `/{command}`
  Description: {description}

  Prompt: {prompt}
  To execute: `/{command}`
  ```

  A mandatory hook (`optional: false`) instead:

  ```
  ## Extension Hooks

  **Automatic Pre-Hook**: {extension}
  Executing: `/{command}`
  EXECUTE_COMMAND: {command}

  Wait for the result of the hook command before proceeding to the Outline.
  ```

  **Then run it, and wait for it to finish, before you go on.** The block alone runs nothing. Invoke the command the way you would invoke it yourself in this session, in the spelling this project registered. If it fails, or this host cannot run it, say so in one line that names the hook and go on.

  Those labels are the **before** pass's. In the **after** pass drop `Pre-` from the label and drop the block's closing wait line; a mandatory hook is still run and waited for.

For `specify`, branch creation is normally one of these `before_specify` hooks (the git extension); the spec directory and its files are always created by the command body itself. **Skip a branch-creating hook (`speckit.git.feature`) when the run is already on a branch of its own**: `git rev-parse --abbrev-ref HEAD` names something other than the default branch (`main`, `master`, or what `origin/HEAD` points at), as in a worktree cut for this work. Say `stayed on <branch>` instead of emitting its block; a second branch would strand the work.

## Hooks of a folded step

When specify folds `plan` and `tasks` into itself, no plan or tasks command runs, so specify runs their hooks. Run specify's own mandatory `after_specify` hooks first, as soon as `spec.md` is written, and not again at the end. Then run the mandatory ones of `before_plan` and `before_tasks` before you write the lean `plan.md` and `tasks.md`, and those of `after_plan` and `after_tasks` once the fold is recorded, in that order and by the rules above. For the optional ones, say one line and emit no block: `[companion] Small change: skipped the optional hooks on plan and tasks: <command>, …`. No hooks there: say nothing.

## Offers held until the build is finished

For `implement`, the `after_` pass runs only the mandatory hooks and says nothing about the optional ones. **Every optional `after_implement` hook (a commit, a pull request) is offered once the spec is completed**, because converge can still append and build tasks. The command that closes the spec makes the offer, in whatever session it runs: `speckit.companion.implement` when its requirements check found nothing, `speckit.companion.after-converge` after a converge, `speckit.companion.mark-complete` when a person closes it by hand.

To make it: only when the spec's `.spec-context.json` says `"workflow": "companion"` and `"status": "completed"`, emit the optional block above for each `hooks.after_implement` entry with `optional: true` that the rules at the top do not skip. Leave out one already shown in this session, and never run one yourself. A run that ends with open tasks makes no offer: name the held commands in its summary instead.
