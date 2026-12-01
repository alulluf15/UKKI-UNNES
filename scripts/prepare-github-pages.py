import re
import sys
from pathlib import Path


def prefix_paths(content: str, base_path: str, is_css: bool) -> str:
    if is_css:
        pattern = re.compile(r"""url\((?P<quote>["']?)/(?P<path>(?!/)[^)"']*)(?P=quote)\)""")
    else:
        pattern = re.compile(
            r"""(?P<attribute>\b(?:href|src|action|poster|data-logo-light|data-logo-dark)\s*=\s*)(?P<quote>["'])/(?P<path>(?!/)[^"']*)\2""",
            re.IGNORECASE,
        )

    def replace(match: re.Match[str]) -> str:
        if is_css:
            return f"url({match.group('quote')}{base_path}/{match.group('path')}{match.group('quote')})"
        return (
            f"{match.group('attribute')}{match.group('quote')}"
            f"{base_path}/{match.group('path')}{match.group('quote')}"
        )

    return pattern.sub(replace, content)


def main() -> None:
    if len(sys.argv) != 3:
        raise SystemExit("Usage: prepare-github-pages.py <directory> <base-path>")

    directory = Path(sys.argv[1])
    base_path = "/" + sys.argv[2].strip("/")
    if base_path == "/":
        raise SystemExit("Base path must not be empty")

    for path in directory.rglob("*.html"):
        content = path.read_text(encoding="utf-8")
        path.write_text(prefix_paths(content, base_path, False), encoding="utf-8")

    for path in directory.rglob("*.css"):
        content = path.read_text(encoding="utf-8")
        path.write_text(prefix_paths(content, base_path, True), encoding="utf-8")


if __name__ == "__main__":
    main()
