#!/usr/bin/env python3
"""Make a cover image in the site's style: text on the left, stitched art on the right.

    cover.py --title "The *Dutch* Claude Community" \\
             --kicker "claudecommunity.nl" \\
             --lead "Meetups, talks and good company." \\
             --art sampler --out social-card.png

    cover.py --title "Claude Community Meetup #6" --meta "Thu 14 Jan / Utrecht" \\
             --art text:UTRECHT --theme delft --size 1080x1080 --out utrecht.png

Words between *asterisks* in the title are set in italic thread colour.

--art       sampler           the home page sampler (--year, --greeting)
            motif:NAME        one motif, e.g. motif:tulip (see `stitch.php list`)
            text:WORD         stitched lettering; use \\n for a second line
            file:PATH         a drawing of your own (a grid text file)
            none              text only
--theme     paper (default), dark or delft
--size      WIDTHxHEIGHT in pixels; default 1200x630. Square and portrait
            sizes put the art below the text.

The site has to be running (`make up`): the page is rendered by the local web
server so that it uses the real fonts. Two temporary files are placed in
src/public while the image is made and removed afterwards.
"""

from __future__ import annotations

import argparse
import html
import re
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
from _common import REPO, SKILL, screenshot, stitch  # noqa: E402

PUBLIC = REPO / "src" / "public"
# Thread colours on each background; "delft" cloth needs the light threads.
STITCH_THEME = {"paper": "paper", "dark": "dark", "delft": "delft"}


def art(spec: str, theme: str, year: str | None, greeting: str) -> tuple[str, str]:
    """Return the SVG and extra classes for the art block."""
    options = [f"--theme={STITCH_THEME[theme]}", "--padding=0"]
    kind, _, value = spec.partition(":")
    if kind == "sampler":
        extra = [f"--greeting={greeting}"] + ([f"--year={year}"] if year else [])
        return stitch("sampler", *options, *extra), "cover__art--framed"
    if kind == "motif":
        return stitch("motif", value, *options), "cover__art--small"
    if kind == "text":
        return stitch("text", value, "--align=center", *options), ""
    if kind == "file":
        # The container cannot see files outside src/, so the grid goes in through a copy.
        temporary = REPO / "src" / "_drawing.txt"
        temporary.write_text(Path(value).read_text())
        try:
            return stitch("grid", "_drawing.txt", *options), ""
        finally:
            temporary.unlink()
    sys.exit(f"Unknown --art '{spec}'. Use sampler, motif:NAME, text:WORD, file:PATH or none.")


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("--title", required=True)
    parser.add_argument("--kicker", default="")
    parser.add_argument("--lead", default="")
    parser.add_argument("--meta", default="", help="a line in monospace under the text, e.g. date and place")
    parser.add_argument("--art", default="sampler")
    parser.add_argument("--year", help="year on the sampler")
    parser.add_argument("--greeting", default="WELKOM", help="word on the sampler")
    parser.add_argument("--theme", default="paper", choices=sorted(STITCH_THEME))
    parser.add_argument("--size", default="1200x630")
    parser.add_argument("--port", default="8080", help="port of the local site")
    parser.add_argument("--out", type=Path, required=True)
    args = parser.parse_args()

    size = re.fullmatch(r"(\d+)x(\d+)", args.size)
    if not size:
        sys.exit("--size must look like 1200x630")
    width, height = int(size.group(1)), int(size.group(2))
    if width < 500:
        sys.exit("--size must be at least 500 pixels wide")

    title = re.sub(r"\*(.+?)\*", r"<em>\1</em>", html.escape(args.title))
    classes = ["cover", f"cover--{args.theme}"]
    if len(args.title.replace("*", "")) > 34:
        classes.append("cover--long")

    art_block = ""
    if args.art == "none":
        classes.append("cover--no-art")
    else:
        svg, art_class = art(args.art, args.theme, args.year, args.greeting)
        art_block = f'<div class="cover__art {art_class}">{svg}</div>'

    parts = []
    if args.kicker:
        parts.append(f'<p class="cover__kicker"><span>xxx</span> {html.escape(args.kicker)}</p>')
    parts.append(f"<h1>{title}</h1>")
    if args.lead:
        parts.append(f'<p class="cover__lead">{html.escape(args.lead)}</p>')
    if args.meta:
        parts.append(f'<p class="cover__meta">{html.escape(args.meta)}</p>')

    page = PUBLIC / "_cover.html"
    style = PUBLIC / "_cover.css"
    try:
        # No inline styles: the site's Content-Security-Policy would block them.
        style.write_text((SKILL / "templates" / "cover.css").read_text())
        page.write_text(
            '<!doctype html><html lang="en"><head><meta charset="utf-8">'
            '<link rel="stylesheet" href="/assets/css/site.css"><link rel="stylesheet" href="/_cover.css"></head>'
            f'<body class="{" ".join(classes)}"><div class="cover__text">{"".join(parts)}</div>{art_block}</body></html>'
        )
        screenshot(f"http://localhost:{args.port}/_cover.html", args.out.resolve(), width, height)
    finally:
        page.unlink(missing_ok=True)
        style.unlink(missing_ok=True)

    print(f"{args.out} ({width}x{height})")


if __name__ == "__main__":
    main()
