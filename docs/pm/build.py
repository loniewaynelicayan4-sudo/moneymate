"""Build the MoneyMate project management document set.

For every Markdown file under docs/pm/<phase>/ this script:
  1. renders each ```mermaid block to a PNG in docs/pm/.build/,
  2. substitutes a temporary Markdown copy that embeds those PNGs,
  3. runs Pandoc to produce a .docx beside the source file.

Usage: python docs/pm/build.py
"""

from __future__ import annotations

import os
import re
import shutil
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent
BUILD = ROOT / ".build"
MERMAID_RE = re.compile(r"```mermaid[ \t]*\r?\n(.*?)```", re.DOTALL)

PANDOC_CANDIDATES = [
    os.environ.get("PANDOC"),
    str(Path(os.environ.get("LOCALAPPDATA", "")) / "Programs" / "pandoc" / "pandoc.exe"),
    shutil.which("pandoc"),
]


def find_pandoc() -> str:
    for candidate in PANDOC_CANDIDATES:
        if candidate and Path(candidate).exists():
            return str(candidate)
    raise SystemExit("Pandoc not found. Install it or set the PANDOC environment variable.")


def find_npx() -> str:
    for name in ("npx.cmd", "npx"):
        found = shutil.which(name)
        if found:
            return found
    raise SystemExit("npx not found. Node.js is required to render Mermaid diagrams.")


def render_mermaid(source: str, target: Path, index: int) -> Path:
    mmd = BUILD / f"{target.stem}-{index}.mmd"
    png = BUILD / f"{target.stem}-{index}.png"
    mmd.write_text(source, encoding="utf-8")

    if not png.exists() or png.stat().st_mtime < mmd.stat().st_mtime:
        result = subprocess.run(
            [
                find_npx(),
                "-y",
                "@mermaid-js/mermaid-cli",
                "-i",
                str(mmd),
                "-o",
                str(png),
                "-b",
                "white",
                "--size",
                "1600",
                "-q",
            ],
            capture_output=True,
            text=True,
        )
        if result.returncode != 0 or not png.exists():
            print(result.stdout[-2000:])
            print(result.stderr[-2000:])
            raise SystemExit(f"Mermaid render failed for {mmd}")

    return png


def build_document(md: Path, pandoc: str) -> Path:
    text = md.read_text(encoding="utf-8")
    counter = {"index": 0}

    def replace(match: re.Match[str]) -> str:
        counter["index"] += 1
        index = counter["index"]
        png = render_mermaid(match.group(1), md, index)
        relative = os.path.relpath(png, md.parent).replace("\\", "/")
        return f"![Diagram {index}]({relative})"

    rendered = MERMAID_RE.sub(replace, text)
    temp = md.parent / f".tmp_{md.stem}.md"
    temp.write_text(rendered, encoding="utf-8")

    docx = md.with_suffix(".docx")
    try:
        result = subprocess.run(
            [
                pandoc,
                str(temp),
                "-o",
                str(docx),
                "--standalone",
                "--toc",
                "--toc-depth=2",
                "--resource-path",
                str(md.parent),
            ],
            capture_output=True,
            text=True,
            cwd=str(md.parent),
        )
        if result.returncode != 0:
            print(result.stderr[-3000:])
            raise SystemExit(f"Pandoc failed for {md}")
    finally:
        temp.unlink(missing_ok=True)

    return docx


def main() -> None:
    BUILD.mkdir(parents=True, exist_ok=True)
    pandoc = find_pandoc()

    documents = sorted(
        path
        for path in ROOT.rglob("*.md")
        if ".build" not in path.parts and not path.name.startswith(".tmp_")
    )
    if not documents:
        raise SystemExit("No Markdown documents found.")

    for md in documents:
        docx = build_document(md, pandoc)
        print(f"built {docx.relative_to(ROOT)}")

    print(f"\n{len(documents)} document(s) exported with {pandoc}")


if __name__ == "__main__":
    sys.exit(main())
