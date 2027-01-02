#!/usr/bin/env python3
"""Write/update a feature's .spec-context.json from a spec-kit lifecycle hook.

Invoked by the `speckit.companion.after-*` command-markdowns (registered on the
spec-kit lifecycle hooks). Resolves the active feature directory using spec-kit's
own precedence, then does a crash-safe read-merge-write of the Companion's
canonical .spec-context.json:

  - preserves every existing/unknown top-level key (read-then-merge)
  - appends to the canonical `history[]` (append-only; never rewritten or
    shrunk), migrating a legacy `transitions[]` array forward so the extension
    and the VS Code GUI write the same single field
  - writes atomically (temp file + os.replace)
  - emits Companion-canonical values; never the legacy `currentStep: "done"`

This module owns the command line, the step lifecycle, the journal, terminal
promotion, and the no-regress guard. The rest lives in siblings — `spec_context`
(the store), `capture` (the additive capture writers), and `task_sync` (task
markers and the per-task journal). Every name they hold is re-exported here, so
anything that imports this module keeps reaching them by their original path.

Stdlib only. Safe to run anywhere `python3` is available.
"""

from __future__ import annotations

import argparse
import importlib
import json
import os
import re
from datetime import datetime, timedelta, timezone
import sys
from pathlib import Path

# The siblings live beside this script; a caller may load it by file path with
# no import path set up, so anchor on our own directory rather than the cwd.
sys.path.insert(0, str(Path(__file__).resolve().parent))

from spec_context import (  # noqa: E402,F401
    CANONICAL_STEPS,
    known_steps,
    CROSS_STEP_TERMINAL,
    PREFIX_RE,
    STEP_COMPLETED_STATUS,
    SIDE_STEPS,
    STATUS_ORDER,
    STEP_ORDER,
    TERMINAL_STATUSES,
    _entry_kind,
    _git_branch,
    _has_complete,
    _has_step_start,
    _is_more_advanced,
    status_moves_back,
    _is_per_task,
    _is_step_level,
    _latest_run_ended,
    _part_built,
    _journaled_tasks,
    _match_by_prefix,
    _now_iso,
    _open_ctx_or_none,
    _repo_root,
    _repo_root_for,
    _spec_name,
    append_complete,
    atomic_write,
    canonical_log,
    commit_log,
    feature_dir_from_tasks_file,
    STEP_TEMPLATES,
    core_template_text,
    feature_spec_path,
    fill_required,
    pending_start_path,
    read_ctx,
    resolve_feature_dir,
)
from capture import (  # noqa: E402,F401
    CLASSIFICATION_VERDICTS,
    PROTECTED_SET_KEYS,
    _coerce_entry,
    _coerce_value,
    _entry_identity,
    _parsed_batch,
    _parsed_classification,
    append_amendments,
    append_capture_entries,
    append_decisions,
    append_hook_runs,
    parse_hook_outcome,
    apply_batch,
    append_string_list,
    append_verification_runs,
    record_plan_check,
    resolve_concern,
    set_classification,
    set_fields,
    set_request,
    set_risk,
    raise_risk,
    apply_mutation_report,
    upsert_coverage,
    upsert_step_summary,
)
from task_sync import (  # noqa: E402,F401
    COMPLETED_TASK_RE,
    PENDING_TASK_RE,
    _feature_tasks_at_100,
    _fold_task_finish,
    _gc_events_log,
    _mark_tasks_done,
    _tasks_at_100,
    _upsert_task_summary,
    append_task_log,
    close_task,
    journal_task_finish,
    materialize_log,
    next_open_phase,
    parse_task_markers,
    phases_spanned,
    sync_tasks,
)


def _pointer_resolved(args) -> bool:
    """True when the spec dir came from `.specify/feature.json` or the git branch:
    no `--feature-dir`, no `--tasks-file`, and neither SPECIFY_* env pointer set."""
    return (
        not args.feature_dir and not args.tasks_file
        and not os.environ.get("SPECIFY_FEATURE_DIRECTORY")
        and not os.environ.get("SPECIFY_FEATURE")
    )


def _plain_step_write(args, capture_mode: bool) -> bool:
    """True for the bare `--step <s> [--status] [--kind]` write, the branch nothing
    else in the invocation claims."""
    return not (
        capture_mode or args.set_pairs or args.tasks_file or args.task or args.close_task
        or args.mark_complete or args.finish or args.advance or args.materialize or args.fold
    )


def _unscoped_specify_on_finished_spec(args, feature_dir: Path, capture_mode: bool) -> bool:
    """A pointer-resolved specify start / status write / `--advance` against a spec
    whose history already holds the step-level specify complete."""
    if args.step != "specify" or not _pointer_resolved(args):
        return False
    if not (args.advance or _plain_step_write(args, capture_mode)):
        return False
    log = canonical_log(read_ctx(feature_dir / ".spec-context.json"))
    return _has_complete(log, "specify")


def _note_working_branch(ctx: dict, feature_dir: Path) -> None:
    # `branch` is frozen at the first write, which lands before the feature branch exists; a step start records where the work moved to.
    # Asked of the spec's own folder, never the fallback repo: a spec outside git has no working branch to record.
    checked_out = _git_branch(feature_dir)
    if checked_out and checked_out != "HEAD":
        if checked_out == ctx.get("branch"):
            ctx.pop("workingBranch", None)
        else:
            ctx["workingBranch"] = checked_out


def record_side_step(feature_dir: Path, step: str, kind: str, by: str, at: str | None = None) -> Path | None:
    """Add one boundary of a clarify, analyze or checklist run, on a spec of any status.

    A run is open from its start to its finish. Several writers report the same boundary (the button,
    the hook, the assistant), so a start on an open run and a finish without one add nothing."""
    target = feature_dir / ".spec-context.json"
    ctx = read_ctx(target)
    log = canonical_log(ctx)
    fill_required(ctx, feature_dir, _git_branch(_repo_root_for(feature_dir)) or "main")
    own = [e for e in log if isinstance(e, dict) and e.get("step") == step and _is_step_level(e)]
    is_open = bool(own) and _entry_kind(own[-1]) == "start"
    if is_open == (kind == "start") and (own or kind == "start"):
        return target
    if not ctx.get("status") or not ctx.get("currentStep"):
        # A spec nobody recorded yet: its files say where it stands, never this side step.
        ctx["currentStep"], ctx["status"] = (
            importlib.import_module("derive-from-files")._infer(feature_dir) or ("specify", "draft"))
    log.append({"step": step, "substep": None, "kind": kind, "by": by, "at": at or _now_iso()})
    commit_log(ctx, log)
    atomic_write(target, ctx)
    return target


def update_context(
    feature_dir: Path, step: str, status: str | None, by: str, kind: str = "start",
    substep: str | None = None, at: str | None = None,
) -> Path | None:
    if step in SIDE_STEPS and substep is None:
        return record_side_step(feature_dir, step, kind, by, at)
    target = feature_dir / ".spec-context.json"
    # `at` carries the dispatcher's own clock for a start it already decided —
    # the GUI sends a dispatch time and asks for it verbatim, and until this
    # existed the only way to honour that was to hand-write the file, which is
    # exactly what every other rule forbids. Everything else stamps live.
    now = at or _now_iso()
    branch = _git_branch(_repo_root_for(feature_dir)) or "main"

    ctx = read_ctx(target)

    # The check belongs to one build: an old clean answer must not complete the next one.
    new_build = kind == "start" and step == "implement" and substep is None and ctx.get("status") not in ("completed", "archived")
    dropped = ctx.pop("requirements_check", None) if new_build else None

    # Never drag a more-advanced (e.g. shipped) spec backward. Leave it fully
    # intact — this is the bug the schema reconciliation exists to prevent.
    converge_on_completed = (
        ctx.get("status") == "completed" and step == "converge" and substep is None
        and kind in ("start", "complete")
    )
    if ctx and not converge_on_completed and _is_more_advanced(ctx, step):
        print(
            f"[companion] {target} already at currentStep={ctx.get('currentStep')} / "
            f"status={ctx.get('status')}; not regressing to {step}/{status}.",
            file=sys.stderr,
        )
        if dropped is not None:
            atomic_write(target, ctx)
        return None

    log = canonical_log(ctx)
    fill_required(ctx, feature_dir, branch)
    if kind == "start" and not converge_on_completed:
        _note_working_branch(ctx, feature_dir)
    # A start that lands after its step already finished is late, not a re-open.
    next_part = kind == "start" and step == "implement" and substep is None and _part_built(ctx, log)
    late_start = kind == "start" and substep is None and _has_complete(log, step) and not next_part
    if converge_on_completed:
        late_start, status = True, None
    if status is not None and not late_start and status_moves_back(ctx, step, status):
        print(f"[companion] {step} is already {ctx.get('status')}; not moving it back to {status}.", file=sys.stderr)
        status = None
    if not late_start:
        ctx["currentStep"] = step
    # A start carries the step forward and leaves status alone. `--status` used to
    # default to "specified" and was written on every branch, so opening a step
    # without naming a status was indistinguishable from asking to go back to the
    # first one: a run would read currentStep=implement alongside status=specified
    # for the whole step, and only the later complete repaired it.
    if status is not None and not late_start:
        ctx["status"] = status

    if kind == "complete":
        # Deterministic self-close. Idempotent: skip if the step is already closed,
        # so the body's `--kind complete` and the GUI's guarded completeStep (or a
        # re-run) never produce two completes. No `from` on a complete. A `substep`
        # ("fast-path") folds plan/tasks into the specify run; it dedups on (step,
        # substep) so it never collides with a real step-level complete.
        append_complete(log, step, substep=substep, by=by, at=now)
    else:
        # A step is started once. Skip a redundant start if this (step, substep)
        # already has a start anywhere in the log — this collapses the GUI startStep +
        # the body start + the late after_specify hook-start into one entry.
        if next_part or not _has_step_start(log, step, substep):
            log.append({
                "step": step,
                "substep": substep,
                "kind": "start",
                "by": by,
                "at": now,
            })
    commit_log(ctx, log)

    atomic_write(target, ctx)
    return target


def journal_finish(feature_dir: Path, step: str, by: str, substep: str | None = None) -> Path | None:
    """Append a single step- or substep-level **finish** to history and nothing else.

    This is the AI's timing self-close for the boundaries the extension doesn't
    stamp: a step-level finish for clarify/analyze (substep=None), or a substep
    boundary (plan: research/design; tasks: generate). The pipeline steps
    (specify/plan/tasks/implement) are extension-stamped in Companion runs —
    bodies record the start, the specify body / after-step hooks record the
    complete — and an earlier `ai` step-level complete would win the idempotent
    append and block that trusted close; only hook-less stock runs still
    self-close plan/tasks. The AI used to hand-author the JSON, which is what
    produced a duplicate `status` key. Routing it through the script makes the write atomic
    (no malformed file possible) and stops the AI ever editing .spec-context.json
    by hand. Deliberately does NOT touch `status` or `currentStep` (the hooks own
    those) — it only adds the honest finish timestamp. Idempotent on (step, substep);
    best-effort; a genuinely shipped spec (completed/archived) is left untouched."""
    # A finish is only meaningful for a canonical step; reject a typo'd or omitted
    # step (which would otherwise default to "specify" and journal a junk complete).
    allowed = known_steps(feature_dir)
    if step not in allowed:
        print(
            f"[companion] Skipping --finish: '{step}' is not a step this project "
            f"has ({', '.join(sorted(allowed))}).",
            file=sys.stderr,
        )
        return None
    if step in SIDE_STEPS and substep is None:
        return record_side_step(feature_dir, step, "complete", by)
    target = feature_dir / ".spec-context.json"
    opened = _open_ctx_or_none(feature_dir, f"a {step}{('/' + substep) if substep else ''} finish")
    if opened is None:
        return None
    ctx, log, _branch = opened
    append_complete(log, step, substep=substep, by=by, at=_now_iso())
    commit_log(ctx, log)
    atomic_write(target, ctx)
    return target


def _end_run(log: list, step: str, by: str) -> None:
    if not _latest_run_ended(log, step):
        log.append({"step": step, "substep": None, "kind": "complete", "by": by, "at": _now_iso()})


def _built_in_parts(log: list) -> bool:
    """Whether one implement run followed another with no converge between them."""
    steps = [(e.get("step"), _entry_kind(e)) for e in log
             if isinstance(e, dict) and e.get("step") in ("implement", "converge") and _is_step_level(e)]
    return any(pair == (("implement", "complete"), ("implement", "start")) for pair in zip(steps, steps[1:]))


def _open_task_count(feature_dir: Path) -> int:
    all_ids, done_ids = parse_task_markers(feature_dir / "tasks.md")
    return len(all_ids) - len(done_ids)


def journal_advance(feature_dir: Path, step: str, by: str, part: bool = False) -> Path | None:
    """Finish a step AND flip status to its canonical completed-status in one write.

    The single-call alternative to `--finish` followed by a status write: it appends
    the step's completion (idempotent — like `--finish`, never a duplicate, never a
    start) and flips `status`/`currentStep` to `STEP_COMPLETED_STATUS[step]`. The flip
    is forward-only: it reuses `_is_more_advanced` so advancing an earlier step on a
    spec that already moved past it (a re-run or a double-fired hook) records the finish
    but never drags status/currentStep backward. A step with no canonical completed-status
    (clarify/analyze) records only the finish, leaving status untouched — mirroring
    `--finish`. Idempotent; a shipped spec is left untouched."""
    allowed = known_steps(feature_dir)
    if step not in allowed:
        print(
            f"[companion] Skipping --advance: '{step}' is not a step this project "
            f"has ({', '.join(sorted(allowed))}).",
            file=sys.stderr,
        )
        return None
    if step in SIDE_STEPS:
        return record_side_step(feature_dir, step, "complete", by)
    target = feature_dir / ".spec-context.json"
    opened = _open_ctx_or_none(feature_dir, f"an {step} advance")
    if opened is None:
        return None
    ctx, log, _branch = opened
    still_open = _open_task_count(feature_dir) if part and step == "implement" else 0
    if still_open and not _is_more_advanced(ctx, step):
        # This run ended, so its clock stops; the step is done only once every task is.
        _end_run(log, step, by)
        ctx["status"] = "implementing"
        ctx["currentStep"] = step
        commit_log(ctx, log)
        atomic_write(target, ctx)
        print(f"[companion] {still_open} task{'' if still_open == 1 else 's'} still open in tasks.md, "
              "so implement stays in progress.")
        return target
    _end_run(log, step, by)
    completed_status = STEP_COMPLETED_STATUS.get(step)
    if completed_status is not None:
        if _is_more_advanced(ctx, step):
            print(
                f"[companion] {target} already at currentStep={ctx.get('currentStep')} / "
                f"status={ctx.get('status')}; recorded the {step} finish without regressing status.",
                file=sys.stderr,
            )
        else:
            ctx["status"] = completed_status
            ctx["currentStep"] = step
    commit_log(ctx, log)
    atomic_write(target, ctx)
    return target


HOOK_START_STATUS = {"plan": "planning", "tasks": "tasking", "implement": "implementing"}
#: A saved specify start this much older than its folder belongs to an abandoned run.
PENDING_START_MAX_AGE_S = 3600


def _read_pending(path: Path):
    try:
        fd = os.open(path, os.O_RDONLY | getattr(os, "O_NOFOLLOW", 0))
    except OSError:
        return None
    try:
        with os.fdopen(fd, encoding="utf-8") as fh:
            return _utc_stamp(fh.read().strip())
    except (OSError, ValueError):
        return None


def _write_pending(path: Path, stamp: str) -> None:
    path.unlink(missing_ok=True)
    flags = os.O_WRONLY | os.O_CREAT | os.O_EXCL | getattr(os, "O_NOFOLLOW", 0)
    with os.fdopen(os.open(path, flags, 0o600), "w", encoding="utf-8") as fh:
        fh.write(stamp)


def _born(folder: Path) -> float:
    """When specify made `folder`: its birth time, or its oldest entry where the OS keeps none."""
    made = folder.stat()
    if hasattr(made, "st_birthtime"):
        return made.st_birthtime
    return min([made.st_mtime, *(p.stat().st_mtime for p in folder.iterdir())])


def _utc_stamp(text: str):
    try:
        parsed = datetime.fromisoformat(text.replace("Z", "+00:00"))
    except ValueError:
        return None
    if parsed.tzinfo is None:
        return None
    utc = parsed.astimezone(timezone.utc)
    return utc.strftime("%Y-%m-%dT%H:%M:%S.") + f"{utc.microsecond // 1000:03d}Z"


def _apply_hook(args):
    """Turn `--hook` into the flags the hook pages used to spell out; an int means the call is done."""
    step = args.step
    if args.hook == "start" and step == "specify":
        stamp = _utc_stamp(args.at) if args.at else _now_iso()
        if stamp is None:
            print(f"[companion] Ignoring --at {args.at!r}: not an ISO-8601 UTC stamp.", file=sys.stderr)
            stamp = _now_iso()
        pending = pending_start_path(_repo_root())
        kept = _read_pending(pending)
        if kept is not None and _age_s(kept) < PENDING_START_MAX_AGE_S:
            print(f"[companion] Keeping the specify start already saved ({kept})")
        else:
            _write_pending(pending, stamp)
            print(f"[companion] Saved the specify start ({stamp}) until its folder exists")
        _record_outcome(True, None)
        return 0
    if step == "specify" and args.hook == "finish":
        feature_dir = resolve_feature_dir(_repo_root(), args.feature_dir)
        if feature_dir is not None and (feature_dir / "roadmap.md").is_file():
            print("[companion] This specify split the change into slices; its finish is already recorded.")
            _record_outcome(True, None)
            return 0
    if args.hook == "start":
        if step in ("tasks", "implement") and open_plan_question(resolve_feature_dir(_repo_root(), args.feature_dir)) is not None:
            msg = f"not starting {step}: the plan still waits for your answer"
            print(f"[companion] {msg}", file=sys.stderr)
            _record_outcome(False, msg)
            return 0
        args.kind, args.status = "start", HOOK_START_STATUS.get(step)
        return None
    if step == "implement":
        feature_dir = resolve_feature_dir(_repo_root(), args.feature_dir)
        tasks_md = feature_dir / "tasks.md" if feature_dir is not None else None
        if tasks_md is None or not tasks_md.is_file():
            print("[companion] Skipping the implement finish: no tasks.md for the active feature.",
                  file=sys.stderr)
            _record_outcome(False, "no tasks.md for the active feature")
            return 0
        args.tasks_file = str(tasks_md)
        return None
    if step == "specify":
        _record_pending_specify_start(args)
    args.kind, args.status = "complete", STEP_COMPLETED_STATUS.get(step)
    return None


#: A spec-kit bug stage, the report it writes, and the report field holding its outcome.
BUG_STAGES = {"assess": ("assessment.md", "Verdict"), "fix": ("fix.md", "Status"), "test": ("test.md", "Result")}
BUG_OUTCOMES = {
    "assess": {"valid", "likely valid, needs reproduction", "invalid"},
    "fix": {"applied", "partial", "not-applied"},
    "test": {"verified", "partial", "failed"},
}
_BUG_SLUG = re.compile(r"^[a-z0-9][a-z0-9._-]*$")


def _bug_outcome(bug_dir: Path, step: str) -> str | None:
    report, field = BUG_STAGES[step]
    try:
        text = (bug_dir / report).read_text(encoding="utf-8")
    except (OSError, ValueError):
        return None
    found = re.search(rf"^\s*[-*]\s*\*\*{field}\*\*\s*:\s*(.+?)\s*$", text, re.M | re.I)
    value = found.group(1).strip("` ").lower() if found else None
    return value if value in BUG_OUTCOMES[step] else None


def _bug_hook(args) -> int:
    """One bug hook's boundary: a start opens a new round of the stage, a finish closes the open one."""
    refused = None
    if not _BUG_SLUG.match(args.bug) or ".." in args.bug:
        refused = f"not recording: {args.bug!r} is not a bug folder name"
    elif args.hook not in ("start", "finish") or args.step not in BUG_STAGES:
        refused = "not recording: --bug takes --hook start|finish and --step assess|fix|test"
    elif args.feature_dir:
        refused = "not recording: --bug and --feature-dir name different folders"
    if refused:
        print(f"[companion] {refused}", file=sys.stderr)
        _record_outcome(False, refused)
        return 0
    root = _repo_root().resolve()
    bug_dir = root / ".specify" / "bugs" / args.bug
    if not bug_dir.is_dir() or not bug_dir.resolve().is_relative_to(root / ".specify" / "bugs"):
        msg = f"not recording: {bug_dir} is not one of the project's bug folders"
        print(f"[companion] {msg}", file=sys.stderr)
        _record_outcome(False, msg)
        return 0
    try:
        target = bug_dir / ".spec-context.json"
        ctx = read_ctx(target)
        log = canonical_log(ctx)
        ctx.setdefault("workflow", "speckit")
        ctx.setdefault("specName", args.bug)
        last = log[-1] if log and isinstance(log[-1], dict) else None
        kind = "start" if args.hook == "start" else "complete"
        if last is not None and last.get("step") == args.step and last.get("kind") == kind:
            print(f"[companion] {args.bug} {args.step} already has a {kind}; nothing to add.")
            _record_outcome(True, None)
            return 0
        entry = {"step": args.step, "substep": None, "kind": kind, "by": "extension", "at": _now_iso()}
        outcome = _bug_outcome(bug_dir, args.step) if kind == "complete" else None
        if outcome:
            entry["did"] = outcome
        log.append(entry)
        commit_log(ctx, log)
        atomic_write(target, ctx)
    except Exception as exc:  # noqa: BLE001 - a hook never fails the host command
        print(f"[companion] Warning: skipped the bug record write: {exc}", file=sys.stderr)
        _record_outcome(False, f"skipped the bug record write: {exc}")
        return 0
    print(f"[companion] Recorded {args.bug} {args.step} {kind}{f' ({outcome})' if outcome else ''} in {target}")
    _record_outcome(True, None)
    return 0


#: The steps a document can show finished; converge is left to its hooks.
STEP_DOCUMENTS = {"plan": "plan.md", "tasks": "tasks.md", "implement": "tasks.md"}
EVENT_STEPS = ("specify", *STEP_DOCUMENTS)
_STEP_PROMPT = re.compile(r"^\s*[/$]speckit(?:[-.]companion)?[-.](" + "|".join((*EVENT_STEPS, *SIDE_STEPS)) + r")\b")
#: Skipped when an event changed nothing, so a turn that is not a step leaves no trace line.
_EVENT_NOOP = False


def _epoch(stamp: str) -> float:
    return datetime.fromisoformat(stamp.replace("Z", "+00:00")).timestamp()


_OPEN_DECIDE = re.compile(r"\bDecide\W.*?\[NEEDS CLARIFICATION:?\s*([^\]]*)", re.I)


def open_plan_question(feature_dir: Path | None) -> str | None:
    """The question the plan's `Decide:` line still waits on, or None; an unreadable plan waits on nothing."""
    try:
        waiting = _OPEN_DECIDE.search((feature_dir / "plan.md").read_text(encoding="utf-8"))
    except (OSError, ValueError, TypeError):
        return None
    return waiting.group(1).strip() if waiting else None


def _apply_event(args):
    """A runtime event's payload as the `--hook` call it stands for; an int means the call is done."""
    global _EVENT_NOOP
    try:
        payload = json.loads("" if sys.stdin.isatty() else sys.stdin.read() or "{}")
    except (OSError, ValueError):
        payload = {}
    if not isinstance(payload, dict):
        payload = {}
    if args.event == "user_prompt_submit":
        prompt = payload.get("prompt")
        match = _STEP_PROMPT.match(prompt) if isinstance(prompt, str) else None
        step = match.group(1) if match else None
        feature_dir = None
    else:
        feature_dir = resolve_feature_dir(_repo_root(), None)
        last = payload.get("last_assistant_message")
        asked = isinstance(last, str) and last.rstrip().rstrip("*_`\"') ").endswith("?")
        step = _finished_step(feature_dir) if feature_dir is not None and not asked else None
    if step is None:
        _EVENT_NOOP = True
        _record_outcome(True, None)
        return 0
    args.hook, args.step = ("start" if args.event == "user_prompt_submit" else "finish"), step
    if feature_dir is not None:
        args.feature_dir = str(feature_dir)
    return _apply_hook(args)


def _step_document(feature_dir: Path, step: str):
    if step == "specify":
        return feature_spec_path(feature_dir)
    name = STEP_DOCUMENTS.get(step)
    return feature_dir / name if name else None


def _finished_step(feature_dir: Path):
    """The open step whose work is on disk, or None: a turn ending is not a step ending."""
    ctx = read_ctx(feature_dir / ".spec-context.json")
    if ctx.get("status") in TERMINAL_STATUSES:
        return None
    log = canonical_log(ctx)
    starts = [e for e in log if _is_step_level(e) and _entry_kind(e) == "start"
              and e.get("step") in EVENT_STEPS and not _has_complete(log, e.get("step"))]
    if starts:
        step, at = starts[-1]["step"], _utc_stamp(str(starts[-1].get("at") or ""))
    elif not _has_complete(log, "specify"):
        step, at = "specify", _read_pending(pending_start_path(_repo_root()))
        if at is not None and _age_s(at) > PENDING_START_MAX_AGE_S:
            return None
    else:
        return None
    doc = _step_document(feature_dir, step)
    if at is None or doc is None or not doc.is_file() or doc.stat().st_mtime <= _epoch(at):
        return None
    if not _written_past_template(doc, step):
        return None
    if step == "implement" and not _feature_tasks_at_100(feature_dir):
        return None
    return step


def _written_past_template(doc: Path, step: str) -> bool:
    """False while the document is still spec-kit's template copy, or a spec or plan still waits on answers."""
    try:
        text = doc.read_text(encoding="utf-8")
    except (OSError, ValueError):
        return False
    stub = core_template_text(_repo_root(), STEP_TEMPLATES.get(step, STEP_TEMPLATES["tasks"]))
    if stub is not None and text.strip() == stub.strip():
        return False
    return not (step in ("specify", "plan") and "[NEEDS CLARIFICATION" in text)


def _age_s(stamp: str) -> float:
    return datetime.now(timezone.utc).timestamp() - _epoch(stamp)


def _record_pending_specify_start(args) -> None:
    pending = pending_start_path(_repo_root())
    at = _read_pending(pending)
    feature_dir = resolve_feature_dir(_repo_root(), args.feature_dir)
    if at is None or feature_dir is None:
        return
    pending.unlink(missing_ok=True)
    if _has_complete(canonical_log(read_ctx(feature_dir / ".spec-context.json")), "specify"):
        return
    started = _epoch(at)
    if started < _born(feature_dir) - PENDING_START_MAX_AGE_S:
        return
    update_context(feature_dir, "specify", "specifying", args.by, "start", None, at)


FOLD_BOUNDARIES = (("plan", "start"), ("plan", "complete"), ("tasks", "start"), ("tasks", "complete"))


def skipped_line(ctx: dict, folded: str) -> str:
    """What the fold skipped and how to get it back. A workflow without a size check records no size."""
    skipped = folded.replace(",", " and ")
    if ctx.get("size"):
        return (f"[companion] Skipped {skipped}: this change was sized {ctx['size']}. For the full path, start the "
                'spec again and write "run the full pipeline on this" in the request.')
    return (f"[companion] Skipped {skipped}, as this workflow does. For the full path, start the "
            "spec again with a workflow that runs every step.")


def fold_plan_tasks(feature_dir: Path, by: str, folded: str = "plan,tasks") -> Path | None:
    """Append the missing boundaries of the folded steps in order, 1 ms apart, in one write."""
    boundaries = [b for b in FOLD_BOUNDARIES if b[0] in folded.split(",")]
    last = boundaries[-1][0]
    target = feature_dir / ".spec-context.json"
    opened = _open_ctx_or_none(feature_dir, "the plan/tasks fold")
    if opened is None:
        return None
    ctx, log, _branch = opened
    if _is_more_advanced(ctx, last):
        print(
            f"[companion] {target} already at currentStep={ctx.get('currentStep')} / "
            f"status={ctx.get('status')}; not folding {folded}.",
            file=sys.stderr,
        )
        return None
    present = [
        _has_step_start(log, step) if kind == "start" else _has_complete(log, step)
        for step, kind in boundaries
    ]
    if present != sorted(present, reverse=True):
        print(
            f"[companion] {target} holds plan/tasks boundaries out of order; not folding.",
            file=sys.stderr,
        )
        return None
    missing = [b for b, there in zip(boundaries, present) if not there]
    if not missing and (ctx.get("currentStep"), ctx.get("status")) == (last, STEP_COMPLETED_STATUS[last]):
        return target
    if missing and missing[0][1] == "start":
        _note_working_branch(ctx, feature_dir)
    stamp = datetime.now(timezone.utc)
    for step, kind in missing:
        at = stamp.strftime("%Y-%m-%dT%H:%M:%S.") + f"{stamp.microsecond // 1000:03d}Z"
        log.append({"step": step, "substep": None, "kind": kind, "by": by, "at": at})
        stamp += timedelta(milliseconds=1)
    ctx["currentStep"], ctx["status"] = last, STEP_COMPLETED_STATUS[last]
    commit_log(ctx, log)
    atomic_write(target, ctx)
    return target


_HAND_STEP = re.compile(r"^\s*[-*][ \t]+\[([ xX])\][ \t]+\*\*Do:\*\*")
_HAND_ENTRY = re.compile(r"^\s*[-*][ \t]+\*{0,2}Step\s+(\d+)", re.I)
HAND_CHECK_WAITS = "Waits for a person's check"


def open_hand_checks(feature_dir: Path) -> tuple[int, int]:
    """How many steps of verify.md nobody has passed or skipped, and how many it has; (0, 0) without that document.

    The same reading as the viewer's `preprocessVerifyChecklist`: a tick passes a step, and a step
    named under "Skipped" counts as answered. A step named under "What did not work" is still open."""
    try:
        text = (feature_dir / "verify.md").read_text(encoding="utf-8")
    except (OSError, ValueError):
        return 0, 0
    if not re.search(r"^#[ \t]+Verify by hand\b", text, re.I | re.M):
        return 0, 0
    passed: list[bool] = []
    skipped: set[int] = set()
    failed: set[int] = set()
    section, fenced = "", False
    for line in text.splitlines():
        if re.match(r"\s*(```|~~~)", line):
            fenced = not fenced
        elif fenced:
            continue
        elif line.startswith("#"):
            section = line.lstrip("#").strip().lower()
        elif step := _HAND_STEP.match(line):
            passed.append(step.group(1) != " ")
        elif (entry := _HAND_ENTRY.match(line)) and section == "skipped":
            skipped.add(int(entry.group(1)))
        elif entry and section.startswith("what did not work"):
            failed.add(int(entry.group(1)))
    waiting = {n for n, ok in enumerate(passed, 1) if not ok and n not in skipped} | failed
    return len(waiting), len(passed)


def _complete_after_clean_converge(feature_dir: Path, by: str) -> Path | None:
    """Complete a spec once converge leaves every task checked, including any task it added and built.

    Auto allows one correction round, so a pass that appends work and builds it is the last pass:
    waiting for a second clean pass would strand the spec at `implemented`. An appended task left
    open still blocks, because then the spec is not 100%."""
    if not _feature_tasks_at_100(feature_dir):
        return None
    waiting, steps = open_hand_checks(feature_dir)
    if waiting:
        note = f"{HAND_CHECK_WAITS}: {waiting} of {steps} steps in verify.md are open"
        set_fields(feature_dir, [f"last_action={note}"])
        print(f"[companion] {note}. The spec stays at implemented until a person passes or skips each one, "
              f"then marks it completed.")
        return None
    return mark_spec_complete(feature_dir, by)


def _complete_after_clean_check(feature_dir: Path, by: str) -> Path | None:
    """Complete a spec at implement's close when its requirements check ran and its first answer found nothing.

    Converge asks the same question again, so it only runs when that check found something, was
    skipped, or did not say."""
    ctx = read_ctx(feature_dir / ".spec-context.json")
    check = ctx.get("requirements_check")
    if _built_in_parts(canonical_log(ctx)):
        return None  # each check judged one part, so converge looks at the whole
    if not isinstance(check, dict) or check.get("ran") not in ("worker", "session") or check.get("found") != 0:
        return None
    done = _complete_after_clean_converge(feature_dir, by)
    if done is not None:
        print("[companion] The requirements check found nothing, so the spec is completed without converge. "
              "Run speckit.converge any time for a second look.")
    return done


def _open_converge_pass(ctx: dict) -> dict | None:
    passes = ctx.get("convergePasses")
    if isinstance(passes, list) and passes and isinstance(passes[-1], dict) and not passes[-1].get("finishedAt"):
        return passes[-1]
    return None


def _record_converge_start(feature_dir: Path, by: str) -> Path | None:
    target = feature_dir / ".spec-context.json"
    branch = _git_branch(_repo_root_for(feature_dir)) or "main"
    ctx = read_ctx(target)
    fill_required(ctx, feature_dir, branch)
    if _open_converge_pass(ctx) is not None:
        return None
    before, _done = parse_task_markers(feature_dir / "tasks.md")
    passes = ctx.get("convergePasses")
    ctx["convergePasses"] = (list(passes) if isinstance(passes, list) else []) + [
        {"startedAt": _now_iso(), "by": by, "before": before}
    ]
    atomic_write(target, ctx)
    return target


def _record_converge_finish(feature_dir: Path, added: list[str] | None, completed: bool) -> Path | None:
    target = feature_dir / ".spec-context.json"
    ctx = read_ctx(target)
    open_pass = _open_converge_pass(ctx)
    if open_pass is None:
        return None
    open_pass["finishedAt"] = _now_iso()
    open_pass.pop("before", None)
    if added is not None:
        open_pass["added"] = added
    if completed:
        open_pass["completed"] = True
    atomic_write(target, ctx)
    return target


INFERRED_CONVERGE_START_MAX_SECONDS = 15 * 60


def _open_pass_from_implement_close(feature_dir: Path, by: str) -> None:
    """Open the converge pass at implement's close when no start was recorded, so the pass still has a duration."""
    target = feature_dir / ".spec-context.json"
    ctx = read_ctx(target)
    if _open_converge_pass(ctx) is not None:
        return
    closes = [e for e in canonical_log(ctx)
              if e.get("step") == "implement" and _is_step_level(e) and _entry_kind(e) == "complete"]
    at = str(closes[-1].get("at") or "") if closes else ""
    if not at:
        return
    # Only an auto run goes straight from implement into converge; a gap longer than this is
    # someone pausing between steps, and back-dating would charge that pause to converge.
    closed = _utc_stamp(at)
    if closed is None or (datetime.now(timezone.utc).timestamp() - _epoch(closed)) > INFERRED_CONVERGE_START_MAX_SECONDS:
        return
    passes = ctx.get("convergePasses")
    # A pass already finished after that close is this converge: a second close must not invent another.
    if isinstance(passes, list) and any(
            isinstance(p, dict) and str(p.get("finishedAt") or "") >= at for p in passes):
        return
    ctx["convergePasses"] = (list(passes) if isinstance(passes, list) else []) + [
        {"startedAt": at, "by": by, "startInferred": True}
    ]
    atomic_write(target, ctx)


def _after_converge(feature_dir: Path, by: str) -> None:
    try:
        _open_pass_from_implement_close(feature_dir, by)
    except Exception as exc:  # noqa: BLE001 - timing is best effort
        print(f"[companion] Warning: could not infer the converge start: {exc}", file=sys.stderr)
    ctx = read_ctx(feature_dir / ".spec-context.json")
    open_pass = _open_converge_pass(ctx)
    added: list[str] | None = None
    if open_pass is not None and isinstance(open_pass.get("before"), list):
        before = set(open_pass["before"])
        now_ids, _done = parse_task_markers(feature_dir / "tasks.md")
        added = list(dict.fromkeys(i for i in now_ids if i not in before))
    completed = False
    try:
        if ctx.get("status") != "completed":
            completed = _complete_after_clean_converge(feature_dir, by) is not None
        else:
            all_ids, done_ids = parse_task_markers(feature_dir / "tasks.md")
            # Without a recorded start nobody knows which tasks are new, so the note does not say converge added them.
            verb = "left" if added is None else "appended"
            open_count = len(set(all_ids if added is None else added) - set(done_ids))
            if open_count > 0:
                append_capture_entries(
                    feature_dir, "concerns", "note",
                    [f"converge {verb} {open_count} open task(s) after completion"],
                )
    finally:
        try:
            _record_converge_finish(feature_dir, added, completed)
        except Exception as exc:  # noqa: BLE001 - the close already landed
            print(f"[companion] Warning: skipped recording the converge pass: {exc}", file=sys.stderr)


UNVERIFIED_NOTE = "finished, unverified"


def _has_entries(value) -> bool:
    return isinstance(value, list) and bool(value)


def mark_spec_complete(feature_dir: Path, by: str) -> Path | None:
    """Promote a finished spec to the terminal `completed` status.

    This is the only sanctioned writer of `status: completed`. A pipeline run
    reaches it from the after-converge hook; the manual mark-complete command
    calls it too. The AI never hand-writes `completed`. `update_context` deliberately
    refuses to advance a spec whose status is already terminal (`implemented`),
    so the final promotion needs this dedicated path. `currentStep` stays where
    it was: `converge` when converge completes the spec, `implement` otherwise.

    Source state: promotes a spec that has finished implement (`status ==
    "implemented"`), and also one still `implementing` whose tasks are **all
    checked off** — that 100%-done spec is finished in fact, so it advances
    implementing → implemented → completed in a single atomic write (the
    implement step is closed in `history` first; no distinct `implemented` status
    is persisted — the status goes straight to `completed`).
    A spec still `specifying` / `planning`, or `implementing` with work left, is
    not done, so a stray or out-of-order invocation can never "ship" incomplete
    work. Idempotent: a spec already `completed`/`archived` is left untouched.
    """
    target = feature_dir / ".spec-context.json"
    ctx = read_ctx(target)
    branch = _git_branch(_repo_root_for(feature_dir)) or "main"

    if ctx.get("status") in CROSS_STEP_TERMINAL:
        print(
            f"[companion] {target} already at status={ctx.get('status')}; "
            f"nothing to mark complete.",
            file=sys.stderr,
        )
        return None

    status = ctx.get("status")
    from_implementing_at_100 = status == "implementing" and _feature_tasks_at_100(feature_dir)
    if status != "implemented" and not from_implementing_at_100:
        print(
            f"[companion] {target} is at status={status!r} with implement not "
            f"finished; refusing to mark complete (only a finished implement step, "
            f"or an implementing spec with every task checked, can be shipped).",
            file=sys.stderr,
        )
        return None

    # Fold any still-pending appended finishes into the json before the GC below
    # removes the events log — a straggler line appended after step-close would
    # otherwise be dropped. Idempotent and quiet (internal prerequisite); re-read
    # so the folded entries are in scope. A fold resets currentStep to implement, so the step that was current comes back.
    step_before = ctx.get("currentStep")
    materialize_log(feature_dir, by, quiet=True)
    ctx = read_ctx(target)
    if step_before:
        ctx["currentStep"] = step_before

    log = canonical_log(ctx)
    fill_required(ctx, feature_dir, branch)
    ctx.setdefault("currentStep", "implement")
    # Promoting straight from implementing@100%: close the implement step first so the canonical `implemented` state exists before `completed`.
    if from_implementing_at_100:
        append_complete(log, "implement", by=by, at=_now_iso())
    elif _has_step_start(log, "implement") and not _latest_run_ended(log, "implement"):
        # Nobody closed this run, so it ends where its work did: at the last task.
        ends = [e["at"] for e in log if isinstance(e, dict) and e.get("step") == "implement" and isinstance(e.get("at"), str)]
        log.append({"step": "implement", "substep": None, "kind": "complete", "by": by, "at": max(ends, default=_now_iso())})
    ctx["status"] = "completed"
    # Nothing is in flight in a finished spec; the task steps leave the last finished id here.
    ctx["currentTask"] = None
    if str(ctx.get("last_action") or "").startswith(HAND_CHECK_WAITS):
        ctx.pop("last_action")
    concerns = ctx.get("concerns")
    solved = [c for c in concerns if isinstance(c, dict) and c.get("resolved")] if isinstance(concerns, list) else []
    if not _has_entries(ctx.get("verified")) and (not concerns or concerns == solved):
        # Added to the record this function is about to publish, so the status and its caveat land in one write.
        ctx["concerns"] = [*solved, {"note": UNVERIFIED_NOTE, "step": "implement"}]
        print(
            f"[companion] Warning: {target} completed with nothing verified and no "
            f'concern explaining why; recorded "{UNVERIFIED_NOTE}".',
            file=sys.stderr,
        )
    commit_log(ctx, log)
    atomic_write(target, ctx)
    _gc_events_log(feature_dir)
    return target


def _main() -> int:
    parser = argparse.ArgumentParser(description="Write/update a feature's .spec-context.json")
    parser.add_argument("--step", default="specify")
    # No default: a caller that does not name a status does not want one changed.
    parser.add_argument("--status", default=None, choices=["draft", *STATUS_ORDER])
    parser.add_argument("--by", default="extension")
    parser.add_argument("--kind", default="start", choices=["start", "complete"])
    parser.add_argument(
        "--at", default=None, metavar="ISO8601",
        help="Timestamp for a step START read from a real clock before the feature "
             "directory existed (the GUI's dispatch time, or the clock stock specify "
             "notes as its first action). Refused for anything else: a hand-chosen clock on a "
             "finish is the batched-timestamp defect the doctor exists to catch.")
    parser.add_argument(
        "--substep", default=None,
        help="Tag the step-level start/complete with a substep (e.g. 'fast-path' "
             "to fold plan/tasks into the specify run).",
    )
    parser.add_argument("--feature-dir", default=None)
    parser.add_argument(
        "--tasks-file", default=None,
        help="Per-task journaling: append a transition per completed marker in this tasks.md.",
    )
    parser.add_argument(
        "--task", default=None,
        help="Per-task finish (finish-only): append one complete event for this task id.",
    )
    parser.add_argument(
        "--append", action="store_true",
        help="With --task: append the finish to .spec-context.events.jsonl (no read of "
             ".spec-context.json) so parallel workers never contend. Fold later with --materialize.",
    )
    parser.add_argument(
        "--materialize", action="store_true",
        help="Fold every appended .spec-context.events.jsonl task line into .spec-context.json "
             "in one write (idempotent). Run after each batch and at step close.",
    )
    parser.add_argument(
        "--mark-complete", action="store_true",
        help="Promote a finished spec to the terminal status 'completed' "
             "(the only sanctioned writer of completed; keeps currentStep=implement).",
    )
    parser.add_argument(
        "--finish", action="store_true",
        help="Append a pure timing finish for --step (and optional --substep) to history "
             "without touching status/currentStep — the AI's self-close for clarify/analyze "
             "and the plan/tasks substeps (hook-less stock runs also self-close plan/tasks). "
             "Replaces hand-authored JSON edits.",
    )
    parser.add_argument(
        "--advance", action="store_true",
        help="Finish --step AND flip status to that step's canonical completed-status "
             "(specify->specified, plan->planned, tasks->ready-to-implement, "
             "implement->implemented) in one atomic write. No start entry; idempotent. "
             "clarify/analyze record only the finish (no status change).",
    )
    parser.add_argument(
        "--part", action="store_true",
        help="With --step implement --advance: the run built one part, so while tasks are open "
             "its clock stops and the spec stays at implementing.",
    )
    parser.add_argument(
        "--hook", default=None, choices=["start", "finish"],
        help="A lifecycle hook's one call: the boundary of --step, with the status this "
             "writer picks. A specify start waits outside the project for its folder.",
    )
    parser.add_argument(
        "--bug", default=None, metavar="SLUG",
        help="With --hook and --step assess|fix|test: record a spec-kit bug stage in "
             ".specify/bugs/<SLUG>/.spec-context.json. Always exits 0.",
    )
    parser.add_argument(
        "--event", default=None, choices=["user_prompt_submit", "stop"],
        help="A spec-kit runtime event handler: reads the agent's payload on stdin, records "
             "the boundary it stands for, prints nothing and always exits 0.",
    )
    parser.add_argument(
        "--fold", default=None, metavar="plan,tasks",
        help="A simple spec's fast path: record plan start, plan complete, tasks start and "
             "tasks complete (ready-to-implement) in order, in one write; `plan` folds plan alone. "
             "Idempotent.",
    )
    parser.add_argument(
        "--did", default=None,
        help="With --task: a one-line summary of what the task did, written to "
             "task_summaries.<id>.did (the Activity panel's Tasks card).",
    )
    parser.add_argument(
        "--files", default=None,
        help="With --task: comma-separated files the task touched, written to "
             "task_summaries.<id>.files.",
    )
    parser.add_argument(
        "--set", dest="set_pairs", action="append", default=None, metavar="KEY=VALUE",
        help="Merge a top-level key=value onto .spec-context.json (e.g. --set unattended=true). "
             "Repeatable. Lifecycle keys (history/status/currentStep) are refused.",
    )
    parser.add_argument(
        "--decision", dest="decisions", action="append", default=None, metavar="JSON|TEXT",
        help="Append a decision to decisions[], stamped with who answered (by, default "
             "agent) and when (at). JSON object with a 'decision' key (plus why/rejected/id/by/at), "
             "or bare text. A new answer under a stored id reopens it and keeps the old one in "
             "earlier[]; without an id, de-duped on the text. Repeatable.",
    )
    parser.add_argument(
        "--request", dest="request", default=None, metavar="PATH|-",
        help="Store the request the run started from, word for word, read from PATH or stdin "
             "(-). Written once: a stored request is never replaced.",
    )
    parser.add_argument(
        "--verified", dest="verified", action="append", default=None, metavar="JSON|TEXT",
        help="Append a verification to verified[] (de-duped on 'what'). "
             "JSON object with a 'what' key (plus result/command/warnings), or bare text. Repeatable.",
    )
    parser.add_argument(
        "--verify-run", dest="verify_runs", action="append", default=None, metavar="WHAT::COMMAND",
        help="Run COMMAND and record what actually happened as a verification — exit code and "
             "duration, not a sentence. Prefer this over --verified wherever the check is "
             "something that can be run. Repeatable.",
    )
    parser.add_argument(
        "--concern", dest="concerns", action="append", default=None, metavar="JSON|TEXT",
        help="Append a concern to concerns[] (de-duped on 'note'). "
             "JSON object with a 'note' key (plus step/kind), or bare text. Repeatable.",
    )
    parser.add_argument(
        "--resolve-concern", dest="resolved_concerns", nargs=2, action="append", default=None, metavar=("NOTE", "HOW"),
        help="Close a recorded concern with how it was solved. NOTE is its text, or enough of its "
             "start to name one. Recording the concern again opens it. Repeatable.",
    )
    parser.add_argument(
        "--amend", dest="amendments", action="append", default=None, metavar="JSON|TEXT",
        help="Append an amendment to amendments[] (never de-duped). JSON object with a 'what' key "
             "(plus why/by/replanned), or bare text. Never moves status. Repeatable.",
    )
    parser.add_argument(
        "--expectation", dest="expectations", action="append", default=None, metavar="TEXT",
        help="Append an out-of-scope/non-goal string to expectations[] (de-duped). Repeatable.",
    )
    parser.add_argument(
        "--context", dest="context_entries", action="append", default=None, metavar="TEXT",
        help="Append a context entry to context[] — what the run worked from (a loaded "
             "investigated area, a constraint). De-duped. Repeatable.",
    )
    parser.add_argument(
        "--coverage-req", dest="coverage_req", default=None, metavar="REQ_ID",
        help="Upsert coverage.<REQ_ID> with --tasks and/or --tests (non-destructive merge: "
             "only a supplied list replaces its slot).",
    )
    parser.add_argument(
        "--tests", dest="coverage_tests", default=None,
        help="With --coverage-req: comma-separated test refs covering the requirement.",
    )
    parser.add_argument(
        "--tasks", dest="coverage_tasks", default=None,
        help="With --coverage-req: comma-separated task ids covering the requirement.",
    )
    parser.add_argument(
        "--title", dest="coverage_title", default=None,
        help="With --coverage-req: the requirement's one-line text, so requirements "
             "are captured as readable content, not just ids.",
    )
    parser.add_argument(
        "--assumes", dest="assumes", nargs=2, default=None, metavar=("REQ_ID", "TEXT"),
        help="Record what a requirement relies on without a test (a library, the clock, "
             "the database) on coverage.<REQ_ID>. Replaces an earlier assumption; keeps "
             "its title, tasks and tests.",
    )
    parser.add_argument(
        "--risk", dest="risk", action="store_true",
        help="Compute the change's risk tier (low, normal, high) from the files it touches and "
             "record it with the reasons; a standing raise above it is kept.",
    )
    parser.add_argument(
        "--risk-raise", dest="risk_raise", nargs=2, default=None, metavar=("TIER", "REASON"),
        help="Raise the risk tier with a reason. A lower or equal tier, or no reason, is refused.",
    )
    parser.add_argument(
        "--mutation-report", dest="mutation_report", default=None, metavar="PATH",
        help="Read a Stryker JSON report or a mutmut cicd-stats summary: record the caught count "
             "under Verified and, for Stryker, mark requirements whose tests caught nothing as weak.",
    )
    parser.add_argument(
        "--step-summary", dest="step_summary", default=None, metavar="JSON|TEXT",
        help="Upsert step_summaries.<--step> from a JSON object with a 'summary' key "
             "(plus key_finding/risks) or bare text.",
    )
    parser.add_argument(
        "--batch", dest="batch", default=None, metavar="JSON",
        help="Apply the whole end-of-step capture volley in one call — a JSON object with "
             "any of verified/decisions/concerns/amendments/expectations/context/coverage (with tasks/tests/"
             "title/assumes)/requirements_check/least_sure/step_summary/"
             "last_action, written through the same additive writers. Collapses the volley "
             "to one invocation; each writer still performs its own atomic write. Every list "
             "de-dupes except amendments, which appends on each run.",
    )
    parser.add_argument(
        "--close-task", dest="close_task", default=None, metavar="TaskID",
        help="Append this task's finish AND fold it, in one call. For the MAIN agent only — "
             "a fanned-out worker must still use --task <id> --append alone, because folding "
             "writes the shared record and two folders race.",
    )
    parser.add_argument(
        "--classification", dest="classification", default=None, metavar="JSON",
        help="Store the size classification object {projectedFiles, projectedTasks, "
             "scopeSignal, verdict}; verdict (simple|normal|oversized) is required.",
    )
    parser.add_argument(
        "--hook-outcome", dest="hook_outcomes", action="append", default=None,
        metavar="STEP/WHEN/ANCHOR/INDEX/TYPE[:REF]=ran|skipped[: WHY]",
        help="Record whether a node hook ran, in hookRuns[]. Rides on any other call "
             "without changing what that call does. Repeatable.",
    )
    args = parser.parse_args()
    # `--batch -` reads the JSON from stdin, so a quoted heredoc carries apostrophes safely.
    if args.batch == "-":
        args.batch = "" if sys.stdin is None or sys.stdin.isatty() else sys.stdin.read()

    if args.bug is not None:
        return _bug_hook(args)
    if args.event:
        handled = _apply_event(args)
        if handled is not None:
            return handled
    elif args.hook:
        handled = _apply_hook(args)
        if handled is not None:
            return handled

    if args.fold is not None and args.fold not in ("plan,tasks", "plan"):
        msg = f"--fold takes 'plan,tasks' or 'plan'; got {args.fold!r}."
        print(f"[companion] {msg}", file=sys.stderr)
        _record_outcome(False, msg)
        return 2

    # Best-effort guard: a non-canonical step is a no-op, never a host failure.
    # Terminal state belongs in `status`, not `currentStep`. Skipped in task-sync
    # mode, which always operates on the implement step.
    capture_mode = bool(
        args.decisions or args.verified or args.verify_runs or args.concerns or args.resolved_concerns or args.amendments or args.expectations
        or args.coverage_req or args.assumes or args.risk or args.risk_raise or args.mutation_report or args.step_summary or args.classification or args.context_entries
        or args.batch or args.request
    )
    # `--feature-dir` if it was given; the resolved one is not bound until later,
    # and a project's own steps are discoverable from either.
    steps_here = known_steps(args.feature_dir)
    # A hook record usually rides on a call the step makes anyway; alone, it is
    # the whole call and must not be read as a bare step start.
    hook_only = bool(args.hook_outcomes) and not (
        args.tasks_file or args.task or args.close_task or args.mark_complete or args.set_pairs
        or args.materialize or args.finish or args.advance or args.fold or capture_mode or args.hook
        or _has_flag(sys.argv, "--kind") or _has_flag(sys.argv, "--status"))
    if not hook_only and not args.tasks_file and not args.task and not args.close_task and not args.mark_complete and not args.set_pairs and not args.materialize and not args.finish and not args.advance and not args.fold and not capture_mode and (args.step == "done" or args.step not in steps_here):
        msg = (f"Skipping: '{args.step}' is not a step this project has "
               f"({', '.join(sorted(steps_here))}).")
        print(f"[companion] {msg}", file=sys.stderr)
        _record_outcome(False, msg)
        return 0

    root = _repo_root()

    # Task-sync mode: the `--tasks-file` parent is the authoritative spec dir.
    # The active-feature pointer (env / feature.json / branch) can name a LATER
    # spec while settling an earlier one, so trusting it here writes completion
    # into the wrong spec. When `--feature-dir` is also given and disagrees with
    # the tasks file's dir, refuse to write (surface the mismatch) rather than
    # silently picking one.
    if args.tasks_file:
        tf_dir = feature_dir_from_tasks_file(root, args.tasks_file)
        if args.feature_dir:
            explicit_dir = resolve_feature_dir(root, args.feature_dir)
            if explicit_dir is not None and explicit_dir.resolve() != tf_dir.resolve():
                msg = (f"--feature-dir ({explicit_dir}) and --tasks-file dir ({tf_dir}) "
                       f"disagree; refusing to write to avoid settling the wrong spec. "
                       f"Drop --feature-dir or point --tasks-file at its tasks.md.")
                print(f"[companion] {msg}", file=sys.stderr)
                _record_outcome(False, msg)
                return 0
        feature_dir: Path | None = tf_dir
    else:
        feature_dir = resolve_feature_dir(root, args.feature_dir)

    if feature_dir is None or not feature_dir.is_dir():
        msg = ("Could not resolve the active feature directory "
               "(checked --feature-dir, SPECIFY_FEATURE_DIRECTORY, SPECIFY_FEATURE, "
               ".specify/feature.json, git branch prefix). Skipping context write.")
        print(f"[companion] {msg}", file=sys.stderr)
        _record_outcome(False, msg)
        return 0  # best-effort: never fail the host command

    # A bare specify start or advance that the pointer (feature.json / branch)
    # resolved to a spec whose specify is already closed is aimed at the PREVIOUS
    # spec: the create command has not rewritten the pointer yet, or never will.
    # Silently absorbing it is what left a new spec stuck on `specifying` with its
    # close recorded nowhere. Name the flag that fixes it and fail loudly; an
    # explicit --feature-dir keeps every idempotent path exactly as it was.
    if not hook_only and _unscoped_specify_on_finished_spec(args, feature_dir, capture_mode):
        msg = (f"refusing: {feature_dir} already finished specify; this is the previous "
               f"spec. Pass --feature-dir <the new spec folder>.")
        print(f"[companion] {msg}", file=sys.stderr)
        _record_outcome(False, msg)
        return 2

    if args.hook_outcomes:
        records, bad = [], []
        for raw in args.hook_outcomes:
            try:
                records.append(parse_hook_outcome(raw))
            except ValueError as exc:
                bad.append(f"not recording hook outcome: {exc}")
        # A specify hook can fire before the new spec folder exists; alone and
        # pointer-resolved, a finished spec is the previous one, so its record would be misfiled.
        if (hook_only and _pointer_resolved(args) and any(r["step"] == "specify" for r in records)
                and _has_complete(canonical_log(read_ctx(feature_dir / ".spec-context.json")), "specify")):
            dropped = [r for r in records if r["step"] == "specify"]
            records = [r for r in records if r["step"] != "specify"]
            bad.append(f"not recording {len(dropped)} specify hook outcome(s): {feature_dir} already "
                       f"finished specify, so this is the previous spec. Pass --feature-dir <the new spec folder>.")
        for line in bad:
            print(f"[companion] {line}", file=sys.stderr)
        try:
            target = append_hook_runs(feature_dir, records)
        except Exception as exc:  # noqa: BLE001 - a record never fails the call it rides on
            target, bad = None, [*bad, f"skipped the hook record write: {exc}"]
            print(f"[companion] Warning: {bad[-1]}", file=sys.stderr)
        if target is not None:
            print(f"[companion] Recorded {len(records)} hook outcome(s) in {target}")
        if hook_only:
            _record_outcome(not bad, "; ".join(bad) or None)
            return 2 if bad and not records else 0

    # Caller-error validation for --classification (exit 2, per the capture contract):
    # a malformed classification is a bug in the emitting body, not a runtime miss.
    # Validated before anything is written so a bad value records nothing at all.
    if args.classification:
        try:
            _parsed_classification(args.classification)
        except ValueError as exc:
            print(f"[companion] {exc}", file=sys.stderr)
            _record_outcome(False, str(exc))
            return 2

    # `--kind` defaults to "start", so gating on it alone let every lifecycle
    # flag past: --advance --at wrote nothing but exited 0.
    _lifecycle_other = bool(args.advance or args.finish or args.fold or args.materialize
                            or args.mark_complete or args.tasks_file or args.task
                            or args.close_task)
    if args.at and (args.kind != "start" or _lifecycle_other):
        msg = "--at applies only to a step start; every other boundary is stamped live."
        print(f"[companion] {msg}", file=sys.stderr)
        _record_outcome(False, msg)
        return 2
    if args.at:
        # An unparseable or tz-naive stamp is worse than no stamp: the doctor
        # reads None for it and the step's duration disappears.
        stamp = _utc_stamp(args.at)
        if stamp is None:
            msg = (f"--at must be an ISO-8601 UTC stamp (e.g. 2026-09-06T10:00:00Z); "
                   f"got {args.at!r}.")
            print(f"[companion] {msg}", file=sys.stderr)
            _record_outcome(False, msg)
            return 2
        args.at = stamp

    if args.batch:
        try:
            _parsed_batch(args.batch)
        except ValueError as exc:
            print(f"[companion] {exc}", file=sys.stderr)
            _record_outcome(False, str(exc))
            return 2

    # Capture flags are additive: every one given in a single call takes effect.
    # A ladder here recorded the first and dropped the rest, exit 0, with the
    # caller told only about the one that landed.
    captured: list[str] = []
    #: Writers that declined, with the reason each gave. Kept apart from
    #: `captured` so a decline can never be counted as a write.
    declined: list[str] = []
    try:
        if args.classification:
            target = set_classification(feature_dir, args.classification)
            captured.append(f"[companion] Recorded classification in {target}")
        if args.set_pairs:
            target = set_fields(feature_dir, args.set_pairs)
            captured.append(f"[companion] Set {', '.join(args.set_pairs)} in {target}")
        if args.batch:
            target, landed = apply_batch(feature_dir, args.batch, args.step)
            if target is not None:
                captured.append(f"[companion] Batched capture ({'; '.join(landed)}) in {target}")
        if args.request:
            try:
                if args.request == "-":
                    text = "" if sys.stdin is None or sys.stdin.isatty() else sys.stdin.read()
                else:
                    text = Path(args.request).read_text(encoding="utf-8")
            except (OSError, UnicodeDecodeError) as exc:
                text = None
                declined.append(f"the request was not stored: {exc}")
            if text is not None:
                target, wrote = set_request(feature_dir, text)
                if wrote:
                    captured.append(f"[companion] Stored the request in {target}")
                elif target is not None:
                    captured.append(f"[companion] Kept the request already stored in {target}")
                else:
                    declined.append("the request was not stored: it is blank")
        if args.decisions:
            target = append_decisions(feature_dir, args.decisions)
            captured.append(f"[companion] Recorded {len(args.decisions)} decision(s) in {target}")
        if args.verified:
            target = append_capture_entries(feature_dir, "verified", "what", args.verified)
            captured.append(f"[companion] Recorded {len(args.verified)} verification(s) in {target}")
        if args.verify_runs:
            target, skipped = append_verification_runs(feature_dir, args.verify_runs)
            for spec in skipped:
                captured.append(f"[companion] Skipped --verify-run {spec!r}: expected WHAT::COMMAND")
            if target:
                captured.append(
                    f"[companion] Ran and recorded {len(args.verify_runs) - len(skipped)} "
                    f"verification(s) in {target}")
        if args.concerns:
            target = append_capture_entries(feature_dir, "concerns", "note", args.concerns)
            captured.append(f"[companion] Recorded {len(args.concerns)} concern(s) in {target}")
        for note, how in args.resolved_concerns or []:
            try:
                target = resolve_concern(feature_dir, note, how)
                captured.append(f"[companion] Closed a concern in {target}")
            except ValueError as exc:
                declined.append(f"no concern was closed: {exc}")
        if args.amendments:
            target = append_amendments(feature_dir, args.amendments)
            if target:
                captured.append(f"[companion] Recorded {len(args.amendments)} amendment(s) in {target}")
        if args.expectations:
            target = append_string_list(feature_dir, "expectations", args.expectations)
            captured.append(f"[companion] Recorded {len(args.expectations)} expectation(s) in {target}")
        if args.context_entries:
            target = append_string_list(feature_dir, "context", args.context_entries)
            captured.append(f"[companion] Recorded {len(args.context_entries)} context entr(y/ies) in {target}")
        if args.coverage_req:
            cov_tasks = (
                [t.strip() for t in args.coverage_tasks.split(",") if t.strip()]
                if args.coverage_tasks else None
            )
            cov_tests = (
                [t.strip() for t in args.coverage_tests.split(",") if t.strip()]
                if args.coverage_tests else None
            )
            target = upsert_coverage(feature_dir, args.coverage_req, cov_tasks, cov_tests, args.coverage_title)
            if target is None:
                # NOT appended to `captured` — that list is what marks the call a
                # write, so a decline recorded there would report itself as success.
                declined.append(f"coverage for {args.coverage_req} was not written "
                                f"(no coverage entry could be resolved in {feature_dir})")
            else:
                captured.append(f"[companion] Upserted coverage for {args.coverage_req} in {target}")
        if args.mutation_report:
            try:
                target, report = apply_mutation_report(feature_dir, Path(args.mutation_report))
                weak = f"; weak: {', '.join(report['weak'])}" if report["weak"] else ""
                captured.append(f"[companion] Mutation check: {report['killed']} of {report['total']} caught{weak} in {target}")
            except (ValueError, OSError) as exc:
                declined.append(f"the mutation report was not read: {exc}")
        if args.risk:
            target, risk = set_risk(feature_dir)
            captured.append(f"[companion] Review depth: {risk['tier']} ({'; '.join(risk['reasons'])}) in {target}")
        if args.risk_raise:
            tier, reason = args.risk_raise
            target, refused = raise_risk(feature_dir, tier, reason)
            if target is None:
                declined.append(f"the risk tier was not raised: {refused}")
            else:
                captured.append(f"[companion] Raised the review depth to {tier.strip().lower()} in {target}")
        if args.assumes:
            req, text = args.assumes
            target = upsert_coverage(feature_dir, req, None, None, None, text)
            if target is None:
                declined.append(f"the assumption for {req.strip() or 'a blank requirement'} was not "
                                f"written: the requirement or the text is blank")
            else:
                captured.append(f"[companion] Recorded what {req.strip()} assumes in {target}")
        if args.step_summary:
            target = upsert_step_summary(feature_dir, args.step, args.step_summary)
            captured.append(f"[companion] Recorded {args.step} step summary in {target}")
    except Exception as exc:  # noqa: BLE001 - best-effort, swallow + report
        print(f"[companion] Warning: skipped .spec-context.json write: {exc}", file=sys.stderr)
        _record_outcome(False, f"skipped .spec-context.json write: {exc}")
        return 0

    # `--set` writes a plain field: no history entry, no status change, so it
    # cannot conflict with a lifecycle flag. Letting the two ride together is what
    # stops every handoff, and the call that completes the spec, paying a second
    # round-trip just to pin `workflow=companion`. Every OTHER capture flag still
    # wins, because those do write history and then the ordering would matter.
    lifecycle = args.advance or args.finish or args.fold or args.mark_complete
    set_only = bool(args.set_pairs) and not (
        capture_mode
    )
    if lifecycle and set_only:
        for line in captured:
            print(line)
    elif captured or capture_mode or args.set_pairs:
        for line in captured:
            print(line)
        skipped = [
            name for name, given in (
                ("--tasks-file", args.tasks_file), ("--task", args.task),
                ("--close-task", args.close_task),
                ("--materialize", args.materialize), ("--mark-complete", args.mark_complete),
                ("--finish", args.finish), ("--advance", args.advance), ("--fold", args.fold),
            ) if given
        ]
        if skipped:
            # Informational: the capture landed. The skipped lifecycle flag is
            # named so the caller can re-run it, but this call did its work.
            print(
                f"[companion] Warning: {', '.join(skipped)} not applied — a capture flag "
                f"in the same call takes precedence. Run it as a separate call.",
                file=sys.stderr,
            )
        refused = sorted(
            k for k in (str(p).split("=", 1)[0].strip() for p in (args.set_pairs or []))
            if k in PROTECTED_SET_KEYS
        )
        if refused:
            # Same wording the writer already printed, so the trace reason and the
            # stderr line a developer sees are the same sentence.
            _record_outcome(False, f"Refusing --set {', '.join(repr(k) for k in refused)} — "
                                   f"lifecycle keys are managed by the capture/mark-complete writers.")
        else:
            for line in declined:
                print(f"[companion] {line}", file=sys.stderr)
            if declined:
                # A call that wrote some of what was asked and silently dropped the
                # rest is the failure this reporting exists to surface. `ok` means
                # "everything asked for landed", so a partial call is not ok — and
                # the reason names both halves so the trace is actionable.
                landed = f"{len(captured)} write(s) landed; " if captured else ""
                _record_outcome(False, landed + "; ".join(declined))
            else:
                _record_outcome(bool(captured), "no capture flag produced a write")
        return 0

    # Lifecycle modes stay exclusive — these are alternative readings of one
    # invocation, not composable writes.
    try:
        if args.tasks_file:
            tasks_md = Path(args.tasks_file)
            if not tasks_md.is_absolute():
                tasks_md = root / tasks_md
            # Task-sync operates on the implement step, so a caller that named no
            # status means "implemented" here rather than "leave it alone".
            final_status = args.status if args.status != parser.get_default("status") else "implemented"
            target = sync_tasks(feature_dir, tasks_md, final_status, args.by)
        elif args.mark_complete:
            target = mark_spec_complete(feature_dir, args.by)
        elif args.finish:
            target = journal_finish(feature_dir, args.step, args.by, args.substep)
        elif args.advance:
            target = journal_advance(feature_dir, args.step, args.by, part=args.part)
        elif args.fold:
            target = fold_plan_tasks(feature_dir, args.by, args.fold)
        elif args.materialize:
            target = materialize_log(feature_dir, args.by)
        elif args.close_task:
            files = (
                [f.strip() for f in args.files.split(",") if f.strip()]
                if args.files else None
            )
            target = close_task(feature_dir, args.close_task, args.by,
                                args.did.strip() if args.did else None, files)
        elif args.task:
            files = (
                [f.strip() for f in args.files.split(",") if f.strip()]
                if args.files else None
            )
            did = args.did.strip() if args.did else None
            if args.append:
                target = append_task_log(feature_dir, args.task, args.by, did, files)
            else:
                target = journal_task_finish(feature_dir, args.task, args.by, did, files)
        else:
            target = update_context(feature_dir, args.step, args.status, args.by, args.kind, args.substep, args.at)
    except Exception as exc:  # noqa: BLE001 - best-effort, swallow + report
        print(f"[companion] Warning: skipped .spec-context.json write: {exc}", file=sys.stderr)
        _record_outcome(False, f"skipped .spec-context.json write: {exc}")
        return 0

    # `target is not None` is the writers' shared success signal, including for
    # --tasks-file, which reports itself on stderr and is deliberately excluded
    # from the stdout block below. A writer that declines returns None without
    # raising, so the reason it printed must be carried into the trace — a
    # recorded failure whose cause is only on the terminal cannot be diagnosed
    # from the trace file afterwards, which is the trace file's whole job.
    _record_outcome(target is not None, _DECLINED)

    closes_plan = bool(args.fold) or (args.step == "plan" and not args.substep and (
        args.finish or args.advance
        or not (args.mark_complete or args.materialize or args.close_task or args.task or args.tasks_file)
        and args.kind == "complete"))
    if target is not None and closes_plan:
        try:
            record_plan_check(feature_dir)
        except Exception as exc:  # noqa: BLE001 - the close already landed
            print(f"[companion] Warning: skipped the plan blocks check: {exc}", file=sys.stderr)

    if target is not None and args.hook == "start" and args.step == "converge":
        # History keeps only the first converge start, so each run's own window is kept beside it.
        try:
            set_fields(feature_dir, [f"convergeStartedAt={_now_iso()}"])
            _record_converge_start(feature_dir, args.by)
        except Exception as exc:  # noqa: BLE001 - the converge start already landed
            print(f"[companion] Warning: skipped noting this converge run's start: {exc}", file=sys.stderr)
    # A model that closes converge itself (--advance, --finish, a complete) must complete the spec too,
    # or a run whose after-converge hook never fires is stranded at `implemented`.
    closes_converge = args.step == "converge" and not args.substep and (
        args.hook == "finish" or args.advance or args.finish
        or (args.kind == "complete" and not (args.task or args.close_task or args.tasks_file)))
    if target is not None and args.advance and args.step == "implement" and not args.substep:
        try:
            _complete_after_clean_check(feature_dir, args.by)
        except Exception as exc:  # noqa: BLE001 - the implement close already landed
            print(f"[companion] Warning: skipped completing after the requirements check: {exc}", file=sys.stderr)
    if target is not None and closes_converge:
        try:
            _after_converge(feature_dir, args.by)
        except Exception as exc:  # noqa: BLE001 - the converge close already landed
            print(f"[companion] Warning: skipped completing after converge: {exc}", file=sys.stderr)

    if target is not None and not args.tasks_file:
        if args.mark_complete:
            print(f"[companion] Marked {target} complete (status=completed, by={args.by})")
        elif args.finish:
            _label = f"{args.step}{('/' + args.substep) if args.substep else ''}"
            print(f"[companion] Journaled {_label} finish in {target} (by={args.by})")
        elif args.advance:
            print(f"[companion] Advanced {args.step} in {target} (by={args.by})")
        elif args.fold:
            print(f"[companion] Folded {args.fold} in {target} (by={args.by})")
            print(skipped_line(read_ctx(target), args.fold))
        elif args.materialize:
            print(f"[companion] Materialized append-log into {target}")
        elif args.close_task:
            print(f"[companion] Closed task {args.close_task} in {target} (by={args.by})")
            _print_phase_hint(feature_dir, args.close_task)
        elif args.task and args.append:
            print(f"[companion] Appended finish for task {args.task} to {target} (by={args.by})")
        elif args.task:
            print(f"[companion] Journaled finish for task {args.task} in {target} (by={args.by})")
        else:
            _shown = args.status if args.status is not None else "unchanged"
            try:
                _shown = json.loads(target.read_text(encoding="utf-8")).get("status") or _shown
            except (OSError, ValueError, AttributeError):
                pass
            if args.step in SIDE_STEPS:
                print(f"[companion] Recorded the {args.step} {'start' if args.kind == 'start' else 'finish'} in {target} (by={args.by})")
                return 0
            print(f"[companion] Updated {target} (currentStep={args.step}, status={_shown}, kind={args.kind}, by={args.by})")
    return 0


# --------------------------------------------------------------------------- #
# Self-trace
#
# Every path through _main() returns 0 — that contract is what keeps a capture
# defect from halting a user's pipeline, and it is also why capture failures are
# invisible today. Wrapping the funnel is the only placement that catches the
# early returns (unresolvable spec, refused lifecycle key, --feature-dir /
# --tasks-file mismatch), which are exactly the failures that vanish. The reason
# recorded is the message the script already prints, verbatim.
# --------------------------------------------------------------------------- #

_OP_FLAGS = (
    ("--mark-complete", "mark-complete"),
    ("--materialize", "materialize"),
    ("--tasks-file", "tasks-sync"),
    ("--finish", "finish"),
    ("--advance", "advance"),
    ("--fold", "fold"),
    ("--hook", "hook"),
    ("--event", "event"),
    ("--hook-outcome", "hook-outcome"),
)

_CAPTURE_FLAGS = (
    "--batch",
    "--decision", "--verified", "--concern", "--resolve-concern", "--amend", "--expectation", "--context",
    "--coverage-req", "--step-summary", "--classification",
    "--request", "--assumes", "--risk", "--risk-raise", "--mutation-report",
)

_OP_FILE = {
    "task-append": ".spec-context.events.jsonl",
    "tasks-sync": ".spec-context.json",
}


def _has_flag(argv: list, flag: str) -> bool:
    """True for `--flag`, `--flag value`, or `--flag=value` — all forms argparse takes."""
    return any(a == flag or a.startswith(flag + "=") for a in argv)


def _classify_op(argv: list) -> str:
    if _has_flag(argv, "--close-task"):
        return "task-close"
    if _has_flag(argv, "--task"):
        return "task-append" if _has_flag(argv, "--append") else "task-journal"
    # Capture before lifecycle: when both are present the capture is what runs and
    # the lifecycle flag is skipped, so filing it under the lifecycle flag would
    # name the half that did nothing.
    if any(_has_flag(argv, f) for f in _CAPTURE_FLAGS):
        return "capture"
    if _has_flag(argv, "--set"):
        return "set"
    if _flag_value(argv, "--hook") == "finish" and _flag_value(argv, "--step") == "converge":
        return "converge-finish"
    for flag, op in _OP_FLAGS:
        if _has_flag(argv, flag):
            return op
    if _has_flag(argv, "--step") or _has_flag(argv, "--kind"):
        return "lifecycle"
    return "unknown"


def _flag_value(argv: list, flag: str):
    """The value of `--flag value` or `--flag=value`.

    Missing the `=` form sent the trace line to whatever spec the ambient pointers
    named while the write went somewhere else entirely.
    """
    for i, a in enumerate(argv):
        if a == flag:
            return argv[i + 1] if i + 1 < len(argv) else None
        if a.startswith(flag + "="):
            return a.split("=", 1)[1]
    return None


class _Tee:
    """Pass writes through to the real stream while keeping a copy."""

    def __init__(self, real, buf):
        self._real, self._buf = real, buf

    def write(self, s):
        self._buf.write(s)
        return self._real.write(s)

    def flush(self):
        self._real.flush()

    def __getattr__(self, name):
        return getattr(self._real, name)


# What a call did is recorded by the call itself, not inferred from what it
# printed. Text inference got this wrong three separate ways: a `--tasks-file`
# sync reports success on stderr, an informational `Warning:` on a successful
# call is not a decline, and a refused append that prints neither reads as
# whichever branch the heuristic happened to take.
_OUTCOME: dict = {}
#: Stand-in recorded when a writer declines by returning None. The real cause is
#: whatever it printed, which is only readable after main() stops teeing output —
#: _trace_call swaps this for that line so the trace carries the cause, not a
#: pointer to a terminal nobody kept.
_DECLINED = "\x00declined"


def _record_outcome(ok: bool, reason: str | None = None) -> None:
    """Called from _main at each exit point. Last call wins."""
    _OUTCOME.clear()
    _OUTCOME.update(ok=bool(ok), reason=None if ok else reason)


def _companion_lines(text: str) -> list:
    return [line.strip()[len("[companion]"):].strip()
            for line in text.splitlines() if line.strip().startswith("[companion]")]


def _first_companion_line(text: str) -> str | None:
    lines = _companion_lines(text)
    return lines[0] if lines else None


def _last_companion_line(text: str) -> str | None:
    """The most recent `[companion]` line — for a decline, the complaint itself."""
    lines = _companion_lines(text)
    return lines[-1] if lines else None


def _print_phase_hint(feature_dir: Path, closed: str) -> None:
    """After a close, say which phase to close next, so the next close is one copied line away."""
    tasks_md = feature_dir / "tasks.md"
    ids = [t.strip() for t in closed.split(",") if t.strip()]
    spanned = phases_spanned(tasks_md, ids)
    if spanned > 1:
        print(f"[companion] That call closed {spanned} phases at once, so they share one time. "
              "Close each phase the moment its last task is done.")
    upcoming = next_open_phase(tasks_md)
    if upcoming:
        print(f"[companion] Next phase: {', '.join(upcoming)}. When its last task is done, close it: "
              f"--close-task {','.join(upcoming)}")


def main() -> int:
    """Record this invocation, then behave exactly as the unwrapped command did."""
    import io
    import time

    # This process mutates the record, so its read and its publish must be one
    # turn against other writers. Readers never enable this and are never blocked.
    try:
        from spec_context import enable_write_lock

        enable_write_lock()
    except ImportError:
        pass

    argv = list(sys.argv[1:])
    started = time.monotonic()
    out_buf, err_buf = io.StringIO(), io.StringIO()
    real_out, real_err = sys.stdout, sys.stderr
    global _EVENT_NOOP
    _EVENT_NOOP = False
    event = _has_flag(argv, "--event")
    hook = event or _has_flag(argv, "--hook")
    # Asking for the usage records nothing, so it leaves no trace line in whichever spec is active.
    help_only = any(a in ("-h", "--help") for a in argv)
    # An event handler's stdout reaches the model and its stderr the person, so it keeps both to the trace.
    sys.stdout, sys.stderr = ((out_buf, err_buf) if event
                              else (_Tee(real_out, out_buf), _Tee(real_err, err_buf)))
    try:
        code = _main()
    except SystemExit as exc:
        if not hook:
            raise
        code = exc.code if isinstance(exc.code, int) else 2
    except Exception as exc:  # noqa: BLE001 - only a hook call reaches here quietly
        if not hook:
            raise
        print(f"[companion] Warning: the hook could not record its step: {exc}", file=sys.stderr)
        code = 1
    finally:
        sys.stdout, sys.stderr = real_out, real_err
        if not _EVENT_NOOP and not help_only and not _has_flag(argv, "--bug"):
            _trace_call(argv, out_buf.getvalue(), err_buf.getvalue(),
                        int((time.monotonic() - started) * 1000))
    # A lifecycle hook is bookkeeping: it never fails the spec-kit command that fired it.
    return 0 if hook else code


def _trace_call(argv: list, out: str, err: str, ms: int) -> None:
    try:
        import run_trace

        op = _classify_op(argv)
        if _OUTCOME:
            ok, reason = _OUTCOME["ok"], _OUTCOME["reason"]
            if reason == _DECLINED:
                reason = (_last_companion_line(err) or _last_companion_line(out)
                          or f"the {op} writer declined to write and printed no reason")
        else:
            # _main died before recording anything — the crash itself is the outcome.
            ok, reason = False, _first_companion_line(err) or "the writer exited without recording an outcome"

        root = _repo_root()
        feature_dir = None
        try:
            # main() already printed any pointer complaint on the tee'd stream;
            # this second resolve is bookkeeping, so it must stay quiet.
            try:
                from spec_context import quiet_pointer_complaints
            except ImportError:
                quiet_pointer_complaints = None
            if quiet_pointer_complaints:
                quiet_pointer_complaints(True)
            try:
                resolved = resolve_feature_dir(root, _flag_value(argv, "--feature-dir"))
            finally:
                if quiet_pointer_complaints:
                    quiet_pointer_complaints(False)
            # resolve_feature_dir can name a directory that does not exist; a trace
            # line has nowhere to land there, so it falls through to unattributed.
            if resolved is not None and resolved.is_dir():
                feature_dir = resolved
        except Exception:  # noqa: BLE001
            feature_dir = None

        files, size = [], 0
        if ok and feature_dir is not None:
            name = _OP_FILE.get(op, ".spec-context.json")
            target = Path(feature_dir) / name
            if target.is_file():
                files = [name]
                # The record's size after the write, not the bytes this call added —
                # there is no cheap way to know the delta, and the per-file rewrite
                # COUNT is what actually makes churn visible. Named accordingly so
                # nobody reads it as a volume-of-work figure.
                size = target.stat().st_size

        spec = None
        if feature_dir is not None:
            try:
                spec = str(feature_dir.relative_to(root))
            except ValueError:
                spec = str(feature_dir)

        run_trace.record(
            "write-context", op, ok, ms=ms, feature_dir=feature_dir,
            reason=reason, spec=spec, files=files, written=size,
            read=sum(len(a) for a in argv),
        )
    except Exception:  # noqa: BLE001 — tracing never breaks the call it observes
        pass


if __name__ == "__main__":
    from spec_context import utf8_streams

    utf8_streams()
    sys.exit(main())
