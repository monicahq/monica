#!/usr/bin/env python3
"""The doctor's record-derived checks.

Everything here reads `.spec-context.json` and the spec's own documents, so it
works on a spec created long before run tracing existed — which is the point:
the specs causing pain today are the ones already on disk.

Each check returns `(CheckStatus, [Finding, …])`. A check that cannot look
returns a skip with its reason instead of an empty finding list, because "found
nothing" and "could not look" must never print the same way. Stdlib only.
"""

from __future__ import annotations

import json
import re
import sys
from datetime import datetime, timedelta, timezone
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))

from companion_config import CONFIG_REL, load_config  # noqa: E402
from doctor import (  # noqa: E402
    CheckStatus,
    Finding,
    log_entries,
    parse_time,
    plural,
    run_window,
)
from spec_context import (  # noqa: E402
    BUILT_TEMPLATES_REL,
    STEP_COMPLETED_STATUS,
    STEP_TEMPLATES,
    SIDE_STEPS,
    STEP_ORDER,
    _entry_kind,
    feature_spec_path,
    _is_per_task,
    _is_step_level,
)
from task_sync import parse_task_markers, phases_spanned  # noqa: E402
#: Steps whose boundaries the extension stamps; an `ai` complete there is an
#: anomaly, because it lands first and permanently blocks the hook's close.
EXTENSION_STEPS = {"specify", "plan", "tasks", "implement", "converge"}

#: Task finishes packed tighter than this are journaling recorded in one burst,
#: not work that genuinely took that long.
BURST_WINDOW_SECONDS = 5.0
BURST_MIN_TASKS = 3

#: How long a step may sit open before an unfinished start stops reading as "still
#: running" and starts reading as "never finished". The doctor cannot see whether a
#: process is alive, so time since the start is the only honest signal — and the
#: symptom this check exists for is a step that has been open for days.
IN_FLIGHT_GRACE_SECONDS = 30 * 60

#: Floor for the cadence-derived grace, and the multiple of a step's own longest
#: observed gap it may exceed before an open start reads as abandoned. A flat
#: 30-minute grace let a step sit open for 8m33s — with the next step unreachable
#: and the viewer still saying "creating tasks" — and reported `clean`, because
#: 8m33s is under 30 minutes. A step that has been recording boundaries every
#: ~70 seconds and then goes quiet for eight minutes is the signal; its own
#: cadence is the only honest yardstick for that, not a constant.
CADENCE_GRACE_FLOOR_SECONDS = 5 * 60
CADENCE_GRACE_MULTIPLE = 4


def _no_record(check: str, feature_dir: Path, ctx: dict) -> CheckStatus | None:
    """The shared "there is nothing to read" skip."""
    path = feature_dir / ".spec-context.json"
    if not path.is_file():
        return CheckStatus(check, "skipped", "no .spec-context.json — nothing recorded for this spec")
    if not ctx:
        return CheckStatus(check, "skipped", f"{path.name} is unreadable or not an object")
    if not log_entries(ctx):
        return CheckStatus(check, "skipped", "history[] is empty — nothing to check")
    return None


def _step_activity(log: list, step: str) -> list:
    """Every timestamp this step recorded, in order — its start, substeps and tasks."""
    out = []
    for e in log:
        if e.get("step") != step:
            continue
        ts = parse_time(e.get("at"))
        if ts is not None:
            out.append(ts)
    return sorted(out)


def _cadence_grace(log: list, step: str) -> tuple:
    """How long this step may sit quiet, judged by how often it was recording.

    Returns (grace_seconds, last_activity). A step with fewer than two recorded
    boundaries has no cadence to reason from, so it keeps the flat grace.
    """
    stamps = _step_activity(log, step)
    if len(stamps) < 2:
        return IN_FLIGHT_GRACE_SECONDS, (stamps[-1] if stamps else None)
    longest = max((b - a).total_seconds() for a, b in zip(stamps, stamps[1:]))
    grace = max(CADENCE_GRACE_FLOOR_SECONDS, longest * CADENCE_GRACE_MULTIPLE)
    return min(grace, IN_FLIGHT_GRACE_SECONDS), stamps[-1]


def _thin_boundary_steps(ctx: dict) -> list:
    """Steps whose recorded substep count is far below what the run's other steps managed.

    A step that logs one boundary for fifteen minutes is not measured, it is
    labelled. Comparing against the run's own other steps avoids hardcoding how
    many boundaries a step "should" have, which varies by command and by recipe.
    """
    counts = {}
    for e in log_entries(ctx):
        step, sub = e.get("step"), e.get("substep")
        if not isinstance(step, str) or step in SIDE_STEPS:
            continue
        counts.setdefault(step, set())
        if isinstance(sub, str) and sub:
            counts[step].add(sub)
    sizes = {k: len(v) for k, v in counts.items()}
    others = [n for n in sizes.values() if n > 0]
    if len(others) < 3:
        return []
    others.sort()
    median = others[len(others) // 2]
    if median < 2:
        return []
    return sorted(
        (step, n, median) for step, n in sizes.items()
        if n < median / 2 and n < median - 1
    )


def _dangling_steps(ctx: dict, now: datetime | None = None) -> list:
    """Step-level starts with no matching complete.

    The run's own current step is given a grace period — it may genuinely still
    be running. That grace is derived from the step's own recorded cadence rather
    than a flat constant, so a step that was journaling every minute and has been
    silent for eight is named instead of being read as in-flight. Past the grace,
    an open start is the symptom: a step that started and never finished, which is
    what leaves a spec stuck.
    """
    log = log_entries(ctx)
    current = ctx.get("currentStep")
    status = ctx.get("status")
    now = now or datetime.now(timezone.utc)
    started, completed = {}, set()
    for e in log:
        step = e.get("step")
        if not isinstance(step, str) or not _is_step_level(e):
            continue
        if _entry_kind(e) == "start":
            if step in SIDE_STEPS:  # each run stands alone, so only the latest can be open
                started[step] = e.get("at")
                completed.discard(step)
            started.setdefault(step, e.get("at"))
        else:
            completed.add(step)
    out = []
    for step, at in started.items():
        if step in completed:
            continue
        if step in SIDE_STEPS and (ts := parse_time(at)) and (now - ts).total_seconds() < IN_FLIGHT_GRACE_SECONDS:
            continue
        # A build's checks and converge both run at `implemented`, so only a closed spec ends their grace.
        settled = status in ("completed", "archived") or (status == "implemented" and step not in ("implement", "converge"))
        if step == current and not settled:
            grace, last = _cadence_grace(log, step)
            ts = last or parse_time(at)
            if ts is None or (now - ts).total_seconds() < grace:
                continue  # still plausibly running, by this step's own cadence
        out.append((step, at))
    return sorted(out, key=lambda p: STEP_ORDER.get(p[0], 99))


def _journaled_task_ids(ctx: dict) -> set:
    return {
        e["task"] for e in log_entries(ctx)
        if _is_per_task(e) and isinstance(e.get("task"), str) and _entry_kind(e) == "complete"
    }


def _agent_task_finish_times(ctx: dict) -> list:
    # The extension's end-of-step sync writes every finish in one call, by design.
    out = []
    for e in log_entries(ctx):
        if _is_per_task(e) and _entry_kind(e) == "complete" and e.get("by") == "ai":
            ts = parse_time(e.get("at"))
            if ts is not None:
                out.append((e.get("task"), ts))
    return sorted(out, key=lambda p: p[1])


def _attribution_anomalies(ctx: dict, tasks_done: bool = False) -> list:
    out = []
    # A Companion run closes these itself: plan and tasks with --advance, implement at completion.
    companion = ctx.get("workflow") == "companion" or ctx.get("profile") == "turbo"
    # Implement only counts as self-closed once every task is checked; an earlier close is still wrong.
    self_closed = ({"plan", "tasks"} | ({"implement"} if tasks_done else set())) if companion else set()
    for e in log_entries(ctx):
        step, by = e.get("step"), e.get("by")
        if not isinstance(step, str) or _entry_kind(e) != "complete" or not _is_step_level(e):
            continue
        if step in EXTENSION_STEPS and by == "ai" and step not in self_closed:
            out.append((step, by, e.get("at"),
                        "the extension stamps this step's boundaries; an ai complete lands "
                        "first and permanently blocks the hook's close"))
    return out


def check_record(feature_dir: Path, ctx: dict, now: datetime | None = None) -> tuple:
    """Dangling steps, unjournaled tasks, burst journaling, attribution anomalies.

    `now` is injectable so a test can evaluate a fixture from a fixed vantage
    point — the in-flight grace period is relative to the moment of the check.
    """
    skip = _no_record("record", feature_dir, ctx)
    if skip is not None:
        return skip, []

    findings = []

    for step, at in _dangling_steps(ctx, now):
        findings.append(Finding(
            "record", "problem",
            f"Step `{step}` started and never finished",
            f"start at {at}, no matching complete in history[]",
            {"step": step, "start_at": at},
        ))

    for step, own, median in _thin_boundary_steps(ctx):
        findings.append(Finding(
            "record", "warning",
            f"Step `{step}` recorded {own} internal "
            f"{'boundary' if own == 1 else 'boundaries'} where its siblings recorded {median}",
            "the step's internal shape was never measured, so its span is a single number with "
            "nothing inside it — anchor its boundaries, or read the per-task journal instead",
            {"step": step, "boundaries": own, "sibling_median": median},
        ))

    tasks_md = feature_dir / "tasks.md"
    if tasks_md.is_file():
        _all_ids, done = parse_task_markers(tasks_md)
        journaled = _journaled_task_ids(ctx)
        missing = [t for t in done if t not in journaled]
        if missing:
            shown = ", ".join(missing[:8]) + (f", +{len(missing) - 8} more" if len(missing) > 8 else "")
            findings.append(Finding(
                "record", "problem",
                f"{plural(len(missing), 'task')} checked in tasks.md with no journal entry",
                shown,
                {"tasks": missing},
            ))

    # Batching is a LOCAL property: several tasks stamped together. Measuring
    # first-to-last across the whole run missed the strongest possible case — a
    # run journaling four tasks at the identical millisecond, three times over,
    # scored a 60s span and warned about nothing. Cluster first, then judge each
    # cluster on its own span.
    # A wave closed in one call is one unit on purpose; only its total is timed.
    summaries = ctx.get("task_summaries") if isinstance(ctx.get("task_summaries"), dict) else {}
    waved = {t for t, s in summaries.items() if isinstance(s, dict) and s.get("wave")}
    finishes = [f for f in _agent_task_finish_times(ctx) if f[0] not in waved]
    clusters, current = [], []
    for entry in finishes:
        if current and (entry[1] - current[0][1]).total_seconds() > BURST_WINDOW_SECONDS:
            clusters.append(current)
            current = []
        current.append(entry)
    if current:
        clusters.append(current)

    bursts = [c for c in clusters if len(c) >= BURST_MIN_TASKS]
    if bursts:
        worst = max(bursts, key=len)
        span = (worst[-1][1] - worst[0][1]).total_seconds()
        batched = sum(len(c) for c in bursts)
        extra = (f" across {len(bursts)} batches" if len(bursts) > 1 else "")
        findings.append(Finding(
            "record", "warning",
            f"{batched} task finishes recorded in bursts{extra} — journaling was batched",
            f"the largest batch stamped {len(worst)} tasks inside {span:.1f}s; those "
            "timestamps reflect when the batch was written, not how long each task "
            "took, so the summaries are still trustworthy and the durations are not",
            {"tasks": [t for c in bursts for t, _ in c],
             "batches": len(bursts), "largest_batch": len(worst), "span_seconds": span},
        ))

    # The other half of a deferred close: a list that spans several tasks.md phases is recorded as one
    # unit, so it never reads as a burst above, and only its span says the phases went unclosed.
    units: dict = {}
    for tid, s in summaries.items():
        if isinstance(s, dict) and isinstance(s.get("wave"), str):
            units.setdefault(s["wave"], []).append(tid)
    deferred = {label: n for label, tids in units.items()
                if (n := phases_spanned(feature_dir / "tasks.md", tids)) > 1}
    if deferred:
        label, spanned = max(deferred.items(), key=lambda kv: kv[1])
        findings.append(Finding(
            "record", "warning",
            f"{plural(sum(deferred.values()), 'phase')} closed in "
            f"{plural(len(deferred), 'call')} instead of one call each",
            f"{label} closed {spanned} phases together, so the viewer shows one time for all of "
            "them; close each phase the moment its last task is done",
            {"units": deferred},
        ))

    for step, by, at, why in _attribution_anomalies(ctx, _tasks_all_checked(feature_dir)):
        findings.append(Finding(
            "record", "warning",
            f"Step `{step}` was closed by `{by}`",
            f"{why} (at {at})",
            {"step": step, "by": by, "at": at},
        ))

    return CheckStatus("record", "ran"), findings


def _derived_badges(ctx: dict) -> dict:
    """The viewer's step badges, re-derived from history[] in Python.

    The viewer builds its stepper from history[] alone once a context file is
    present — there is no file-existence fallback. So this derivation is what the
    pipeline bar actually shows, and comparing it against `status` is what makes
    the status-versus-display question decidable rather than a guess.
    """
    badges = {}
    for e in log_entries(ctx):
        step = e.get("step")
        if not isinstance(step, str) or not _is_step_level(e):
            continue
        kind = _entry_kind(e)
        if kind == "complete":
            badges[step] = "completed"
        elif badges.get(step) != "completed":
            badges[step] = "in-progress"
    return badges


def check_triage(feature_dir: Path, ctx: dict) -> tuple:
    """Is a status-versus-pipeline-bar mismatch a capture bug or a display bug?"""
    skip = _no_record("triage", feature_dir, ctx)
    if skip is not None:
        return skip, []

    status = ctx.get("status")
    badges = _derived_badges(ctx)

    #: The step whose completion `status` is asserting, if any.
    claimed = next((s for s, st in STEP_COMPLETED_STATUS.items() if st == status), None)
    if claimed is None:
        return CheckStatus("triage", "not-applicable"), []

    if badges.get(claimed) == "completed":
        return CheckStatus("triage", "ran"), [Finding(
            "triage", "note",
            "Records are consistent — suspect the display",
            f"status `{status}` and history[] agree that `{claimed}` finished, so the stepper "
            f"has what it needs; if the pipeline bar still will not advance, the defect is on "
            f"the display side, not in capture",
            {"status": status, "step": claimed, "badge": badges.get(claimed)},
        )]

    return CheckStatus("triage", "ran"), [Finding(
        "triage", "problem",
        "Records disagree with each other — capture path",
        f"status says `{status}`, but history[] has no step-level complete for `{claimed}` "
        f"(derived badge: {badges.get(claimed) or 'not-started'}). The viewer derives its "
        f"stepper from history[] alone, so the next step cannot be offered.",
        {"status": status, "step": claimed, "badge": badges.get(claimed)},
    )]


#: Substrings that identify a completion attempt in the trace.
_COMPLETION_OPS = ("mark-complete",)


#: Unattributed capture failures carry `spec: null` — they could not resolve a
#: spec, which is the whole reason they matter — so they can only be matched to a
#: run by time. The window is the first-to-last history entry, and the failures
#: worth finding happen OUTSIDE it: before the first entry exists, or after the
#: last one lands. An unpadded window discarded exactly those, so a run that
#: silently lost writes reported "failures: 0". Pad it, and never drop in silence.
WINDOW_PAD = timedelta(minutes=5)


def _in_window(ts, start, end) -> bool:
    """True when a timestamp falls inside the padded run window, or cannot be placed."""
    if ts is None or start is None or end is None:
        return True  # undateable: count it rather than hide it
    return start <= ts <= end


def _completion_attempts(feature_dir: Path, ctx: dict) -> list:
    """Completion attempts belonging to THIS spec.

    The spec's own trace is unambiguous. The repo-level unattributed log is
    shared, so an attempt is only this spec's if it falls inside this spec's run
    window — otherwise one unresolvable mark-complete from months ago would be
    reported as a refusal against every spec in the repository.
    """
    import run_trace

    out = []
    own = run_trace.read(feature_dir)
    if own is not None:
        out += [e for e in own.events if e.get("op") in _COMPLETION_OPS]

    shared = run_trace.read(Path(feature_dir).parent)
    if shared is not None:
        start, end = run_window(ctx, WINDOW_PAD)
        rel = Path(feature_dir).name
        for e in shared.events:
            if e.get("op") not in _COMPLETION_OPS:
                continue
            spec = e.get("spec")
            if spec and rel not in str(spec):
                continue
            if not _in_window(parse_time(e.get("at")), start, end):
                continue
            out.append(e)
    return out


def check_completion(feature_dir: Path, ctx: dict, report=None) -> tuple:
    """Why a spec that should be completed is not.

    Four outcomes stay strictly distinct. "Never attempted" and "attempted and
    never arrived" are different problems with different fixes, and collapsing
    them is exactly what leaves a spec silently stuck.
    """
    skip = _no_record("completion", feature_dir, ctx)
    if skip is not None:
        return skip, []

    status = ctx.get("status")
    attempts = _completion_attempts(feature_dir, ctx)
    verdict = {"attempted": bool(attempts), "outcome": None, "reason": None}

    def settled(findings: list) -> tuple:
        """Publish the verdict onto the report, then hand back this check's result."""
        if report is not None:
            report.completion = verdict
        return CheckStatus("completion", "ran"), findings

    if status in ("completed", "archived"):
        verdict.update(outcome="completed")
        return settled([])

    if not attempts:
        verdict.update(outcome="not-attempted")
        if not _tasks_all_checked(feature_dir):
            return settled([])
        if ran := _converge_since_build(ctx):
            import importlib
            waiting, steps = importlib.import_module("write-context").open_hand_checks(Path(feature_dir))
            return settled([Finding(
                "completion", "note",
                "Converge ran and left this spec open",
                f"converge finished at {ran} and the spec stayed at `{status}`: " + (
                    f"{waiting} of {steps} steps in verify.md are open. Pass or skip each one, then mark the spec completed"
                    if waiting else
                    "something was still open then and every task is checked now. Run converge again, or mark the spec completed"),
                verdict,
            )])
        return settled([Finding(
            "completion", "note",
            "Every task is checked but completion was never attempted",
            f"the spec sits at `{status}`; a clean converge completes the spec, so run converge. "
            f"Nothing tried to mark it complete: a step that did not run, not a write that failed",
            verdict,
        )])

    failed = [a for a in attempts if not a.get("ok")]
    if failed:
        reason = failed[-1].get("reason") or "no reason recorded"
        verdict.update(outcome="refused", reason=reason)
        return settled([Finding(
            "completion", "problem",
            "Marking this spec complete was refused",
            reason,
            verdict,
        )])

    verdict.update(
        outcome="never-arrived",
        reason=f"a completion call was recorded as succeeding, but the status is still `{status}`",
    )
    return settled([Finding(
        "completion", "problem",
        "A completion write was recorded but the spec never landed as completed",
        verdict["reason"] + " — the write went somewhere other than this spec, or was "
        "overwritten afterwards",
        verdict,
    )])


def _converge_since_build(ctx: dict) -> str | None:
    """When the last converge finished, or None when none did since implement last closed."""
    closes = {step: [str(e.get("at") or "") for e in log_entries(ctx)
                     if e.get("step") == step and _is_step_level(e) and _entry_kind(e) == "complete"]
              for step in ("implement", "converge")}
    passes = ctx.get("convergePasses")
    ran = max([*closes["converge"], *(str(p.get("finishedAt") or "") for p in (passes if isinstance(passes, list) else [])
                                      if isinstance(p, dict))], default="")
    built, finished = parse_time(max(closes["implement"], default="")), parse_time(ran)
    return ran if finished and (built is None or finished >= built) else None


def _tasks_all_checked(feature_dir: Path) -> bool:
    tasks_md = Path(feature_dir) / "tasks.md"
    if not tasks_md.is_file():
        return False
    all_ids, done = parse_task_markers(tasks_md)
    return bool(all_ids) and len(all_ids) == len(done)


def check_verification(feature_dir: Path, ctx: dict) -> tuple:
    """Did the run prove anything before implement closed?

    Running the project's own checks is prompt text, and prompt text has no
    observer. `verified[]` is already written whenever a run records a check it
    executed, so a completed implement with an empty list is a run that shipped
    code nothing was ever run against. Judged only as empty-or-not.
    """
    skip = _no_record("verification", feature_dir, ctx)
    if skip is not None:
        return skip, []

    # Through _entry_kind/_is_step_level, not a raw `kind` read: the legacy
    # from/to entry shape is a completion too, and the specs that carry it are
    # exactly the already-on-disk runs this report exists for.
    closed = any(e.get("step") == "implement" and _is_step_level(e)
                 and _entry_kind(e) == "complete"
                 for e in log_entries(ctx))
    if not closed:
        return CheckStatus(
            "verification", "skipped",
            "implement has not closed — nothing to judge until a step claims it finished",
        ), []

    verified = ctx.get("verified")
    if isinstance(verified, list) and verified:
        return CheckStatus("verification", "ran"), []

    return CheckStatus("verification", "ran"), [Finding(
        "verification", "problem",
        "implement closed with nothing verified",
        "the step recorded no check it actually executed, so nothing it built was proven to "
        "work — record what you ran with `write-context.py --verified`, and if the checks "
        "genuinely could not run, record that as a concern instead",
        {"verified": 0},
    )]


def check_retired_living(root: Path) -> tuple:
    """A leftover `livingSpecs:` block in the config is dead weight; say so once."""
    cfg = Path(root) / ".specify" / "companion.yml"
    try:
        text = cfg.read_text(encoding="utf-8", errors="replace")
    except OSError:
        return CheckStatus("retired_living", "skipped", "no .specify/companion.yml"), []
    if not re.search(r"^livingSpecs\s*:", text, re.MULTILINE):
        return CheckStatus("retired_living", "skipped", "no livingSpecs block in the config"), []
    return CheckStatus("retired_living", "ran"), [Finding(
        "retired_living", "note", "livingSpecs is retired; safe to delete",
        "the `livingSpecs:` block in .specify/companion.yml is ignored; nothing reads it.",
    )]


def check_persistence_model(root: Path) -> tuple:
    """A constitution written around flow-back or living specs gets one pointer to the model Companion keeps."""
    constitution = Path(root) / ".specify" / "memory" / "constitution.md"
    try:
        text = constitution.read_text(encoding="utf-8", errors="replace")
    except OSError:
        return CheckStatus("persistence_model", "skipped", "no constitution"), []
    if not re.search(r"flow[- ]?back|fold[- ]?back|living[- ]specs?", text, re.IGNORECASE):
        return CheckStatus("persistence_model", "skipped", "constitution names no flow-back or living specs"), []
    return CheckStatus("persistence_model", "ran"), [Finding(
        "persistence_model", "note",
        "The constitution mentions flow-back or living specs",
        "Companion keeps specs flow-forward: one folder per change, completed is final, and lineage "
        "links connect related changes. See \"How Companion keeps specs\" at "
        "https://speckit-companion.dev/docs/steps#how-companion-keeps-specs",
    )]


def check_dispatch(feature_dir: Path, ctx: dict) -> tuple:
    """Did plan and implement hand out the workers `dispatch-briefs.py` told them to?

    Each dispatched worker checks in to the trace before it starts, and a step is
    only judged when the script recorded that it offered workers, so a spec built
    before these briefs existed is never faulted. A closed plan
    with two or more recorded areas and no reader check-ins read the code inline,
    and the same holds for the design docs when the size budget kept both. A
    `simple` run folds plan, so plan is not judged there. A closed implement whose
    Foundational phase had waves of four or more tasks and no wave check-ins built
    them inline,.
    """
    skip = _no_record("dispatch", feature_dir, ctx)
    if skip is not None:
        return skip, []
    closed = {step for step in ("plan", "implement")
              if any(e.get("step") == step and _is_step_level(e) and _entry_kind(e) == "complete"
                     for e in log_entries(ctx))}
    folded = (ctx.get("size") or "normal") == "simple"
    if not (closed - ({"plan"} if folded else set())):
        return CheckStatus("dispatch", "skipped", "no step that dispatches has closed yet"), []

    import run_trace

    read = run_trace.read(feature_dir)
    events = read.events if read else []

    def since_start(step: str) -> tuple:
        starts = [e.get("at") or "" for e in log_entries(ctx)
                  if e.get("step") == step and _is_step_level(e) and _entry_kind(e) == "start"]
        run = [e for e in events if (e.get("at") or "") >= max(starts, default="")]
        return ([f for e in run if e.get("op") == "dispatch-checkin" for f in e.get("files") or []],
                {f for e in run if e.get("op") == "dispatch-offer" for f in e.get("files") or []})

    findings = []
    if "plan" in closed and not folded:
        labels, offered = since_start("plan")
        areas = [c for c in ctx.get("context") or [] if isinstance(c, str) and c.startswith("area:")]
        expected = {
            "readers": (min(len(areas), 4) if len(areas) >= 2 else 0, "reader:", "read the code", "readers"),
            "design-doc writers": (2, "doc:", "wrote the design docs", "docs"),
        }
        for what, (want, prefix, did, kind) in expected.items():
            if want and kind in offered and not any(label.startswith(prefix) for label in labels):
                findings.append(Finding(
                    "dispatch", "warning",
                    f"plan {did} inline instead of dispatching {want} {what}",
                    "`dispatch-briefs.py` printed briefs for this run and no worker checked in, so the "
                    "step did the work in its own context — dispatch the printed briefs as written",
                    {"expected": want, "checked_in": 0},
                ))
    labels, offered = since_start("implement")
    waves = {}
    for f in offered:
        parts = f.split(":")
        if parts[0] == "waves" and len(parts) == 3 and parts[1].isdigit() and parts[2].isdigit():
            waves[int(parts[1])] = int(parts[2])
    if "implement" in closed and waves:
        skipped = [w for w, sent in sorted(waves.items())
                   if len({label for label in labels if label.startswith(f"wave: {w}.")}) < sent]
        if skipped:
            findings.append(Finding(
                "dispatch", "warning",
                f"implement built {len(skipped)} Foundational wave{'s' if len(skipped) != 1 else ''} inline "
                "instead of dispatching their workers",
                "`dispatch-briefs.py --waves` offered workers for these Foundational waves and not every "
                "one checked in — dispatch the printed briefs as written",
                {"waves": skipped},
            ))
    return CheckStatus("dispatch", "ran"), findings


#: What the build declared this pipeline must produce, written beside the command
#: bodies by the same build that assembled them. The doctor reads the JSON rather
#: than importing `manifest.py`, which is a build-time script and is not packaged.
MANIFEST_PATH = Path(__file__).resolve().parent.parent / "commands" / ".manifest.json"


def _declared_artifacts(manifest_path=None) -> dict | None:
    """`{command: [entry, ...]}` from the built manifest, or None when there is none.

    Absent, unreadable, or not the shape the build writes all read the same way —
    there is nothing to hold a run to, which is a skip, never a finding.
    """
    try:
        data = json.loads(Path(manifest_path or MANIFEST_PATH).read_text(encoding="utf-8"))
    except (OSError, ValueError):
        return None
    commands = data.get("commands") if isinstance(data, dict) else None
    return commands if isinstance(commands, dict) else None


def _closed_steps(ctx: dict) -> set:
    """Every step this run recorded as finished, legacy entry shape included."""
    return {e.get("step") for e in log_entries(ctx)
            if isinstance(e.get("step"), str) and _is_step_level(e)
            and _entry_kind(e) == "complete"}



def _artifact_exists(feature_dir, name: str) -> bool:
    """True when the declared file is on disk; a `<short-name>` placeholder matches whatever name the run chose."""
    if "<" in name:
        return any(Path(feature_dir).glob(re.sub(r"<[^>]+>", "*", name)))
    if name == "spec.md":
        return feature_spec_path(Path(feature_dir)).is_file()
    return (Path(feature_dir) / name).exists()

def check_artifact(feature_dir: Path, ctx: dict, manifest_path=None) -> tuple:
    """Did each closed step leave behind the file it declared it would write?

    Every author node declares its output in `writes:`, and the build collects
    those into a manifest of what a run of this pipeline must produce. Nothing
    compared that declaration against the disk, so a step that quietly stopped
    writing its document closed exactly like one that wrote it.

    Reported, never blocking, and deliberately narrow. Only `writes:` is judged —
    a `may-write:` artifact is one the size budget is allowed to fold away, and
    calling a `simple` run incomplete for obeying its budget is the manifest
    crying wolf. A step that produced none of what it declared is read as a run of
    some other pipeline (stock spec-kit, or a run older than the node that writes
    the file) and reported as no record rather than as a fault.

    A warning, not a problem: the manifest describes the pipeline as it is built
    today, and a spec on disk may have been produced by an earlier one. That is
    worth saying and is not worth failing a gate over.
    """
    skip = _no_record("artifact", feature_dir, ctx)
    if skip is not None:
        return skip, []

    declared = _declared_artifacts(manifest_path)
    if declared is None:
        return CheckStatus(
            "artifact", "skipped",
            "no readable artifact manifest — this install's build declared nothing to check against",
        ), []

    judged, findings = 0, []
    for step in sorted(_closed_steps(ctx)):
        entries = declared.get(step)
        if not isinstance(entries, list):
            continue
        names = [str(e.get("artifact") or "").strip() for e in entries
                 if isinstance(e, dict) and not e.get("conditional")]
        nodes = {str(e.get("artifact") or "").strip(): e.get("node") for e in entries
                 if isinstance(e, dict)}
        names = [n for n in names if n]
        if not names:
            continue
        missing = [n for n in names if not _artifact_exists(feature_dir, n)]
        if len(missing) == len(names):
            # None of it landed. That is a step that ran some other pipeline, not
            # one that dropped an artifact — the manifest has no claim on it.
            continue
        judged += 1
        for name in missing:
            findings.append(Finding(
                "artifact", "warning",
                f"`{step}` closed without {name}",
                f"the step declares it writes {name} (node `{nodes.get(name) or 'unknown'}`) "
                f"and the file is not there — either the node did not run, or its `writes:` "
                f"names something it never writes",
                {"step": step, "artifact": name, "node": nodes.get(name)},
            ))

    if not judged:
        return CheckStatus(
            "artifact", "skipped",
            "no closed step produced anything this pipeline declares — nothing to hold this run to",
        ), []
    return CheckStatus("artifact", "ran"), findings


#: The generated task-list shape: one phase per user story, waves inside each
#: phase, join lines between waves, a checkpoint at the end. Implement executes
#: that list — it never restructures it, so a later rewrite is a defect.
_STORY_PHASE = re.compile(r"^##\s+Phase\s+\d+:\s*User Story\s+\d+", re.MULTILINE)
_ANY_PHASE = re.compile(r"^##\s+Phase\s+\d+:", re.MULTILINE)
_TOP_LEVEL_WAVE = re.compile(r"^##\s+Wave\s+\d+", re.MULTILINE)
_WAVE_HEAD = re.compile(r"^\*\*Wave\s+\d+", re.MULTILINE)
_JOIN_LINE = re.compile(r"⟶\s*Wait")
_CHECKPOINT = re.compile(r"^\*\*Checkpoint\*\*", re.MULTILINE)


def check_built(feature_dir: Path, ctx: dict | None = None, root: Path | None = None) -> tuple:
    """Is there a team template (override or preset) the last pipeline build has not caught up with?"""
    root = Path(root) if root is not None else feature_dir.parent.parent
    templates = root / ".specify" / "templates"
    presets = root / ".specify" / "presets"
    findings = []
    seen = False
    config, unreadable = load_config(str(root / CONFIG_REL))
    for command, name in STEP_TEMPLATES.items():
        core = templates / name
        core_text = core.read_text(encoding="utf-8") if core.is_file() else None
        sources = [p for p in [templates / "overrides" / name, *presets.glob(f"*/templates/{name}")]
                   if p.is_file() and p.read_text(encoding="utf-8") != core_text]
        copy = root / BUILT_TEMPLATES_REL / name
        if not sources:
            # companion.yml and another extension's template are the other two reasons a build writes a copy.
            asked = ((config.get("templates") or {}).get(command)
                     or ((config.get("commands") or {}).get(command) or {}).get("template")
                     # A preset may keep the template under any file name, and says so in its preset.yml.
                     or any(name[:-3] in p.read_text(encoding="utf-8") for p in presets.glob("*/preset.yml")))
            if copy.is_file() and not unreadable and not asked and not any(
                    (root / ".specify" / "extensions").glob(f"*/templates/{name}")):
                seen = True
                findings.append(Finding(
                    "built", "warning", f"Companion still follows a {name} this project removed",
                    f"No override or preset changes {name} any more, but runs read the old copy at "
                    f"{BUILT_TEMPLATES_REL}/{name}. Rebuild the pipeline.",
                    {"template": name}))
            continue
        seen = True
        if not copy.is_file():
            findings.append(Finding(
                "built", "warning", f"Companion runs ignore this project's {name}",
                f"An override or preset changes {name}, but {BUILT_TEMPLATES_REL}/{name} does not "
                f"exist yet. Rebuild the pipeline so Companion follows it.",
                {"template": name}))
        elif copy.stat().st_mtime < max(p.stat().st_mtime for p in sources):
            findings.append(Finding(
                "built", "warning", f"Companion's copy of {name} is out of date",
                f"{name} changed after {BUILT_TEMPLATES_REL}/{name} was built. Rebuild the pipeline.",
                {"template": name}))
    if not seen:
        return CheckStatus("built", "not-applicable", "no override or preset changes a template"), []
    return CheckStatus("built", "ran"), findings


def _agent_layouts(manifest: dict) -> list:
    """(folder, layout, Companion's specify entry) for each surface an agent has, from the stock files spec-kit installed."""
    files = manifest.get("files")
    found = []
    for rel in (files if isinstance(files, (dict, list)) else []):
        path = Path(str(rel).replace("\\", "/"))
        if path.parent.name in ("speckit-specify", "speckit.specify") and path.name == "SKILL.md":
            folder = path.parent.parent
            found.append((folder.as_posix(), "skills", (folder / "speckit-companion-specify" / "SKILL.md").as_posix()))
        elif path.name.startswith(("speckit.specify.", "speckit-specify.")):
            sep = path.name[len("speckit")]
            entry = path.name.replace(f"speckit{sep}specify", f"speckit{sep}companion{sep}specify", 1)
            found.append((path.parent.as_posix(), "commands", (path.parent / entry).as_posix()))
    return found


def _installed_agents(root: Path) -> list | None:
    """The agents spec-kit records as installed; None when integration.json names none."""
    try:
        record = json.loads((root / ".specify" / "integration.json").read_text(encoding="utf-8"))
    except (OSError, json.JSONDecodeError):
        return None
    if not isinstance(record, dict):
        return None
    if isinstance(record.get("installed_integrations"), list):
        return [str(a) for a in record["installed_integrations"]]
    named = record.get("integration") or record.get("default_integration")
    return [str(named)] if named else None


#: The check is about the project, not a spec, so a run over many specs reports it once.
_AGENTS_REPORTED: set = set()
_NUMBERS_REPORTED: set = set()
#: A sequential prefix: a few digits, then a dash. Eight or more digits is a date or timestamp.
_SEQ_PREFIX = re.compile(r"^(\d{1,7})-")


def check_numbering(feature_dir: Path) -> tuple:
    """Do two feature folders share a sequential number? Reported once per specs folder per run."""
    specs = Path(feature_dir).resolve().parent
    if specs in _NUMBERS_REPORTED:
        return CheckStatus("numbering", "skipped", "reported with the first spec of this run"), []
    by_number: dict = {}
    for child in sorted(specs.iterdir()) if specs.is_dir() else []:
        match = _SEQ_PREFIX.match(child.name)
        if child.is_dir() and match:
            by_number.setdefault(int(match.group(1)), []).append(child.name)
    _NUMBERS_REPORTED.add(specs)
    shared = {n: names for n, names in sorted(by_number.items()) if len(names) > 1}
    if not by_number:
        return CheckStatus("numbering", "not-applicable", "no sequentially numbered spec folders"), []
    return CheckStatus("numbering", "ran"), [
        Finding("numbering", "warning", f"{len(names)} spec folders share the number {names[0].split('-')[0]}",
                f"{', '.join(names)} start with the same number, usually because two runs started together. "
                f"Renumber all but one so links and commands name a single spec.",
                {"number": n, "folders": names})
        for n, names in shared.items()
    ]


#: The program at the start of a hook command, then Spec Kit's dispatcher and one of Companion's events.
_EVENT_HOOK = re.compile(r"""^\s*(?:&\s*)?('[^']*'|"[^"]*"|\S+)\s+\S*\.specify/events\.py\S*\s+['"]?speckit\.companion\.""")
#: Where Spec Kit writes each agent's hooks.
_HOOK_FILES = (".claude/settings.json", ".gemini/settings.json", ".qwen/settings.json", ".cursor/hooks.json",
               ".github/hooks/*.json", ".devin/hooks.v1.json", ".tabnine/agent/settings.json",
               ".codex/config.toml", ".vibe/hooks.toml")
_TOML_COMMAND = re.compile(r'^\s*command\s*=\s*("(?:[^"\\]|\\.)*")\s*$', re.MULTILINE)


def _hook_commands(path: Path) -> list:
    """Every text in an agent's hook file, or every command of a TOML one."""
    import os
    #: Copilot's file spells a hook for both shells; only this machine's is run here.
    other = "bash" if os.name == "nt" else "powershell"

    def strings(node):
        if isinstance(node, str):
            yield node
        elif isinstance(node, dict):
            both = "bash" in node and "powershell" in node
            for key, child in node.items():
                if not (both and key == other):
                    yield from strings(child)
        elif isinstance(node, list):
            for child in node:
                yield from strings(child)

    if path.suffix != ".toml":
        return list(strings(_read_json(path)))
    try:
        # Python 3.10 has no TOML reader, and Spec Kit writes each command on its own line.
        return [json.loads(found) for found in _TOML_COMMAND.findall(path.read_text(encoding="utf-8"))]
    except (OSError, ValueError):
        return []


def _event_findings(root: Path) -> list:
    """Is the program each of Companion's event hooks starts there, and the dispatcher it runs?"""
    import shutil
    programs: dict = {}
    for pattern in _HOOK_FILES:
        for path in sorted(root.glob(pattern)):
            for text in _hook_commands(path):
                hook = _EVENT_HOOK.match(text)
                if hook:
                    programs.setdefault(hook.group(1).strip("'\""), str(path.relative_to(root)))
    findings = [
        Finding("agents", "warning", f"Companion's events can't run: {program} is missing",
                f"{where} starts them with `{program}`, which is not on this machine. Install it, "
                f"or run `specify integration upgrade` so Spec Kit names one that is.", {"program": program, "file": where})
        for program, where in programs.items()
        if shutil.which(program) is None and not (root / program).is_file()
    ]
    if programs and not (root / ".specify" / "events.py").is_file():
        findings.append(Finding(
            "agents", "warning", "Companion's events can't run: .specify/events.py is missing",
            "Spec Kit writes that file. Run `specify integration upgrade` to get it back."))
    return findings


def check_agents(root: Path) -> tuple:
    """Is Companion installed for every agent the project set up, and can a headless dispatch find the CLI?"""
    import shutil
    root = Path(root).resolve()
    if root in _AGENTS_REPORTED:
        return CheckStatus("agents", "skipped", "reported with the first spec of this run"), []
    manifests = sorted((root / ".specify" / "integrations").glob("*.manifest.json"))
    installed = _installed_agents(root)
    if installed is not None:
        # A manifest an uninstalled agent left behind is not an agent this project uses.
        manifests = [m for m in manifests if m.name.split(".")[0] in installed]
    if not manifests:
        return CheckStatus("agents", "not-applicable", "no Spec Kit integration recorded"), []
    _AGENTS_REPORTED.add(root)
    findings = []
    layouts = []
    companion_installed = (root / ".specify" / "extensions" / "companion").is_dir()
    for path in manifests:
        try:
            manifest = json.loads(path.read_text(encoding="utf-8"))
        except (OSError, json.JSONDecodeError) as exc:
            findings.append(Finding("agents", "warning", f"Could not read {path.name}",
                                    f"{path.relative_to(root)} did not parse ({exc}); that agent was not checked."))
            continue
        agent = str(manifest.get("integration") or path.name.split(".")[0])
        surfaces = _agent_layouts(manifest)
        if not surfaces:
            findings.append(Finding("agents", "note", f"No specify command found for {agent}",
                                    f"{path.relative_to(root)} lists no speckit specify entry, so its layout is unknown."))
            continue
        for folder, kind, companion_entry in surfaces:
            layouts.append(f"{agent}: {kind} in {folder}")
            if companion_installed and not (root / companion_entry).exists():
                findings.append(Finding(
                    "agents", "warning", f"Companion is not installed for {agent} in {folder}",
                    f"Spec Kit set up {agent} in {folder}, but {companion_entry} is missing: Spec Kit registers an "
                    f"extension's commands for the active integration only. Run `specify integration use {agent}`, "
                    f"then add Companion again.", {"agent": agent, "folder": folder}))
    if layouts:
        findings.append(Finding("agents", "note", "Agent layout", "; ".join(layouts), {"layouts": layouts}))
    findings += _event_findings(root)
    if shutil.which("specify") is None:
        findings.append(Finding(
            "agents", "note", "The specify CLI is not on this shell's PATH",
            "Headless dispatch and Spec Kit's hooks call `specify`; if they fail, install it or add it to their PATH."))
    return CheckStatus("agents", "ran"), findings


_PLUGINS_REPORTED: set = set()


def _plugins_dir() -> Path:
    import os
    return Path(os.environ.get("CLAUDE_CONFIG_DIR") or Path.home() / ".claude") / "plugins"


def _read_json(path: Path):
    try:
        return json.loads(path.read_text(encoding="utf-8"))
    except (OSError, ValueError):
        return None


def _version_tuple(version) -> tuple | None:
    parts = re.findall(r"\d+", str(version or "").split("-")[0])
    return tuple(int(p) for p in parts) if parts else None


def _marketplace_version(location, name: str) -> str | None:
    """The version a marketplace checkout offers for `name`: its manifest entry, else the plugin's own plugin.json."""
    if not location:
        return None
    base = Path(location)
    listing = _read_json(base / ".claude-plugin" / "marketplace.json") or {}
    for entry in listing.get("plugins") or []:
        if isinstance(entry, dict) and entry.get("name") == name:
            if entry.get("version"):
                return str(entry["version"])
            source = entry.get("source")
            if isinstance(source, str):
                own = _read_json(base / source / ".claude-plugin" / "plugin.json") or {}
                return str(own["version"]) if own.get("version") else None
    return None


def check_plugins(root: Path, plugins_dir: Path | None = None) -> tuple:
    """Is each Claude Code plugin the project's Companion config or nodes name behind its marketplace?"""
    root = Path(root).resolve()
    if root in _PLUGINS_REPORTED:
        return CheckStatus("plugins", "skipped", "reported with the first spec of this run"), []
    sources = [root / ".specify" / "companion.yml", *sorted((root / ".specify" / "companion" / "nodes").glob("*.md"))]
    text = "\n".join(p.read_text(encoding="utf-8", errors="replace") for p in sources if p.is_file())
    if not text:
        return CheckStatus("plugins", "not-applicable", "no Companion config or project nodes"), []
    plugins_dir = Path(plugins_dir) if plugins_dir is not None else _plugins_dir()
    installed = (_read_json(plugins_dir / "installed_plugins.json") or {}).get("plugins") or {}
    marketplaces = _read_json(plugins_dir / "known_marketplaces.json") or {}
    known = set(installed)
    for market, info in marketplaces.items():
        place = info.get("installLocation") if isinstance(info, dict) else None
        listing = _read_json(Path(place) / ".claude-plugin" / "marketplace.json") if place else None
        known |= {f"{e['name']}@{market}" for e in (listing or {}).get("plugins") or []
                  if isinstance(e, dict) and e.get("name")}
    referenced = sorted({key for key in known
                         if re.search(rf"(?<![\w-]){re.escape(key.split('@')[0])}:[\w-]", text)})
    if not referenced:
        return CheckStatus("plugins", "not-applicable", "the config and nodes name no installed plugin"), []
    _PLUGINS_REPORTED.add(root)
    findings = []
    for key in referenced:
        name, _, market = key.partition("@")
        entries = installed.get(key)
        have = entries[0].get("version") if isinstance(entries, list) and entries and isinstance(entries[0], dict) else None
        place = (marketplaces.get(market) or {}).get("installLocation") if isinstance(marketplaces.get(market), dict) else None
        offered = _marketplace_version(place, name)
        have_t, offered_t = _version_tuple(have), _version_tuple(offered)
        if have is None and offered_t is not None:
            findings.append(Finding("plugins", "note", f"{name}: not installed",
                                    f"The project's Companion nodes call {name}, but it is not installed. "
                                    f"Run `claude plugin install {key}`.",
                                    {"plugin": key, "installed": None, "marketplace": offered}))
        elif have_t is None or offered_t is None:
            missing = "installed version" if have_t is None else f"version in the {market} marketplace"
            findings.append(Finding("plugins", "note", f"{name}: version unknown",
                                    f"Could not read the {missing}, so freshness was not checked.",
                                    {"plugin": key, "installed": have, "marketplace": offered}))
        elif have_t < offered_t:
            findings.append(Finding("plugins", "warning", f"{name} is behind: {have} installed, {offered} available",
                                    f"The project's Companion nodes call {name}, and {market} offers a newer version. "
                                    f"Run `claude plugin marketplace update {market}` and `claude plugin update {key}`.",
                                    {"plugin": key, "installed": have, "marketplace": offered}))
    return CheckStatus("plugins", "ran"), findings


_WORKFLOW_REPORTED: set = set()
_SHIPPED_WORKFLOW = Path(".specify/extensions/companion/workflows/speckit-companion.workflow.yml")
_REGISTERED_WORKFLOW = Path(".specify/workflows/speckit-companion/workflow.yml")


def check_workflow(root: Path) -> tuple:
    """Can `specify workflow run speckit-companion` find the workflow Companion ships, at its current version?"""
    root = Path(root).resolve()
    if root in _WORKFLOW_REPORTED:
        return CheckStatus("workflow", "skipped", "reported with the first spec of this run"), []
    shipped = root / _SHIPPED_WORKFLOW
    if not shipped.is_file():
        return CheckStatus("workflow", "not-applicable", "Companion ships no workflow here"), []
    _WORKFLOW_REPORTED.add(root)
    registered = root / _REGISTERED_WORKFLOW
    fix = (f"Run `specify workflow add {_SHIPPED_WORKFLOW.as_posix()}`, or "
           f"`python3 .specify/extensions/companion/scripts/doctor.py --fix`.")
    if not registered.is_file():
        title = "The Companion workflow is not registered with spec-kit's workflow engine"
        detail = f"`specify workflow list` does not show it, so `specify workflow run speckit-companion` fails. {fix}"
    elif registered.read_bytes() != shipped.read_bytes():
        title = "The registered Companion workflow is out of date"
        detail = f"The engine runs an older copy than the one this Companion version ships. {fix}"
    else:
        return CheckStatus("workflow", "ran"), []
    return CheckStatus("workflow", "ran"), [Finding("workflow", "warning", title, detail)]


def register_workflow(root: Path) -> int:
    """Register the shipped workflow with the engine; without the CLI, say the command to run."""
    import shutil
    import subprocess
    command = ["specify", "workflow", "add", _SHIPPED_WORKFLOW.as_posix()]
    if shutil.which("specify") is None:
        print(f"[doctor] The specify CLI is not on PATH. Run this from the project: {' '.join(command)}")
        return 1
    return subprocess.run(command, cwd=root).returncode


def check_template(feature_dir: Path) -> tuple:
    """Did the task list keep the shape it was generated with?"""
    tasks_md = Path(feature_dir) / "tasks.md"
    if not tasks_md.is_file():
        return CheckStatus("template", "not-applicable"), []
    try:
        text = tasks_md.read_text(encoding="utf-8")
    except OSError as exc:
        return CheckStatus("template", "skipped", f"tasks.md unreadable — {exc}"), []

    findings = []
    story_phases = _STORY_PHASE.findall(text)
    top_waves = [m.group(0).strip() for m in _TOP_LEVEL_WAVE.finditer(text)]

    if top_waves and not story_phases:
        findings.append(Finding(
            "template", "problem",
            "User-story phases were replaced by top-level wave headings",
            "offending headings: " + ", ".join(sorted(set(top_waves))[:6])
            + " — waves belong inside a story phase, not in place of one",
            {"headings": sorted(set(top_waves))},
        ))
    elif top_waves:
        findings.append(Finding(
            "template", "problem",
            "Top-level wave headings were added alongside the story phases",
            "offending headings: " + ", ".join(sorted(set(top_waves))[:6]),
            {"headings": sorted(set(top_waves))},
        ))
    elif not story_phases and _ANY_PHASE.search(text):
        findings.append(Finding(
            "template", "warning",
            "No user-story phase headings remain",
            "the file has phases but none names a user story, so task-to-story traceability "
            "is gone",
            {},
        ))

    if _WAVE_HEAD.search(text) and not _JOIN_LINE.search(text):
        findings.append(Finding(
            "template", "problem",
            "Wave join lines were removed",
            "the file declares waves but carries no `⟶ Wait` line, so the dependency "
            "boundaries between them are gone",
            {},
        ))

    if story_phases and not _CHECKPOINT.search(text):
        findings.append(Finding(
            "template", "warning",
            "Story checkpoints were removed",
            "each user-story phase should end with a Checkpoint line stating the story is "
            "independently functional",
            {},
        ))

    return CheckStatus("template", "ran"), findings


def _lost_entries(feature_dir: Path) -> list:
    """Calls that did work the trace could not record.

    The trace is the evidence a capture happened. When appending to it fails but
    the capture itself succeeded, the run holds a write nothing recorded — and a
    reader presenting its short count as a total is exactly the false clean this
    check exists to prevent. `run_trace` leaves a marker; read it.
    """
    try:
        import run_trace as rt
    except ImportError:
        return []
    own = Path(feature_dir) / rt.LOST_NAME
    name = Path(feature_dir).name
    out = []
    for path in (own, Path(feature_dir).parent / rt.LOST_NAME):
        try:
            if not path.is_file():
                continue
            lines = [ln.strip() for ln in path.read_text(encoding="utf-8").splitlines()
                     if ln.strip()]
        except OSError:
            continue
        if path == own:
            out += lines
            continue
        # The shared file holds every spec's fallback writes. Only the lines this
        # spec put there are evidence about this spec; an untagged line predates
        # the tag and belongs to nobody, which is not the same as belonging to
        # everybody. Claiming those here is how one spec's failure would be
        # reported as a problem on every spec that never traced anything.
        out += [ln for ln in lines if f" spec={name} " in f"{ln} "]
    return out


def _lost_finding(lost: list) -> Finding:
    return Finding(
        "trace", "problem",
        f"{plural(len(lost), 'call')} succeeded but could not be recorded in the trace",
        "the run performed work the trace does not contain, so every count below is a "
        "lower bound — most often an unwritable spec directory: " + lost[0],
        {"lost": lost[:5]},
    )


#: A write that did not land because a guard correctly refused it. The commonest
#: is a late hook trying to re-close a spec that mark-complete already finished —
#: the system defending itself, not failing. Reporting those as problems put a
#: false alarm in every single run, which is how a report stops being read.
_EXPECTED_DECLINE = re.compile(
    r"not regressing|already at currentStep|already (complete|completed)|"
    r"left untouched|nothing to (do|sync)",
    re.I,
)


def _is_expected_decline(event: dict) -> bool:
    return bool(_EXPECTED_DECLINE.search(str(event.get("reason") or "")))


def check_trace(feature_dir: Path, ctx: dict | None = None) -> tuple:
    """What the self-trace recorded: failures with reasons, volumes, churn.

    Also reports calls that could not resolve any spec at all. Those land in the
    repo-level unattributed log, and they are the single most common capture
    failure — so a spec whose own trace is clean is not evidence that nothing
    broke while it was being built.
    """
    import run_trace

    read = run_trace.read(feature_dir)
    unattributed = _unattributed_failures(feature_dir, ctx or {})
    # The marker is read before the early return on purpose. Its whole reason to
    # exist is a run that could not write into the spec directory — which is the
    # same run that has no trace file to read, so deciding "nothing captured yet"
    # first is what made this evidence permanently unreachable.
    lost = _lost_entries(feature_dir)

    if read is None:
        if lost or unattributed:
            findings = [_lost_finding(lost)] if lost else []
            if unattributed:
                findings.append(_unattributed_finding(unattributed))
            return CheckStatus("trace", "ran"), findings
        return CheckStatus(
            "trace", "skipped",
            f"no {run_trace.TRACE_NAME} — this spec ran before run tracing, or nothing has "
            f"been captured since",
        ), []

    findings = []
    all_failures = read.failures()
    declined = [e for e in all_failures if _is_expected_decline(e)]
    failures = [e for e in all_failures if not _is_expected_decline(e)]
    if declined:
        findings.append(Finding(
            "trace", "note",
            f"{plural(len(declined), 'write')} correctly refused by a guard",
            "a guard declined these rather than letting them land — most often a late hook "
            "trying to re-close a spec that was already finished. Recorded so the count is "
            "complete, not because anything went wrong: " + str(declined[0].get("reason"))[:160],
            {"count": len(declined)},
        ))
    if failures:
        by_reason: dict = {}
        for e in failures:
            by_reason.setdefault(e.get("reason") or "no reason recorded", []).append(e)
        for reason, group in sorted(by_reason.items(), key=lambda kv: -len(kv[1])):
            findings.append(Finding(
                "trace", "problem",
                f"{plural(len(group), 'capture call')} failed ({group[0].get('op')})",
                reason,
                {"op": group[0].get("op"), "count": len(group), "reason": reason},
            ))

    churn = {f: n for f, n in read.rewrites().items() if n > 1}
    if churn:
        worst = sorted(churn.items(), key=lambda kv: -kv[1])
        findings.append(Finding(
            "trace", "note",
            "File rewrite counts",
            ", ".join(f"{f} x{n}" for f, n in worst[:6]),
            {"rewrites": churn},
        ))

    qualifier = "" if read.exact else " (at least — earlier entries rolled off)"
    if lost:
        findings.append(_lost_finding(lost))

    findings.append(Finding(
        "trace", "note",
        f"{plural(len(read.events), 'capture call')} recorded{qualifier}",
        f"{read.bytes_written()} bytes written, {read.bytes_read()} bytes of input carried"
        + (" — and at least one call could not be recorded at all, so these are "
           "lower bounds rather than totals" if lost else "")
        + (f"; {read.unparseable} unreadable line(s) skipped" if read.unparseable else ""),
        {"calls": len(read.events), "failures": len(failures),
         "bytes_written": read.bytes_written(), "bytes_read": read.bytes_read(),
         "unparseable": read.unparseable, "truncated": read.truncated},
    ))

    if unattributed:
        findings.append(_unattributed_finding(unattributed))

    return CheckStatus("trace", "ran"), findings


def _unattributed_failures(feature_dir: Path, ctx: dict) -> list:
    """Failed calls that resolved to no spec, inside this spec's run window."""
    import run_trace

    log = Path(feature_dir).parent / run_trace.TRACE_NAME
    if not log.is_file():
        return []
    read = run_trace.read(log.parent)
    if read is None:
        return []
    start, end = run_window(ctx, WINDOW_PAD)
    out, dropped = [], 0
    for e in read.events:
        if e.get("ok"):
            continue
        if not _in_window(parse_time(e.get("at")), start, end):
            dropped += 1
            continue
        out.append(e)
    if dropped:
        # Say what was set aside. Silently discarding a failure because of when it
        # happened is how "0 problems" got reported for a run that lost writes.
        out.append({"op": "outside-window", "ok": False, "spec": None,
                    "reason": f"{plural(dropped, 'further failed capture call')} in the "
                              f"repo-level log fell outside this run's window and were "
                              f"not attributed to it"})
    return out


def _unattributed_finding(events: list) -> Finding:
    reasons = sorted({e.get("reason") or "no reason recorded" for e in events})
    ours = [e for e in events if e.get("op") != "outside-window"]
    if not ours:
        # Only older failures were set aside: worth saying, but not this run's problem.
        return Finding("trace", "note", "Failed capture calls from other runs sit in the repo-level log",
                       reasons[0], {"count": 0, "reasons": reasons})
    return Finding(
        "trace", "problem",
        f"{plural(len(ours), 'capture call')} could not resolve a spec and wrote nothing",
        reasons[0] + (f" (+{len(reasons) - 1} other reason(s))" if len(reasons) > 1 else ""),
        {"count": len(ours), "reasons": reasons},
    )
