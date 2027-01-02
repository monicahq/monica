---
name: speckit-companion-implement
description: Companion implement — execute tasks.md in dependency order, then converge
  when the check found something
compatibility: Requires spec-kit project structure with .specify/ directory
metadata:
  author: alfredoperez
  source: extension:companion
  version: 0.45.0
user-invocable: true
disable-model-invocation: false
---

# Companion Implement Skill

## User Input

```text
$ARGUMENTS
```

**Words after the spec folder in the input steer this step.** Follow them. Where they break a rule of the project's constitution without naming it, ask instead of dropping either one. A `workflow engine step` or `unattended: true` note, and a request the spec already covers, add nothing.

<!-- speckit-companion:part step-start -->
## Record this step's start, before anything else runs

Let `<step>`/`<status>` be this command's phase and in-progress status: `specify`/`specifying`, `plan`/`planning`, `tasks`/`tasking`, `implement`/`implementing`. `<feature_directory>` is the spec folder the input names; otherwise the one `SPECIFY_FEATURE_DIRECTORY` names; otherwise the one in `.specify/feature.json`, read in `SPECIFY_INIT_DIR` when that is set. Keep it for the whole step. `specify` resolves its own first, because `.specify/feature.json` still points at the previous spec; every other step stamps at once, before any hook or node:

```bash
python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --step <step> --status <status> --kind start --by extension
```

Add `--at "<dispatch time>"` when the dispatcher printed one. Run it, never hand-write it. A second start is refused, so running it is always safe.
<!-- /speckit-companion:part step-start -->

<!-- speckit-companion:part command-spelling -->
## Name every command the way this project registers it

Commands are named in dot form throughout this body, `speckit.companion.plan`, because that is their canonical id, and without a leading slash, because the spelling a host actually registers is not always this one. Claude Code installs `/speckit-companion-plan`. Look at how the commands are installed in this project, under the agent's own commands or skills directory, and use that spelling every time you name one to the developer or dispatch one yourself. A dotted name typed into a host that registered dashes resolves to nothing at all.
<!-- /speckit-companion:part command-spelling -->

<!-- speckit-companion:part speckit-hooks -->
## Stock spec-kit extension hooks

Only if `.specify/extensions.yml` lists entries under `hooks.before_<step>` or `hooks.after_<step>`, where `<step>` is this command's phase, read `.specify/extensions/companion/commands/reference/speckit-hooks.md` and follow it: the `before_` pass now, before any work below, and the `after_` pass once this command's work is reported. Otherwise skip this.
<!-- /speckit-companion:part speckit-hooks -->

<!-- speckit-companion:part concise -->
## The smallest thing that works

**Stop at the first rung that holds:** does it need to exist; does this codebase already have it; does the platform or an installed dependency do it; can it be one line; only then, the minimum code. Fix the cause where every caller passes through. No interface with one implementation, no factory for one product, no scaffolding for later. Lean governs what you build, not how work is split.

**Write it the way you would say it.** One idea per sentence, no em-dashes, no "shall be capable of", no section that says "N/A". Then reread and cut: the sentence that restates the one before, the example longer than its rule, the clause defending a choice nobody challenged.

**Never simplify away** validation at a trust boundary, error handling that prevents data loss, security, accessibility, or anything the spec asks for. **A corner cut on purpose** carries `// simplified: <ceiling>, <what to do when it binds>` in the code and one `concerns` entry in this step's capture.
<!-- /speckit-companion:part concise -->

## Outline

Execute `tasks.md` phase by phase in dependency order. Each phase is laid out as ordered **waves** split by `⟶ Wait …` join lines: a dependency map where tasks within a wave are independent and a `⟶ Wait` marks where the next tasks depend on what came before. You build every phase yourself, wave by wave, stopping at each `⟶ Wait` line until the wave above is done. Each phase is closed the moment its last task is done; a clean requirements check then completes the spec, and otherwise implement ends at `implemented` and `converge` takes the last look.
<!-- speckit-companion:phase execute -->
<!-- speckit-companion:node implement-exec -->
1. Work in the `<feature_directory>` you stamped the start in, above. Load `<feature_directory>/tasks.md`, `plan.md`, and the feature spec (`spec.md`, or `<short-name>.spec.md` in a project written before this), plus `data-model.md`, `contracts/` and `research.md` if present: an option `research.md` rejected stays rejected. Read `.specify/memory/constitution.md` when it exists and follow it in the code and the tests. An exception the person granted, a `by: you` decision that names the rule, is part of the rules. A task that breaks any other rule is a problem to report, not to build.

   **Then look at the spec's checklists.** When `<feature_directory>/checklists/` has files, count the open (`- [ ]`) and ticked (`- [x]`) items of each and show the counts as a table. Nothing open, or no such files: go on. Items open: ask `<n> checklist items are still open. Build anyway?` before you write any code, and wait for the answer. Ticking is the person's job, so never change a box. **Unattended** (the input or `.spec-context.json` says `unattended: true`) or a `workflow engine step`: ask nothing, record it and go on:
   ```bash
   python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --concern '{"note": "Built with <n> open checklist items: <file> (<n>)", "step": "implement"}'
   ```

2. Work `tasks.md` **phase by phase, in dependency order**: **Setup**, then **Foundational** (which blocks every story), then each **user-story** phase in priority order (P1 first), then **Polish**. `tasks.md` lays each phase out as ordered **waves** separated by `**⟶ Wait …**` join lines. The waves are a **dependency map**: tasks inside one wave are independent of each other, so any order is safe, and a `⟶ Wait` line marks where the next tasks depend on everything above it. **Execute wave by wave, in order, and stop at each `⟶ Wait` line until the wave above is done.** Halt on a failed task and report the cause.

   **On a new project, or when the change adds a tool that makes files, leave the ignore files right.** In a git repository, `.gitignore` covers what this stack makes: dependencies, build output, logs, coverage and `.env*` secrets. Do the same for a tool the change sets up that has its own ignore list (Docker, Prettier, Terraform, Helm, an ESLint config's `ignores`). Add only missing lines, never remove one, and never create an `.npmignore`: npm would stop reading `.gitignore`.

3. **Build every phase yourself, in this one session.** Do not hand a phase or a wave to a worker: each one starts cold and reads the documents again, for the same result.

   **Only one part, when the input names one.** When the input asks for one phase or one user story, build only that part's open tasks and leave the rest unticked. When a task it depends on is still open, build that one first and say so. The checks after this step then judge only the requirements those tasks name.

4. **Close each phase with one call the moment its last task is done**, listing that phase's tasks and no others:
   ```bash
   python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --close-task <this phase's ids, e.g. T001,T002,T003> --by ai --did "<one line for the phase>" --files "<files>"
   ```
   One call folds the finishes, checks the boxes and times the phase as one unit, then prints the next phase's ids to close. Never close task by task or wave by wave, and never save the closes for the end of the step: phases closed together share one time, and the doctor reports it. Never hand-edit a checkbox.

5. **Run the project's own checks before you call this done.** Validating against the spec's **Functional Requirements** and **Success Criteria** by reading is not validation. Run the suite and the type-check or build the project actually uses, read from its `package.json` scripts, `Makefile`, or the repo's own instructions, and do not invent a command: a test you wrote and never executed is a guess about your own code.

   - **A test you authored that fails is your task, not a follow-up.** Fix it now.
   - **A pre-existing test your change invalidated is also yours.** Renaming what a component shows breaks the test asserting the old text. Updating it is part of the change, not scope creep.
   - **A test file that does not compile counts as failing.** Check the suite actually ran, not merely that the command exited.
   - **If you genuinely cannot run them**, because no test script exists or the environment forbids it, say so explicitly in the summary and record it as a concern below. Do not describe a read-through as though it were a run.

   **Then read your own diff and delete what it does not need**: a helper with one caller, a branch no input reaches, a wrapper that only forwards. Then report a short summary of what was built and anything left undone.

**Output**: working changes per `tasks.md`, with completed tasks checked off.
<!-- /speckit-companion:node implement-exec -->
<!-- speckit-companion:node check-requirements -->
6a. **Read the recorded size first**: `.spec-context.json` → the `size` field, where a missing value means `normal`. At `simple` size, skip this check; at `normal` or `oversized`, run it.

**Hand the requirements and the diff to one worker that knows nothing about how you built this.** Re-reading your own work confirms your own reasoning, which is how a run ships a broken feature with every test green — so this check is only worth anything done by someone else.

Dispatch one worker in the foreground and take its answer in this same turn; never start it in the background and end your turn, because the step then sits idle until a notification arrives. Give it these and nothing else: the **Functional Requirements** from `spec.md` verbatim, the diff of what this run changed (against the commit implement started from, new files included), the project's conventions and, when there are any, the earlier decisions below. No plan, no task list, no summary of your approach. Those are what you want checked; handing them over is what breaks the check, because a worker told why the code is right will agree that it is right.

**Earlier decisions.** When `.spec-context.json` has `extends` or `supersedes`, open the `.spec-context.json` in each folder it names (a path from the project root, or a folder name under the specs folder) and take its `decisions`: each `decision`, `why` and `rejected`, with that spec's folder. Read them there and copy them into no file. Follow the direct link only. No link, a link that leaves this project or points at this spec, or a record you cannot read: leave them out.

Ask for one line per requirement, one of three verdicts, judging each requirement **as written** rather than as the implementation narrows it:

- **`met`** — name the code that satisfies it, not a restatement of it.
- **`missing`** — nothing in the diff does this.
- **`at risk`** — something does this and something else can undo it. Name both. This is the verdict that earns the node: a requirement can be satisfied in one place and defeated a few lines later by code that was already there, and both readings look reasonable alone. Tell it to say, too, whether a test covers the real screen the requirement describes or a component built inside the test file, because the second proves nothing about the app.

With earlier decisions in hand, ask for one more line for each one the diff goes against, and none for the rest:

- **`conflict`** — name the earlier decision, the spec that recorded it and the code that goes against it.

**A `conflict` closes in one of two ways.** Change the code so the decision holds, or, when the request means to change it, record a decision in this spec that names the earlier one, its spec and why it changed. Never edit the earlier record.

**An `at risk` closes with a test, never with an argument.** This is the whole point of the node and the one place it leaks: the reasoning that created a risk is the reasoning that will wave it away, and it sounds just as good the second time. A verdict answered with "that cannot happen because the library behaves this way" is not answered — that is a claim about the world, and the test is what settles it. Write the test that exercises the risk under the conditions the requirement names, not the conditions your implementation assumes. If the test passes, the risk was imaginary and you have proof. If you cannot write it, the risk is real and the code changes. A `missing` closes the same way: by code, not by explanation.

On a host without subagents, or when the worker fails, do the same check yourself from only those things: set the plan and the task list aside and read each requirement against the diff as if someone else wrote it. Keep what a failed worker returned, even if that is nothing: the record below asks for it.

Anything you still disagree with after that goes in your summary as an open concern, in one sentence, so the next reader sees it. When the check ran, never record this step done with an unanswered `missing` or `conflict`, or an untested `at risk`.
<!-- /speckit-companion:node check-requirements -->
<!-- speckit-companion:node record-verified -->
6b. **Prove each requested rule where a reader meets it, before you call it verified.** For every requirement, at least one test drives the app's public surface (the rendered screen, the CLI, the API) in the exact condition the rule names, and none passes by reading internal state such as storage, a store or a private module. "Survives a reload" means building the app again from what storage kept and reading the screen; "sends in order" means counting the calls the app makes. A rule with no such test gets one now; if it fails, the code changes.

   Then name the risk in one line of your summary, `Risk: <item> (<why>)` or `Risk: none`, against these items: stored data or a stored format, security, a contract others consume, concurrency or ordering, delivery or dependencies, or behavior no test would catch. Before writing `Risk: none`, check whether your change edits code that behavior the request did not mention also uses.

   Then ask yourself **"What are you least sure about?"** and answer in one honest sentence: the part you would check first if someone else had written this. It goes in `least_sure` below and in your summary.

7. **Capture what was verified and decided in one call** the moment validation ends (best-effort; skip silently if `python3` is unavailable). Include only the keys you have; on a clean run `concerns` is absent:
   ```bash
   python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --step implement --batch '{
     "verified":   [{"what": "<judgement>", "result": "<outcome>"}],
     "decisions":  [{"decision": "<implementation choice>", "why": "<why>", "rejected": "<alternative>"}],
     "concerns":   [{"note": "<friction, residual risk, or a `// simplified:` ceiling>", "step": "implement"}],
     "coverage":   [{"req": "FR-001", "tests": "<path.test.ts::case>"}, {"req": "FR-004", "assumes": "<what it relies on without a test>"}],
     "requirements_check": {"ran": "<worker|session|skipped>", "found": <n>, "worker_left": "<only when a worker failed: what it returned, or nothing>"},
     "least_sure": "<the one thing you are least sure about>",
     "step_summary": {"summary": "<what shipped in one line>"},
     "last_action": "<final breadcrumb>"
   }'; python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --verify-run "<what>::<command>" --verify-run "<what>::<command>"
   ```
   `ran` is who checked the requirements: `worker` when a fresh one returned a verdict on every requirement, `session` when you did any of it yourself, `skipped` when the check did not run. `found` is how many `missing`, `at risk` and `conflict` lines the **first** answer had, before you fixed any: `0` completes the spec at the close below, without converge. Leave it out when the check was skipped. It says nothing about the risk tier in step 8.

   When this run solved a concern an earlier step recorded, close it so nobody weighs it again: `python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --resolve-concern "<its note, or enough of its start>" "<how it was solved>"`, once per concern.

   Every suite, build and lint goes through `--verify-run`, which runs the command and keeps its exit code. When one fails, the call prints its last lines and the file with the whole output: read that file, never run the command again only to see why. `verified` is only for what cannot be run, a manual pass or a judgement. A check you could not run is a `concerns` entry naming what was skipped; do **not** record a `--verified` for it. Finish every edit, changelog included, before the `--verify-run` calls: a later non-spec edit marks the checks out of date in the receipts.

8. **Set the review depth from the risk tier** in the same breath:
   ```bash
   python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --risk
   ```
   It prints the tier the changed files call for; raise it with `--risk-raise <normal|high> "<reason>"` if you know more, never lower. Review the diff before it is committed at that depth: low is your own careful read, normal one independent review, high two. Each independent reviewer starts fresh and read-only, and reads `.specify/extensions/companion/commands/reference/review-rubric.md` before the diff. One that fails is a `concerns` entry saying what it left, even if that is nothing. When the work becomes a pull request, paste `python3 .specify/extensions/companion/scripts/receipts.py --feature-dir <feature_directory>` into its body unedited, and once it is open record its address so the Overview links it: `python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --set prUrl=<the pull request's address>`.

9. **Mutation check, only when the project turned it on.** If `.specify/companion.yml` sets `mutation: { enabled: true }`, read `.specify/extensions/companion/commands/reference/mutation-check.md` and follow it. Otherwise skip this.
<!-- /speckit-companion:node record-verified -->
<!-- /speckit-companion:phase execute -->
<!-- speckit-companion:phase wrap-up -->
<!-- speckit-companion:node complete -->
10. **Close implement at `implemented`.** Once every task in `tasks.md` is checked off, the work validates and the mandatory `after_implement` hooks ran and passed, close the step. After a build of one part, make the same call with `--part` added: it ends this run, counts what is open and leaves the spec in progress. When the requirements check ran and its first answer found nothing, the call below completes the spec. Otherwise implement ends at `implemented`, and `converge` completes the spec when it finds nothing left to build.

   **"Validates" means the project's own checks ran and passed.** A spec MUST NOT be marked complete over a failing suite the run introduced: fix it, or leave the work open and say why. Where the checks genuinely could not be run, record that as a concern before closing, so the state reads "finished, unverified" instead of implying "finished, verified". Run from the repository root; the feature directory resolves on its own:
   ```bash
   python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_directory> --step implement --advance --by ai --set workflow=companion
   ```
   The `--set` pins which workflow ran the spec in the same write, so a mid-run join keeps Companion dispatch. This closes the implement step. The script alone decides between `implemented` and `completed`; never write either yourself. Best-effort and idempotent: if `python3` is unavailable, warn and skip without failing the host command.
<!-- /speckit-companion:node complete -->
<!-- speckit-companion:node handoff -->
<!-- speckit-companion:part timing -->
## Timing: keep `.spec-context.json` honest

Record every boundary by **running the writer script**, never by editing `.spec-context.json`. The model is **finish-only**: one finish per task and per substep, timed from the previous one; never a `start`+`complete` pair. **One shell call per moment**: writes that happen together go in one call chained with `&&`, because every separate call is a turn that re-reads the whole session. **In a single-quoted `--batch '{…}'`, write an apostrophe as `'`**, or pass `--batch -` with the JSON on stdin; never debug the quoting by reading the script.

- **Close your own step** as your last action, after any mandatory after-hook block. Specify already closed itself in its wrap-up; clarify and analyze use `--finish` instead. Implement ends at `implemented`, or at `completed` when its requirements check found nothing; otherwise converge completes the spec.

  ```bash
  python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_dir> --step <this step> --advance --by ai
  ```

- **One finish per substep, the moment it ends, when the step runs on its own**; inside an auto run, skip them. Plan records `research` and `design`, tasks `generate`.

  ```bash
  python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_dir> --step <step> --substep <name> --finish --by ai
  ```

- **Close each wave the moment its last task is done**, in one call listing its tasks. It checks their boxes and times the wave as one unit. Never hand-edit a box; closing several waves at once is a defect the doctor reports.

  ```bash
  python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_dir> --close-task <T001,T002,…> --by ai --did "<one line>" --files "<files>"
  ```

  **A fanned-out worker appends only**, because two folders contend; the main agent folds each returned result with `--materialize`, one at a time:

  ```bash
  python3 .specify/extensions/companion/scripts/write-context.py --feature-dir <feature_dir> --task <TaskID> --kind complete --by ai --did "<one line>" --files "<files>" --append
  ```

- **Never write the next step's start.** The next command owns it.
<!-- /speckit-companion:part timing -->

**When tasks are still open because this run built one part, dispatch nothing**: say which parts are left, and stop.

**When the close printed that the spec is completed, the run is done**: dispatch no converge, and follow "Offers held until the build is finished" in `.specify/extensions/companion/commands/reference/speckit-hooks.md` when `.specify/extensions.yml` has hooks under `after_implement`. When it printed that the spec waits for a person's check, dispatch no converge either: the person marks the spec complete after the steps in `verify.md`. **Otherwise the next step is `converge`.** Read `.specify/extensions/companion/commands/reference/converge-findings.md`, then dispatch `speckit.converge <feature_dir>`.

<!-- speckit-companion:part self-advance -->
## After this step

Inside a Companion auto run, or when the input says `workflow engine step`, the orchestrator decides what runs next: skip this. Otherwise, once this step's work is done, read `.specify/extensions/companion/commands/reference/self-advance.md` and follow it.
<!-- /speckit-companion:part self-advance -->
<!-- /speckit-companion:node handoff -->
<!-- /speckit-companion:phase wrap-up -->

<!-- speckit-companion:part orchestrator -->
## Node hooks

A project can attach its own work around this command's nodes in `.specify/companion.yml`. **Only if that file declares `commands.<this-command>.hooks`**, read `.specify/extensions/companion/commands/reference/node-hooks.md` and follow it. Otherwise there are no hooks: skip this and run the command as written.
<!-- /speckit-companion:part orchestrator -->
