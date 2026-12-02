"""Shared helpers for the cross-stitch scripts: finding the repository and Chrome."""

from __future__ import annotations

import os
import shutil
import subprocess
import sys
from pathlib import Path

SKILL = Path(__file__).resolve().parent.parent
REPO = SKILL.parent.parent.parent

CHROME_CANDIDATES = [
    "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome",
    "/Applications/Chromium.app/Contents/MacOS/Chromium",
    "google-chrome",
    "google-chrome-stable",
    "chromium",
    "chromium-browser",
]


def chrome() -> str:
    override = os.environ.get("CHROME")
    for candidate in ([override] if override else []) + CHROME_CANDIDATES:
        path = candidate if os.path.isfile(candidate) else shutil.which(candidate)
        if path:
            return path
    sys.exit("No Chrome or Chromium found. Install one, or set CHROME=/path/to/chrome.")


def screenshot(url: str, out: Path, width: int, height: int, transparent: bool = False) -> None:
    """Capture a page at exactly width x height pixels with headless Chrome."""
    command = [
        chrome(),
        "--headless=new",
        "--hide-scrollbars",
        "--force-device-scale-factor=1",
        "--virtual-time-budget=4000",
        f"--window-size={width},{height}",
        f"--screenshot={out}",
    ]
    if transparent:
        command.append("--default-background-color=00000000")
    result = subprocess.run(command + [url], capture_output=True, text=True)
    if result.returncode != 0 or not out.exists():
        sys.exit("Chrome could not make the screenshot:\n" + result.stderr[-2000:])


def stitch(*arguments: str) -> str:
    """Run bin/stitch.php in the web container and return its output."""
    result = subprocess.run(
        ["docker", "compose", "exec", "-T", "web", "php", "bin/stitch.php", *arguments],
        cwd=REPO,
        capture_output=True,
        text=True,
    )
    if result.returncode != 0:
        sys.exit("bin/stitch.php failed (is the stack running? try `make up`):\n" + (result.stderr or result.stdout))
    if result.stderr.strip():
        print(result.stderr.strip(), file=sys.stderr)
    return result.stdout
