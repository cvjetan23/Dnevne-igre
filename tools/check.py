#!/usr/bin/env python3
"""Run repository checks; WordPress tests need an isolated local installation."""
import argparse
import os
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
PHP = os.environ.get('PHP_BIN', 'php')
FRONTEND = ('frontend.js', 'v3-frontend.js', 'transport.js', 'qa-frontend.js')
SERVER = ('game-flow', 'account-progress', 'asset-loading', 'qa-regressions',
          'v3-features', 'atlas-flow', 'transport', 'presentation', 'belgrade',
          'ranking', 'palette', 'explore', 'catalogue', 'interface42',
          'update425', 'hints426', 'mountains-book')


def run(args, quiet=False):
    subprocess.run([str(arg) for arg in args], cwd=ROOT, check=True,
                   stdout=subprocess.DEVNULL if quiet else None)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--wordpress', action='store_true')
    args = parser.parse_args()
    roots = [ROOT / item for item in ('plugins', 'tests', 'tools/migration/plugins')]
    php_files = sorted(file for root in roots for file in root.rglob('*.php'))
    js_files = sorted(file for root in roots for file in root.rglob('*') if file.suffix in ('.js', '.cjs', '.mjs') and 'node_modules' not in file.parts)
    for file in php_files:
        run([PHP, '-l', file], quiet=True)
    for file in js_files:
        run(['node', '--check', file], quiet=True)
    print(f'Syntax OK: {len(php_files)} PHP and {len(js_files)} JavaScript files.', flush=True)
    run([PHP, ROOT / 'tests/pod-kljucem/logic.php'])
    run([PHP, ROOT / 'tests/pod-kljucem/mechanics.php'])
    for file in FRONTEND:
        run(['node', ROOT / 'tests/srbija-na-dlanu' / file])
    if args.wordpress:
        wp_root = os.environ.get('WP_ROOT', '')
        if not wp_root or not (Path(wp_root) / 'wp-load.php').is_file():
            parser.error('WP_ROOT must point to an isolated local/development WordPress installation')
        # The shared integration checks environment type before any test mutates data.
        run([PHP, ROOT / 'tests/integration.php'])
        run([PHP, ROOT / 'tests/google-identity.php'])
        run([PHP, ROOT / 'tests/google-identity.php', 'shared'])
        run([PHP, ROOT / 'tests/player-accounts.php'])
        run([PHP, ROOT / 'tests/pod-kljucem/integration.php'])
        run([PHP, ROOT / 'tests/wordpress-fixture.php', 'enable'])
        try:
            run([PHP, ROOT / 'tests/daily-replacements.php'])
            run([PHP, ROOT / 'tests/catalogue-clicks.php'])
            run([PHP, ROOT / 'tests/game-analytics.php'])
            for file in SERVER:
                print(f'WordPress: {file}', flush=True)
                run([PHP, ROOT / 'tests/srbija-na-dlanu' / f'{file}.php'])
        finally:
            run([PHP, ROOT / 'tests/wordpress-fixture.php', 'restore'])
    print('All selected checks passed.', flush=True)


if __name__ == '__main__':
    main()
