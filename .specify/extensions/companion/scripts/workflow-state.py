#!/usr/bin/env python3
"""What a run needs to know between two steps: where the spec is, which steps to run, whether to go round again.

`answered`, `place`, `state` and `finish` are the shell steps of workflows/speckit-companion.workflow.yml: the first
fails while the spec waits for a person, the others print JSON.
`route` prints the same routing as a line, for the auto command. Stdlib only.
"""
from __future__ import annotations

import argparse
import importlib
import json
import os
import re
import subprocess
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
wc = importlib.import_module("write-context")
import companion_config  # noqa: E402
from spec_context import _has_complete, canonical_log, feature_spec_path, read_ctx  # noqa: E402
from task_sync import parse_task_markers  # noqa: E402

#: What each size does as shipped, for an install that carries no node files. Mirrors `decisions:` in
#: nodes/specify/_order.yml; test_workflow_engine.py holds the two together.
SHIPPED_ROUTES = {
    "simple": {"folds": ["plan", "tasks"]},
    "normal": {},
    "oversized": {"warns": "Oversized change — running the full pipeline, no phase skipped"},
}
CLOSED = ("completed", "archived")
STEP_NOTE = "(workflow engine step: run this step only, the engine runs the next one)"
_QUESTION = re.compile(r"\[NEEDS CLARIFICATION:?\s*([^\]]*)", re.I)


class Stop(Exception):
    """The run cannot go on until a person did something; the text says what."""


def _ctx(feature_dir: Path) -> dict:
    return read_ctx(feature_dir / ".spec-context.json")


def _pointed_at(checkout: Path) -> Path | None:
    """The spec folder a checkout's `.specify/feature.json` names, if it is there."""
    try:
        named = json.loads((checkout / ".specify" / "feature.json").read_text(encoding="utf-8"))["feature_directory"]
        folder = checkout / named
    except (OSError, ValueError, KeyError, TypeError):
        return None
    return folder if folder.is_dir() else None


def _checkouts(root: Path) -> list[Path]:
    """The project in this checkout and in every linked worktree; only this one outside git."""
    def git(*args) -> list[str]:
        return subprocess.run(["git", "-C", str(root), *args], capture_output=True, text=True,
                              encoding="utf-8").stdout.splitlines()

    top = git("rev-parse", "--show-toplevel")
    if not top:
        return [root]
    # A project in a subfolder of the repository keeps that subfolder in each worktree.
    inside = root.resolve().relative_to(Path(top[0]).resolve())
    return [Path(line[len("worktree "):]) / inside for line in git("worktree", "list", "--porcelain")
            if line.startswith("worktree ")]


def find_spec(root: Path, request: str) -> Path:
    """The folder specify just made for `request`, in this checkout or in a worktree it made."""
    def words(text) -> str:
        return " ".join(str(text or "").split())

    made = [folder for folder in map(_pointed_at, _checkouts(root))
            if folder and words(request) and words(_ctx(folder).get("request")) == words(request)]
    if made:
        return max(made, key=lambda f: str((canonical_log(_ctx(f)) or [{}])[0].get("at") or ""))
    # Without a stored request the pointer is all there is; one that differs is another run's spec.
    here = _pointed_at(root)
    if here is None or _ctx(here).get("status") in CLOSED or _ctx(here).get("request"):
        raise Stop("Specify made no spec folder. Run the specify command, then resume this run.")
    return here


def open_questions(feature_dir: Path) -> list[str]:
    """What the spec still waits on. No spec at all counts: specify asked before it drafted."""
    try:
        text = feature_spec_path(feature_dir).read_text(encoding="utf-8")
    except OSError:
        asked = [str(c.get("note")) for c in _ctx(feature_dir).get("concerns") or [] if isinstance(c, dict)]
        return [n.split(":", 1)[1].strip() for n in asked if n.startswith("Asked first:")] or ["no spec.md was written"]
    return [m.strip() or "a marker with no question" for m in _QUESTION.findall(text)]


def project_route(root: Path, size: str) -> dict:
    """What this project's configuration changes about a size: `companion.yml`, or the workflow file it selects."""
    config, _warnings = companion_config.load_config(str(root / companion_config.CONFIG_REL))
    chosen = config.get("workflow")
    if chosen == "shipped":
        return {}
    if isinstance(chosen, str) and chosen.strip():
        path = root / ".specify" / "companion" / "workflows" / f"{chosen.strip()}.yml"
        config, _warnings = companion_config.load_config(str(path))
    found = config
    for key in ("commands", "specify", "decisions", "classify-size", size):
        found = found.get(key) if isinstance(found, dict) else None
    return found if isinstance(found, dict) else {}


def steps_to_run(root: Path, feature_dir: Path) -> dict:
    """`{plan, tasks, warns}` for the recorded size, by the project's own routing."""
    ctx = _ctx(feature_dir)
    size = str(ctx.get("size"))
    verdict = {**SHIPPED_ROUTES.get(size, {}), **project_route(root, size)}
    folds, log = verdict.get("folds") or [], canonical_log(ctx)
    plan = "plan" not in folds and not _has_complete(log, "plan")
    # Implement needs tasks.md, and only a folded plan writes it in passing.
    tasks = not _has_complete(log, "tasks") and ("tasks" not in folds or "plan" not in folds)
    return {"plan": plan, "tasks": tasks, "warns": verdict.get("warns") or ""}


def answered(root: Path, request: str) -> None:
    folder = find_spec(root, request)
    questions = open_questions(folder)
    if questions:
        raise Stop("The spec still waits for your answer:\n" + "\n".join(f"  - {q}" for q in questions)
                   + f"\nRun the specify command naming {folder}, with your answers, then resume this run.")


def place(root: Path, request: str) -> dict:
    folder = find_spec(root, request)
    worktree = next(p for p in folder.parents if (p / ".specify").is_dir())
    here = worktree.resolve() == root.resolve()
    named = folder.relative_to(worktree).as_posix() if here else str(folder)
    route = steps_to_run(worktree, folder)
    return {
        "dir": named,
        "args": f"{named} {STEP_NOTE}" + ("" if here else
                f" This spec has its own worktree: change into {worktree} before every command, and read and edit "
                "files only there."),
        "spec_file": str(feature_spec_path(folder)),
        "plan_file": str(folder / "plan.md"),
        "review": f"{route['warns']}. Review the spec before planning." if route["warns"]
                  else "Review the spec before planning.",
        "plan": route["plan"], "tasks": route["tasks"],
    }


def state(feature_dir: Path) -> dict:
    """After a build or a converge: whether converge has a look to take, and whether tasks are left to build."""
    ctx = _ctx(feature_dir)
    every, done = parse_task_markers(feature_dir / "tasks.md")
    left = [t for t in dict.fromkeys(every) if t not in done]
    check = ctx.get("requirements_check") if isinstance(ctx.get("requirements_check"), dict) else {}
    clean = check.get("ran") in ("worker", "session") and check.get("found") == 0
    waits_for_a_person = clean and not left and wc.open_hand_checks(feature_dir)[0] > 0
    return {
        "status": ctx.get("status"),
        "converge": ctx.get("status") == "implemented" and not waits_for_a_person,
        "again": bool(left) and ctx.get("status") not in CLOSED,
        "left": left,
    }


def finish(feature_dir: Path) -> dict:
    """The run's last word. Tasks two rounds left open become a concern, as in auto."""
    end = state(feature_dir)
    if end["again"]:
        note = f"Still open after two rounds: {', '.join(end['left'])}"
        wc.append_capture_entries(feature_dir, "concerns", "note", [json.dumps({"note": note, "step": "implement"})])
        end["message"] = f"{note}. Build them, then run converge."
    elif end["status"] == "completed":
        end["message"] = f"Completed: {feature_dir}"
    else:
        end["message"] = f"{_ctx(feature_dir).get('last_action') or end['status']}: {feature_dir}"
    return end


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    parser.add_argument("ask", choices=["answered", "place", "state", "finish", "route"])
    parser.add_argument("--feature-dir", default=None)
    args = parser.parse_args()
    root = wc._repo_root()
    try:
        request = os.environ.get("COMPANION_REQUEST", "")
        if args.ask == "answered":
            answered(root, request)
            return 0
        if args.ask == "place":
            out = place(root, request)
        else:
            folder = wc.resolve_feature_dir(root, args.feature_dir)
            if folder is None:
                raise Stop("No spec folder found. Pass --feature-dir <the spec folder>.")
            if args.ask == "route":
                route = steps_to_run(root, folder)
                print("[companion] Next: " + ", ".join([s for s in ("plan", "tasks") if route[s]] + ["implement"]))
                return 0
            out = state(folder) if args.ask == "state" else finish(folder)
    except Stop as stop:
        print(f"[companion] {stop}", file=sys.stderr)
        return 1
    print(json.dumps(out, ensure_ascii=True))
    return 0


if __name__ == "__main__":
    from spec_context import utf8_streams

    utf8_streams()
    sys.exit(main())
