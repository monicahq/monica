#!/usr/bin/env python3
"""Resolve a feature's current pipeline position and next action.

The read side that complements write-context.py / derive-from-files.py. Reads a
feature's .spec-context.json (or derives state from on-disk artifacts when the
file is missing/malformed) and emits a `ResumeResolution`: current step, status,
recorded decisions, and the next action / command — including the next unchecked
task when inside the implement step.

Both the `/speckit.companion.status` and `/speckit.companion.resume` command
markdowns run this. It prints a human summary plus a final machine line
`RESOLUTION: {json}` that `resume` parses deterministically.

Best-effort by design: never raises, never exits non-zero. Stdlib only.
"""

from __future__ import annotations

import argparse
import importlib
import json
import sys
from pathlib import Path

# The sibling modules' filenames have hyphens, so import them dynamically.
sys.path.insert(0, str(Path(__file__).resolve().parent))
wc = importlib.import_module("write-context")
dff = importlib.import_module("derive-from-files")
from spec_context import CROSS_STEP_TERMINAL, STEP_COMPLETED_STATUS, TERMINAL_STATUSES, feature_spec_path  # noqa: E402

# Canonical forward pipeline (clarify/analyze are optional and not part of the
# default next-action path). Mirrors src/core/types/specContext.ts STEP_NAMES.
NEXT_STEP = {
    "specify": "plan",
    "clarify": "plan",
    "plan": "tasks",
    "tasks": "implement",
    "analyze": "implement",
    "checklist": "implement",
    "implement": None,
}

STEP_COMMAND = {
    "specify": "speckit.specify",
    "plan": "speckit.plan",
    "tasks": "speckit.tasks",
    "implement": "speckit.implement",
    "converge": "speckit.converge",
}

# Companion family — mirrors STEP_COMMAND's keys. Status reports and resume
# dispatches these when the spec records the companion workflow, so the command
# family matches the flow the spec has been running.
COMPANION_STEP_COMMAND = {
    "specify": "speckit.companion.specify",
    "plan": "speckit.companion.plan",
    "tasks": "speckit.companion.tasks",
    "implement": "speckit.companion.implement",
    "converge": "speckit.converge",
}

def _is_companion(ctx: dict) -> bool:
    """Whether the spec runs the companion pipeline. `workflow` is the live
    signal; `profile: turbo` is the retired field, still honored so specs
    written before the workflow-choice collapse keep resuming on companion."""
    return ctx.get("workflow") == "companion" or ctx.get("profile") == "turbo"


def _step_command(step: str | None, companion: bool) -> str | None:
    """Resolve a step to its command in the family the spec is running."""
    table = COMPANION_STEP_COMMAND if companion else STEP_COMMAND
    return table.get(step)

NEXT_LABEL = {
    "plan": "Plan the feature",
    "tasks": "Generate tasks",
    "implement": "Implement",
}

# Pipeline ordering + the artifact each step requires on disk. Used to reconcile
# recorded state against on-disk evidence (FR-011).
PIPELINE_ORDER = {"specify": 0, "clarify": 0, "plan": 1, "tasks": 2, "analyze": 2, "checklist": 2, "implement": 3, "converge": 3}
REQUIRED_FILE = {
    "specify": "spec.md", "clarify": "spec.md", "plan": "plan.md",
    "tasks": "tasks.md", "analyze": "tasks.md", "checklist": "tasks.md", "implement": "tasks.md",
    "converge": "tasks.md",
}


def _should_prefer_disk(feature_dir: Path, rec_step: str, disk_step: str) -> bool:
    """FR-011: trust on-disk artifacts over recorded state when they disagree —
    when the recorded step claims an artifact that doesn't exist, or disk shows a
    later artifact than recorded. Recorded is kept when it's merely further along
    a step whose artifact is present (e.g. implementing against an existing
    tasks.md), since disk can't see in-progress work."""
    if rec_step not in PIPELINE_ORDER:
        return True
    req = REQUIRED_FILE.get(rec_step)
    req_path = feature_spec_path(feature_dir) if req == "spec.md" else feature_dir / req
    if req and not req_path.is_file():
        return True
    return PIPELINE_ORDER.get(disk_step, -1) > PIPELINE_ORDER[rec_step]


def decision_entries(ctx: dict) -> list[dict]:
    """The top-level `decisions[]` as entries, in recorded order.

    Capture writes `{"decision", "why"?, "rejected"?}`; hand-authored contexts
    carry bare strings. Reading both, and keeping the entry's detail for a
    verbose report, follows `pickEntryList` in
    src/features/spec-viewer/stateDerivation.ts. The one deliberate difference:
    a bare number renders here because it always did, while the viewer drops it."""
    raw = ctx.get("decisions")
    if not isinstance(raw, list):
        return []
    out: list[dict] = []
    for d in raw:
        if isinstance(d, dict):
            text = d.get("decision")
            if isinstance(text, str) and text.strip():
                out.append(d)
        elif isinstance(d, str) and d.strip():
            out.append({"decision": d})
        elif isinstance(d, (int, float)) and not isinstance(d, bool):
            # A bare number rendered before this change, so it still does —
            # dropping it would be a second silent disappearance. A bool is
            # excluded deliberately: "True" is not a decision anyone wrote, and
            # the viewer's reader drops it too.
            out.append({"decision": str(d)})
    return out


def _decisions(ctx: dict) -> list[str]:
    """Just the decision text of each entry (surfaced as ViewerState.decisions)."""
    return [e["decision"] for e in decision_entries(ctx)]


def _next_unchecked_task(feature_dir: Path) -> str | None:
    """First not-yet-checked task id in tasks.md order, or None when all done."""
    all_ids, done_ids = wc.parse_task_markers(feature_dir / "tasks.md")
    done = set(done_ids)
    for tid in dict.fromkeys(all_ids):  # distinct, order-preserving
        if tid not in done:
            return tid
    return None


def _was_split(ctx: dict) -> bool:
    """Whether a person split this change; "Keep one spec" has the same id. Mirrors isRoadmapParent in packages/viewer/src/core/specLineage.ts."""
    return any(d.get("id") == "roadmap" and str(d.get("why") or "").startswith("Split into: ") for d in decision_entries(ctx))


def _open_slice(parent: Path) -> str | None:
    """The first slice of a split change that is not done, in build order."""
    for folder in sorted(p for p in parent.parent.iterdir() if p.is_dir()):
        ctx = wc.read_ctx(folder / ".spec-context.json")
        if ctx and ctx.get("parent") == parent.name and ctx.get("status") not in CROSS_STEP_TERMINAL:
            return f"{parent.parent.name}/{folder.name}"
    return None


def resolve(feature_dir: Path) -> dict:
    """Build the ResumeResolution for a feature directory."""
    target = feature_dir / ".spec-context.json"
    ctx = wc.read_ctx(target)
    source = "state"

    # A change split into slices is never planned or built itself.
    if _was_split(ctx):
        one = _open_slice(feature_dir)
        return {
            "source": source,
            "empty": False,
            "specName": ctx.get("specName") or wc._spec_name(feature_dir),
            "currentStep": ctx.get("currentStep"),
            "status": ctx.get("status"),
            "decisions": _decisions(ctx),
            "nextStep": None,
            "nextCommand": None,
            "nextActionLabel": f"Split into slices. Open {one}" if one else "Pipeline complete",
            "nextTask": None,
            "complete": one is None,
        }

    if not ctx or not ctx.get("currentStep"):
        # Missing or malformed/empty state — reconstruct from files (research R4).
        source = "derived"
        inferred = dff._infer(feature_dir)
        if inferred is None:
            return {
                "source": "derived",
                "empty": True,
                "specName": wc._spec_name(feature_dir),
                "currentStep": None,
                "status": None,
                "decisions": [],
                "nextStep": None,
                "nextCommand": None,
                "nextActionLabel": "Nothing to summarize",
                "nextTask": None,
                "complete": False,
            }
        step, status = inferred
        ctx = {**ctx, "currentStep": step, "status": status}
    else:
        # FR-011: recorded state present — prefer on-disk evidence when the
        # recorded position contradicts what the artifacts show.
        disk = dff._infer(feature_dir)
        if disk is not None and _should_prefer_disk(feature_dir, ctx["currentStep"], disk[0]):
            ctx = {**ctx, "currentStep": disk[0], "status": disk[1]}
            source = "derived"

    current_step = ctx.get("currentStep")
    status = ctx.get("status")
    spec_name = ctx.get("specName") or wc._spec_name(feature_dir)
    decisions = _decisions(ctx)
    companion = _is_companion(ctx)

    resolution = {
        "source": source,
        "empty": False,
        "specName": spec_name,
        "currentStep": current_step,
        "status": status,
        "decisions": decisions,
        "nextStep": None,
        "nextCommand": None,
        "nextActionLabel": "",
        "nextTask": None,
        "complete": False,
    }

    # Converge appends tasks after implement settled, so once it has run its open tasks outrank `implemented`.
    converge_ran = any(isinstance(e, dict) and e.get("step") == "converge" for e in ctx.get("history") or [])
    in_implement = current_step == "converge" or (current_step == "implement" and converge_ran)
    converge_open = in_implement and status not in CROSS_STEP_TERMINAL

    # Implemented with every task checked is not finished: a converge pass completes it.
    if status == "implemented" and _next_unchecked_task(feature_dir) is None:
        resolution["nextStep"] = "converge"
        resolution["nextCommand"] = _step_command("converge", companion)
        resolution["nextActionLabel"] = "Converge"
        return resolution

    # Terminal: completed / archived.
    open_at_implemented = status == "implemented" and _next_unchecked_task(feature_dir) is not None
    if status in TERMINAL_STATUSES and not converge_open and not open_at_implemented:
        resolution["complete"] = True
        resolution["nextActionLabel"] = "Pipeline complete"
        return resolution

    if current_step in ("implement", "converge"):
        next_task = _next_unchecked_task(feature_dir)
        if next_task is None:
            resolution["complete"] = True
            resolution["nextActionLabel"] = "Pipeline complete"
            return resolution
        resolution["nextStep"] = "implement"
        resolution["nextCommand"] = _step_command("implement", companion)
        resolution["nextTask"] = next_task
        resolution["nextActionLabel"] = f"Continue implementation at {next_task}"
        return resolution

    done_status = STEP_COMPLETED_STATUS.get(current_step)
    if done_status is not None and status == done_status:
        # Current step finished — advance to the next pipeline step.
        next_step = NEXT_STEP.get(current_step)
        resolution["nextStep"] = next_step
        resolution["nextCommand"] = _step_command(next_step, companion) if next_step else None
        resolution["nextActionLabel"] = NEXT_LABEL.get(next_step, "Continue") if next_step else "Pipeline complete"
        if next_step is None:
            resolution["complete"] = True
    else:
        # In-progress (specifying/planning/tasking/draft) — finish current step.
        # clarify/analyze (optional, no dedicated done-status) fall through here
        # and re-dispatch toward their next canonical step.
        if current_step in ("clarify", "analyze", "checklist"):
            next_step = NEXT_STEP.get(current_step)
            resolution["nextStep"] = next_step
            resolution["nextCommand"] = _step_command(next_step, companion) if next_step else None
            resolution["nextActionLabel"] = NEXT_LABEL.get(next_step, "Continue")
        else:
            resolution["nextStep"] = current_step
            resolution["nextCommand"] = _step_command(current_step, companion)
            resolution["nextActionLabel"] = f"Finish {current_step}"

    return resolution


def _print_summary(res: dict, plain: bool = False) -> None:
    if res.get("empty"):
        print("Nothing to summarize (no spec files or recorded state found).")
        if not plain:
            print(f"RESOLUTION: {json.dumps(res, ensure_ascii=True)}")
        return

    print(f"Spec: {res['specName']}   (source: {res['source']})")
    print(f"Step: {res['currentStep']}   Status: {res['status']}")

    decisions = res.get("decisions") or []
    if decisions:
        print("Decisions:")
        for d in decisions:
            print(f"  - {d}")
    else:
        print("Decisions: (none recorded)")

    if res.get("complete"):
        print("Next: Pipeline complete  →  —")
    elif res.get("nextTask"):
        print(f"Next: {res['nextActionLabel']}  →  dispatching {res['nextCommand']}")
    else:
        nxt = res.get("nextCommand") or "—"
        print(f"Next: {res['nextActionLabel']}  →  {nxt}")

    if not plain:
        print(f"RESOLUTION: {json.dumps(res, ensure_ascii=True)}")


def _check_plan_answer(feature_dir) -> int:
    """Fail while the plan's `Decide:` line still waits for a person; anything unreadable passes."""
    waiting = wc.open_plan_question(feature_dir)
    if waiting is None:
        return 0
    print(f"[companion] The plan still waits for your answer: {waiting}", file=sys.stderr)
    print("Approving the gate does not answer it. Run the plan command with your answer, then resume this run.", file=sys.stderr)
    return 1


def main() -> int:
    parser = argparse.ArgumentParser(
        description="Resolve a feature's pipeline position and next action."
    )
    parser.add_argument("--feature-dir", default=None)
    parser.add_argument("--plain", action="store_true",
                        help="only the lines a person reads: no RESOLUTION line, and a missing spec said on stdout")
    parser.add_argument("--plan-answered", action="store_true",
                        help="exit 1 while the plan's Decide line waits for a person's answer; for the workflow engine")
    args = parser.parse_args()

    root = wc._repo_root()
    feature_dir = wc.resolve_feature_dir(root, args.feature_dir)
    if args.plan_answered:
        return _check_plan_answer(feature_dir)
    if feature_dir is None or not feature_dir.is_dir():
        print(
            "[companion] Could not resolve the active feature directory "
            "(checked --feature-dir, SPECIFY_FEATURE_DIRECTORY, SPECIFY_FEATURE, "
            ".specify/feature.json, git branch prefix). Skipping status.",
            file=sys.stderr,
        )
        if args.plain:
            print("No active spec found.")
        return 0  # best-effort: never fail the host command

    try:
        res = resolve(feature_dir)
        _print_summary(res, plain=args.plain)
    except Exception as exc:  # noqa: BLE001 - best-effort, swallow + report
        print(f"[companion] Warning: skipped status resolution: {exc}", file=sys.stderr)
        if args.plain:
            print(f"Could not read the run record: {exc}")
        return 0

    return 0


if __name__ == "__main__":
    from spec_context import utf8_streams

    utf8_streams()
    sys.exit(main())
