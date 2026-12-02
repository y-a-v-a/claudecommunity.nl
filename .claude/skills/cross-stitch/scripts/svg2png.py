#!/usr/bin/env python3
"""Turn an SVG file into a PNG with headless Chrome.

    svg2png.py tulip.svg tulip.png                 natural size of the SVG
    svg2png.py tulip.svg tulip.png --width 1080    scaled to 1080 pixels wide
    svg2png.py tulip.svg tulip.png --opaque white  on a background colour

The background is transparent unless --opaque is given (or the SVG paints its
own, as `stitch.php --background` does).
"""

from __future__ import annotations

import argparse
import re
import subprocess
import sys
import tempfile
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
from _common import screenshot  # noqa: E402

# Chrome's window cannot be narrower than this; smaller images are rendered
# larger and scaled down afterwards.
MIN_WINDOW = 500


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("svg", type=Path)
    parser.add_argument("png", type=Path)
    parser.add_argument("--width", type=int, help="width of the PNG in pixels")
    parser.add_argument("--opaque", metavar="COLOUR", help="background colour, e.g. '#f5f0e6'")
    args = parser.parse_args()

    source = args.svg.read_text()
    box = re.search(r'viewBox="\s*[-\d.]+[ ,]+[-\d.]+[ ,]+([\d.]+)[ ,]+([\d.]+)', source)
    if not box:
        sys.exit("The SVG has no viewBox; cannot work out its proportions.")
    ratio = float(box.group(2)) / float(box.group(1))

    natural = re.search(r'<svg[^>]*\swidth="([\d.]+)"', source)
    width = args.width or (round(float(natural.group(1))) if natural else round(float(box.group(1))))
    height = round(width * ratio)

    factor = 1
    while width * factor < MIN_WINDOW:
        factor += 1

    with tempfile.TemporaryDirectory() as directory:
        page = Path(directory) / "page.html"
        background = f"background:{args.opaque};" if args.opaque else ""
        page.write_text(
            f'<!doctype html><html><body style="margin:0;{background}">'
            f'<img src="{args.svg.resolve().as_uri()}" width="{width * factor}" height="{height * factor}" style="display:block">'
            "</body></html>"
        )
        screenshot(page.as_uri(), args.png.resolve(), width * factor, height * factor, transparent=not args.opaque)

    if factor > 1:
        # sips ships with macOS; elsewhere, leave the larger image and say so.
        scaled = subprocess.run(["sips", "-z", str(height), str(width), str(args.png)], capture_output=True)
        if scaled.returncode != 0:
            print(f"Note: wrote {width * factor}x{height * factor}; scale it down to {width}x{height} yourself.", file=sys.stderr)
            return

    print(f"{args.png} ({width}x{height})")


if __name__ == "__main__":
    main()
