#!/usr/bin/env python3
"""Start and stop the app a project names under `app:` in `.specify/companion.yml`.

    run-app.py start --run "<app.start>" --url <app.url>
    run-app.py stop <the folder start printed>

The caller passes the command, so the person sees what runs, as with a `command`
hook or `--verify-run`. A guard process owns the app: it ends the app when `stop`
asks, and on its own after LIFE seconds when the caller's session died. An app
that already answers is reported and never stopped. Stdlib only.
"""
from __future__ import annotations

import argparse
import http.client
import ipaddress
import os
import shlex
import shutil
import signal
import socket
import ssl
import subprocess
import sys
import tempfile
import time
from pathlib import Path
from urllib.parse import urlsplit

#: Under the two minutes many assistants give one shell call, so the call ends by itself.
START_WAIT = 75
LIFE = 30 * 60
PREFIX = "speckit-app-"


def not_local(url: str) -> str:
    """Why this address may not be tried, or "": whoever tries the app clicks and submits, so never on a live site."""
    try:
        parts = urlsplit(url)
        port = parts.port or (443 if parts.scheme == "https" else 80)
        if parts.scheme not in ("http", "https") or not parts.hostname:
            return f"{url} is not an http address"
        found = {info[4][0].split("%")[0] for info in socket.getaddrinfo(parts.hostname, port)}
    except (OSError, ValueError) as err:
        return f"{url} cannot be read: {err}"
    return "" if all(ipaddress.ip_address(a).is_loopback for a in found) else f"{url} is not on this machine"


def answers(url: str) -> bool:
    """Whether anything speaks HTTP there; an error page counts, a proxy or a redirect is never followed."""
    parts = urlsplit(url)
    if parts.scheme == "https":
        conn = http.client.HTTPSConnection(parts.hostname, parts.port, timeout=3,
                                           context=ssl._create_unverified_context())  # a self-signed local certificate counts
    else:
        conn = http.client.HTTPConnection(parts.hostname, parts.port, timeout=3)
    try:
        conn.request("GET", (parts.path or "/") + (f"?{parts.query}" if parts.query else ""))
        conn.getresponse()
        return True
    except (OSError, http.client.HTTPException):
        return False
    finally:
        conn.close()


def end_tree(proc: subprocess.Popen) -> None:
    """End the app and everything it started."""
    if os.name == "nt":
        subprocess.run(["taskkill", "/F", "/T", "/PID", str(proc.pid)], capture_output=True)
        return
    for sig, wait in ((signal.SIGTERM, 5), (signal.SIGKILL, 1)):
        until = time.monotonic() + wait
        try:
            os.killpg(proc.pid, sig)
            while time.monotonic() < until:
                proc.poll()
                os.killpg(proc.pid, 0)
                time.sleep(0.1)
        except (ProcessLookupError, PermissionError):
            return


def guard(folder: Path, command: str) -> int:
    signal.signal(signal.SIGTERM, lambda *_: sys.exit(1))
    proc = subprocess.Popen(command, shell=True, stdin=subprocess.DEVNULL, start_new_session=True)
    until = time.monotonic() + LIFE
    try:
        while proc.poll() is None and time.monotonic() < until and not (folder / "stop").exists():
            time.sleep(0.2)
    finally:
        signal.signal(signal.SIGTERM, signal.SIG_IGN)
        end_tree(proc)
        if time.monotonic() < until:
            (folder / "ended").touch()
        else:
            shutil.rmtree(folder, ignore_errors=True)  # nobody is left to call stop
    return 0


def stop(folder: Path) -> int:
    if not folder.name.startswith(PREFIX) or not (folder / "app.log").is_file():
        print(f"Nothing to stop: {folder} is not a folder start printed, or it was stopped before.")
        return 1
    (folder / "stop").touch()
    until = time.monotonic() + 15
    while not (folder / "ended").exists():
        if time.monotonic() > until:
            print(f"The app did not confirm that it stopped. Its output is in {folder / 'app.log'}")
            return 1
        time.sleep(0.1)
    shutil.rmtree(folder, ignore_errors=True)
    print("Stopped.")
    return 0


def start(command: str, url: str) -> int:
    problem = not_local(url) or ("" if command.strip() else "the start command is empty")
    if problem:
        print(f"Did not start: {problem}.")
        return 1
    if answers(url):
        print(f"Already running: {url}. This run did not start it, so never stop it.")
        return 0
    folder = Path(tempfile.mkdtemp(prefix=PREFIX))
    with open(folder / "app.log", "wb") as log:
        subprocess.Popen([sys.executable, os.path.abspath(__file__), "guard", str(folder), "--run", command],
                         stdin=subprocess.DEVNULL, stdout=log, stderr=log, start_new_session=True)
    until = time.monotonic() + START_WAIT
    reason = f"nothing answered at {url} within {START_WAIT} seconds"
    while time.monotonic() < until:
        if (folder / "ended").exists():
            reason = "the start command ended; it has to keep running while the app is up"
            if answers(url):
                reason += f". It left something running at {url} that this script cannot stop"
            break
        if answers(url):
            print(f"Started: {url}\nStop it with: python3 {shlex.quote(os.path.abspath(__file__))} stop {shlex.quote(str(folder))}")
            return 0
        time.sleep(0.3)
    tail = (folder / "app.log").read_text(encoding="utf-8", errors="replace").splitlines()[-15:]
    print("\n".join([f"Did not start: {reason}.", *tail]))
    stop(folder)
    return 1


def main() -> int:
    from spec_context import utf8_streams

    utf8_streams()
    parser = argparse.ArgumentParser(description="Start or stop the project's app.")
    calls = parser.add_subparsers(dest="call", required=True)
    begin = calls.add_parser("start")
    begin.add_argument("--run", required=True)
    begin.add_argument("--url", required=True)
    calls.add_parser("stop").add_argument("folder", type=Path)
    own = calls.add_parser("guard")
    own.add_argument("folder", type=Path)
    own.add_argument("--run", required=True)
    args = parser.parse_args()
    if args.call == "start":
        return start(args.run, args.url)
    return stop(args.folder) if args.call == "stop" else guard(args.folder, args.run)


if __name__ == "__main__":
    sys.exit(main())
