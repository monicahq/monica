#!/usr/bin/env python3
"""Create the next spec folder, numbered the way the project chose, and point `.specify/feature.json` at it.

Two runs started together used to pick the same number, because each one listed `specs/`
and added one. The scan and the create now happen under one cross-process lock, and the
folder is made with a plain `mkdir`, so a second run always gets the next number.
`feature_numbering` in `.specify/init-options.json` picks sequential (`645-name`) or
timestamp (`20261103-142501-name`) folders, the same two spec-kit offers.

Prints the new folder, relative to the project, or its absolute path when `--worktree` made it in a new
git worktree. Stdlib only.
"""
from __future__ import annotations

import argparse
import json
import os
import re
import shlex
import shutil
import sys
import time
import unicodedata
from datetime import datetime
from pathlib import Path

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

import subprocess  # noqa: E402

from spec_context import _lock_root, _repo_root, atomic_write, pending_start_path  # noqa: E402

SEQUENTIAL = re.compile(r"^(\d{3,})-")
TIMESTAMP = re.compile(r"^\d{8}-\d{6}-")


_ASCII_LOWER = str.maketrans("ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")


def _slug(text: str) -> str:
    """Letters and digits of any script, the rule spec-kit's create-new-feature script uses; only A to Z is lowercased."""
    # A decomposed accent is its own character, not a letter, and would become a dash.
    name = unicodedata.normalize("NFC", text).translate(_ASCII_LOWER)
    slug = re.sub("-+", "-", "".join(c if c.isalpha() or c.isdecimal() else "-" for c in name)).strip("-")
    return slug or "feature"


def _numbering(root: Path) -> str:
    try:
        options = json.loads((root / ".specify" / "init-options.json").read_text(encoding="utf-8"))
    except (OSError, json.JSONDecodeError):
        return "sequential"
    return "timestamp" if isinstance(options, dict) and options.get("feature_numbering") == "timestamp" else "sequential"


def _branch_names(root: Path) -> list:
    """Local and remote branch names, so a teammate's `014-` branch claims its number before its folder lands here."""
    try:
        out = subprocess.run(["git", "branch", "-a", "--format=%(refname:short)"], cwd=root,
                             capture_output=True, encoding="utf-8", errors="replace", check=True).stdout
    except (OSError, subprocess.CalledProcessError):
        return []
    return [line.strip().rsplit("/", 1)[-1] for line in out.splitlines() if line.strip()]


def _next_number(specs: Path, branches: list) -> int:
    highest = 0
    names = [entry.name for entry in (specs.iterdir() if specs.is_dir() else [])] + branches
    for name in names:
        match = SEQUENTIAL.match(name)
        if match and not TIMESTAMP.match(name):
            highest = max(highest, int(match.group(1)))
    return highest + 1


class _ProjectLock:
    """One lock per project for the scan and the create; held only for those few file operations."""

    def __init__(self, root: Path):
        key = re.sub(r"[^A-Za-z0-9]+", "_", str(root.resolve()))[-120:]
        self.path = _lock_root() / f"mint-{key}.lock"

    def __enter__(self):
        self.fh = open(self.path, "a+")
        try:
            try:
                import fcntl
                fcntl.flock(self.fh, fcntl.LOCK_EX)
            except ImportError:
                import msvcrt
                self.fh.seek(0)
                msvcrt.locking(self.fh.fileno(), msvcrt.LK_LOCK, 1)
        except OSError as exc:
            print(f"[companion] Warning: minting without the folder lock ({exc}).", file=sys.stderr)
        return self

    def __exit__(self, *exc):
        self.fh.close()


def _claim(specs: Path, number: int, name: str) -> Path:
    """The folder for a number the request named: refused when another folder already holds that number."""
    taken = [e.name for e in specs.iterdir() if (m := SEQUENTIAL.match(e.name)) and int(m.group(1)) == number]
    folder = specs / f"{number:03d}-{name}"
    if any(t != folder.name for t in taken):
        raise SystemExit(f"[companion] Spec number {number} is already taken by specs/{taken[0]}; no folder minted.")
    if (folder / "spec.md").exists():
        raise SystemExit(f"[companion] {folder.name} already holds a spec; no folder minted.")
    folder.mkdir(exist_ok=True)
    return folder


def _git(root: Path, *args: str) -> subprocess.CompletedProcess:
    try:
        return subprocess.run(["git", *args], cwd=root, capture_output=True, encoding="utf-8", errors="replace")
    except OSError as exc:
        return subprocess.CompletedProcess(args, 1, "", str(exc))


def _no_worktree_reason(root: Path) -> str | None:
    """Why a new worktree makes no sense here, or None when it does."""
    if _git(root, "rev-parse", "--show-toplevel").returncode != 0:
        return "this folder is not a git repository"
    git_dir = (root / _git(root, "rev-parse", "--git-dir").stdout.strip()).resolve()
    common = (root / _git(root, "rev-parse", "--git-common-dir").stdout.strip()).resolve()
    if git_dir != common:
        return "this folder is already a linked worktree"
    if _git(root, "rev-parse", "--verify", "--quiet", "HEAD").returncode != 0:
        return "the repository has no commit to branch from"
    return None


def _copy_missing(src: Path, dest: Path) -> None:
    """Copy files `dest` lacks, so untracked Companion scripts reach the worktree; never overwrite one it has."""
    for file in [src] if src.is_file() else src.rglob("*"):
        target = dest / file.relative_to(src)
        if file.is_file() and not target.exists():
            target.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy2(file, target)


def _command_files(root: Path) -> list:
    """The Spec Kit commands each assistant has here. Git may ignore them, and then a new worktree starts without them."""
    folders = set()
    for path in (root / ".specify" / "integrations").glob("*.manifest.json"):
        try:
            files = json.loads(path.read_text(encoding="utf-8"))["files"]
        except (OSError, ValueError, KeyError, TypeError):
            continue
        for rel in files if isinstance(files, (dict, list)) else []:
            parts = Path(str(rel).replace("\\", "/")).parts
            at = next((i for i, part in enumerate(parts) if part.startswith("speckit")), 0)
            if at:
                folders.add("/".join(parts[:at]))
    return [entry for folder in sorted(folders) if ".." not in Path(folder).parts
            for entry in (root / folder).glob("speckit*")]


def _mint_in_worktree(root: Path, folder_name: str) -> Path:
    """Add a worktree beside the project on a branch named after the folder, and make the folder inside it."""
    top = Path(_git(root, "rev-parse", "--show-toplevel").stdout.strip()).resolve()
    tree = top.parent / f"{top.name}-{folder_name}"
    # A project in a subfolder of the repo keeps that subfolder inside the worktree.
    project = tree / root.resolve().relative_to(top)
    if tree.exists():
        raise SystemExit(f"[companion] {tree} already exists; no worktree or folder made.")
    if _git(root, "rev-parse", "--verify", "--quiet", f"refs/heads/{folder_name}").returncode == 0:
        raise SystemExit(f"[companion] Branch {folder_name} already exists; no worktree or folder made.")
    added = _git(root, "worktree", "add", "-q", "-b", folder_name, str(tree))
    if added.returncode != 0:
        raise SystemExit(f"[companion] git worktree add failed; no folder made.\n{added.stderr.strip()}")
    try:
        for src in [root / ".specify", *_command_files(root)]:
            _copy_missing(src, project / src.relative_to(root))
        folder = project / "specs" / folder_name
        folder.mkdir(parents=True)
        atomic_write(project / ".specify" / "feature.json", {"feature_directory": f"specs/{folder_name}"})
    except OSError as exc:
        # Half a worktree would block every retry on "branch already exists".
        _git(root, "worktree", "remove", "--force", str(tree))
        _git(root, "branch", "-D", folder_name)
        raise SystemExit(f"[companion] Could not set up the worktree ({exc}); it was removed and no folder made.")
    # A specify start saved before the folder existed is keyed by project; hand it to the worktree.
    pending = pending_start_path(root)
    if pending.exists():
        os.replace(pending, pending_start_path(project))
    if _git(root, "status", "--porcelain").stdout.strip():
        print("[companion] Uncommitted changes stayed in the main checkout; the worktree starts from the last commit.",
              file=sys.stderr)
    print(f"[companion] Worktree: {project} on branch {folder_name}. Open it: code {shlex.quote(str(project))}",
          file=sys.stderr)
    return folder


def mint(root: Path, short_name: str, now: datetime | None = None, branches: bool = False,
         number: int | None = None, worktree: bool = False) -> Path:
    if not (root / ".specify").is_dir():
        raise SystemExit(f"[companion] {root} is not a Spec Kit project (no .specify/); no folder minted.")
    if worktree and (reason := _no_worktree_reason(root)):
        print(f"[companion] No worktree: {reason}; making the spec here.", file=sys.stderr)
        worktree = False
    specs = root / "specs"
    if not worktree:
        specs.mkdir(exist_ok=True)
    name = _slug(short_name)
    timestamped = _numbering(root) == "timestamp"
    claimed = _branch_names(root) if branches or worktree else []
    with _ProjectLock(root):
        if worktree:
            if number is not None:
                taken = [e.name for e in (specs.iterdir() if specs.is_dir() else [])
                         if (m := SEQUENTIAL.match(e.name)) and int(m.group(1)) == number]
                if taken:
                    raise SystemExit(f"[companion] Spec number {number} is already taken by specs/{taken[0]}; no folder minted.")
                prefix = f"{number:03d}"
            else:
                prefix = (now or datetime.now()).strftime("%Y%m%d-%H%M%S") if timestamped else f"{_next_number(specs, claimed):03d}"
            return _mint_in_worktree(root, f"{prefix}-{name}")
        if number is not None:
            folder = _claim(specs, number, name)
            atomic_write(root / ".specify" / "feature.json", {"feature_directory": folder.relative_to(root).as_posix()})
            return folder
        for _ in range(50):
            prefix = (now or datetime.now()).strftime("%Y%m%d-%H%M%S") if timestamped else f"{_next_number(specs, claimed):03d}"
            folder = specs / f"{prefix}-{name}"
            try:
                folder.mkdir()
                break
            except FileExistsError:
                # Sequential: the next scan sees this folder and moves past it. Timestamp: wait for the next second.
                if timestamped:
                    now = None
                    time.sleep(1)
        else:
            raise SystemExit("[companion] Could not mint a spec folder after 50 tries.")
        atomic_write(root / ".specify" / "feature.json", {"feature_directory": folder.relative_to(root).as_posix()})
    return folder


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    parser.add_argument("--short-name", required=True, help="2–4 words naming the change")
    parser.add_argument("--branches", action="store_true", help="also count numbers that git branches already claim")
    parser.add_argument("--number", type=int, help="the spec number the request named, used as given")
    parser.add_argument("--worktree", action="store_true",
                        help="make the folder in a new git worktree beside the project, on a branch of the same name")
    args = parser.parse_args()
    root = _repo_root()
    folder = mint(root, args.short_name, branches=args.branches, number=args.number, worktree=args.worktree)
    print(folder.relative_to(root).as_posix() if folder.is_relative_to(root) else folder.as_posix())
    return 0


if __name__ == "__main__":
    from spec_context import utf8_streams

    utf8_streams()
    raise SystemExit(main())
