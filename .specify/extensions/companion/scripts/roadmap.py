#!/usr/bin/env python3
"""Split one oversized change into linked specs, after a person said yes.

Reads the slices as JSON on stdin. The spec folder specify made becomes the parent: it gets `roadmap.md`.
Each slice gets its own numbered folder with a short `spec.md` and a record whose `parent` names that folder.
Nothing is written unless every slice is valid. Stdlib only.
"""
from __future__ import annotations

import argparse
import importlib
import json
import shutil
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
mint = importlib.import_module("mint-spec-dir").mint
wc = importlib.import_module("write-context")
from capture import append_decisions, set_fields  # noqa: E402
from spec_context import (  # noqa: E402
    _now_iso, append_complete, atomic_write, canonical_log, commit_log, feature_spec_path, read_ctx,
)


class Refused(Exception):
    pass


def _texts(value) -> list[str]:
    return [" ".join(str(v).split()) for v in value if str(v).strip()] if isinstance(value, list) else []


def parse(raw: str) -> dict:
    try:
        plan = json.loads(raw)
    except ValueError as exc:
        raise Refused(f"the slices are not valid JSON: {exc}")
    slices = plan.get("slices") if isinstance(plan, dict) else None
    if not isinstance(slices, list) or len(slices) < 2:
        raise Refused("a roadmap needs at least two slices")
    out = []
    for number, given in enumerate(slices, 1):
        given = given if isinstance(given, dict) else {}
        one = {key: " ".join(str(given.get(key) or "").split()) for key in ("name", "title", "goal")}
        missing = [key for key, text in one.items() if not text]
        if missing:
            raise Refused(f"slice {number} has no {', '.join(missing)}")
        needs = given.get("needs") or []
        if not isinstance(needs, list) or any(type(n) is not int or not 1 <= n < number for n in needs):
            raise Refused(f"slice {number} may only need slices before it")
        out.append({**one, "needs": needs, "includes": _texts(given.get("includes")),
                    "leaves_out": _texts(given.get("leaves_out"))})
    title, intent = (" ".join(str(plan.get(key) or "").split()) for key in ("title", "intent"))
    if not title or not intent:
        raise Refused("the roadmap needs a title and an intent")
    return {"title": title, "intent": intent, "slices": out}


def _bullets(items: list[str], empty: str) -> str:
    return "\n".join(f"- {item}" for item in items) or f"- {empty}"


def slice_text(one: dict, parent: Path, needed: list[Path]) -> str:
    needs = "".join(f"\n**Needs**: [{n.name}](../{n.name}/spec.md)" for n in needed)
    return f"""# {one['title']}

**Part of**: [{parent.name}](../{parent.name}/roadmap.md){needs}

After this slice, a person can {one['goal']}.

## In this slice

{_bullets(one['includes'], 'What the goal says')}

## Non-goals

{_bullets(one['leaves_out'], 'None')}
"""


def roadmap_text(plan: dict, folders: list[Path]) -> str:
    def cell(text: str) -> str:
        return text.replace("|", "\\|")

    rows = "\n".join(
        f"| {n} | [{cell(one['title'])}](../{folder.name}/spec.md) | {cell(one['goal'])} | "
        f"{', '.join(map(str, one['needs'])) or 'nothing'} |"
        for n, (one, folder) in enumerate(zip(plan["slices"], folders), 1))
    return f"""# Roadmap: {plan['title']}

{plan['intent']}

| # | Slice | After it, a person can | Needs |
|---|---|---|---|
{rows}

Each slice is a spec of its own and runs through every step by itself. This folder gets no plan and no tasks.
"""


def split(root: Path, parent: Path, plan: dict, answer: str) -> list[Path]:
    ctx = read_ctx(parent / ".spec-context.json")
    if ctx.get("unattended") is True:
        raise Refused("nobody is here to say yes: an unattended run never splits a change")
    if ctx.get("parent"):
        raise Refused(f"{parent.name} is already a slice of {ctx['parent']}")
    for made in (parent / "roadmap.md", feature_spec_path(parent)):
        if made.exists():
            raise Refused(f"{made.relative_to(root).as_posix()} already exists")

    folders: list[Path] = []
    before = (parent / ".spec-context.json").read_bytes()
    try:
        for one in plan["slices"]:
            folder = mint(root, one["name"], branches=True)
            folders.append(folder)
            needed = [folders[n - 1] for n in one["needs"]]
            (folder / "spec.md").write_text(slice_text(one, parent, needed), encoding="utf-8")
            set_fields(folder, [f"parent={parent.name}", f"intent={one['goal']}", "workflow=companion"])
            record = read_ctx(folder / ".spec-context.json")
            record.update(currentStep="specify", status="draft", history=[])
            atomic_write(folder / ".spec-context.json", record)
        close_parent(parent, plan, folders, answer)
        (parent / "roadmap.md").write_text(roadmap_text(plan, folders), encoding="utf-8")
    except BaseException:
        # Half a split would number the slices twice on the next try.
        for folder in folders:
            shutil.rmtree(folder, ignore_errors=True)
        (parent / "roadmap.md").unlink(missing_ok=True)
        (parent / ".spec-context.json").write_bytes(before)
        raise
    finally:
        # Minting moves the pointer to the last slice; on a draft, the turn's end would record this specify there.
        atomic_write(root / ".specify" / "feature.json", {"feature_directory": parent.relative_to(root).as_posix()})
    return folders


def close_parent(parent: Path, plan: dict, folders: list[Path], answer: str) -> None:
    """Record the person's answer and end specify. The parent is never planned or built, so it keeps no step's status."""
    set_fields(parent, [f"intent={plan['intent']}", "workflow=companion", "size=oversized",
                        f"last_action=Split into {len(folders)} slices"])
    append_decisions(parent, [json.dumps({"decision": answer, "id": "roadmap", "by": "you",
                                          "why": f"Split into: {', '.join(f.name for f in folders)}"})])
    ctx = read_ctx(parent / ".spec-context.json")
    log = canonical_log(ctx)
    append_complete(log, "specify", by="extension", at=_now_iso())
    ctx.update(currentStep="specify", status="draft")
    commit_log(ctx, log)
    atomic_write(parent / ".spec-context.json", ctx)


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    parser.add_argument("--feature-dir", required=True, help="the spec folder that becomes the parent")
    parser.add_argument("--answer", required=True, help="what the person said when asked to split")
    args = parser.parse_args()
    root = wc._repo_root()
    try:
        parent = wc.resolve_feature_dir(root, args.feature_dir)
        if parent is None or not parent.is_dir():
            raise Refused(f"no spec folder at {args.feature_dir}")
        if not args.answer.strip():
            raise Refused("--answer is empty: only a person's yes splits a change")
        # The slices go beside the parent, also when it sits in a worktree and this runs from the first checkout.
        parent = parent.resolve()
        root = next((p for p in parent.parents if (p / ".specify").is_dir()), None)
        if root is None or not (parent / ".spec-context.json").is_file():
            raise Refused(f"{args.feature_dir} is not a spec folder specify made")
        plan = parse(sys.stdin.read())
        folders = split(root, parent, plan, args.answer.strip())
    except Refused as why:
        print(f"[companion] Nothing was split: {why}.", file=sys.stderr)
        return 2
    print(f"[companion] Roadmap: {(parent / 'roadmap.md').relative_to(root).as_posix()}")
    for folder in folders:
        print(f"[companion] Slice: {folder.relative_to(root).as_posix()}")
    print(f"[companion] Commit these, then run the next command from {root}")
    print(f"[companion] Start with: /speckit.companion.specify {folders[0].relative_to(root).as_posix()} {plan['slices'][0]['goal']}")
    return 0


if __name__ == "__main__":
    from spec_context import utf8_streams

    utf8_streams()
    sys.exit(main())
