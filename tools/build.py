#!/usr/bin/env python3
"""Create deterministic, versioned WordPress ZIPs from the approved manifest."""
import argparse
import hashlib
import json
import re
import subprocess
import sys
from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED

ROOT = Path(__file__).resolve().parents[1]
MANIFEST = json.loads((ROOT / "plugins.json").read_text())
BLOCKED_NAMES = {"wp-config.php", "auth.json", ".env", ".DS_Store", "Thumbs.db"}
BLOCKED_SUFFIXES = {".sql", ".sqlite", ".sqlite3", ".log", ".pyc", ".pem", ".key", ".p12", ".pfx"}
BLOCKED_DIRS = {".git", "node_modules", "vendor", "__pycache__"}


def build(slug, output):
    config = MANIFEST[slug]
    source = ROOT / config["path"]
    entry = (source / config["entry"]).read_text()
    version = re.search(r"^\s*\* Version:\s*(\S+)", entry, re.M)
    if not version:
        raise SystemExit(f"{slug} has no plugin Version header")
    version = version[1]
    constant_name = config.get("version_constant")
    if constant_name:
        constant = re.search(r"(?:define\(\s*['\"]" + re.escape(constant_name)
                             + r"['\"]\s*,\s*|const\s+" + re.escape(constant_name)
                             + r"\s*=\s*)['\"]([^'\"]+)['\"]", entry)
        if not constant or constant[1] != version:
            raise SystemExit(f"{slug} has inconsistent version metadata")
    readme = source / "readme.txt"
    if readme.exists():
        stable = re.search(r"^Stable tag:\s*(\S+)", readme.read_text(), re.M)
        if stable and stable[1] != version:
            raise SystemExit(f"{slug} readme Stable tag differs from Version")
    excluded = set(config.get("exclude_dirs", []))
    if excluded - {"node_modules"}:
        raise SystemExit(f"Unsupported build exclusions: {slug}")
    candidates = [path for path in source.rglob("*") if not set(path.relative_to(source).parts) & excluded]
    if source.is_symlink() or any(path.is_symlink() for path in candidates):
        raise SystemExit(f"Symlinks are not allowed in package input: {slug}")
    paths = sorted(path for path in candidates if path.is_file())
    for path in paths:
        if path.is_symlink() or path.name in BLOCKED_NAMES or path.name.startswith(".env"):
            raise SystemExit(f"Unsafe package input: {path.relative_to(ROOT)}")
        if path.suffix in BLOCKED_SUFFIXES or set(path.relative_to(source).parts) & BLOCKED_DIRS:
            raise SystemExit(f"Unexpected package input: {path.relative_to(ROOT)}")
    output.mkdir(parents=True, exist_ok=True)
    archive = output / f"{slug}-{version}.zip"
    expected = {}
    with ZipFile(archive, "w", ZIP_DEFLATED, compresslevel=9) as package:
        for path in paths:
            name = slug + "/" + path.relative_to(source).as_posix()
            info = ZipInfo(name, (2026, 1, 1, 0, 0, 0))
            info.create_system = 3
            info.external_attr = 0o100644 << 16
            info.compress_type = ZIP_DEFLATED
            data = path.read_bytes()
            package.writestr(info, data, compresslevel=9)
            expected[name] = hashlib.sha256(data).hexdigest()
    with ZipFile(archive) as package:
        if package.testzip() or set(package.namelist()) != set(expected):
            raise SystemExit(f"ZIP integrity failure: {slug}")
        for name, digest in expected.items():
            if hashlib.sha256(package.read(name)).hexdigest() != digest:
                raise SystemExit(f"ZIP content mismatch: {name}")
    print(f"{archive.name} — {len(paths)} files")
    return hashlib.sha256(archive.read_bytes()).hexdigest(), archive.name


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("plugins", nargs="*", choices=None, help="Plugin slugs, defaults to all public plugins")
    parser.add_argument("--include-migration", action="store_true")
    parser.add_argument("--output", type=Path, default=ROOT / "dist")
    args = parser.parse_args()
    selected = args.plugins or [slug for slug, config in MANIFEST.items()
                               if args.include_migration or config["type"] != "migration"]
    unknown = set(selected) - MANIFEST.keys()
    if unknown:
        parser.error("Unknown plugin slug: " + ", ".join(sorted(unknown)))
    if "srbija-na-dlanu" in selected:
        subprocess.run([sys.executable, str(ROOT / "tools/srbija-na-dlanu/build-explore-assets.py")], check=True)
    checksums = [build(slug, args.output) for slug in selected]
    # Include all packages present in this output directory after incremental builds.
    all_packages = sorted(args.output.glob("*.zip"))
    (args.output / "SHA256SUMS").write_text("".join(
        f"{hashlib.sha256(path.read_bytes()).hexdigest()}  {path.name}\n" for path in all_packages
    ))
    print(f"Verified {len(checksums)} packages. Checksums in {args.output / 'SHA256SUMS'}")


if __name__ == "__main__":
    main()
