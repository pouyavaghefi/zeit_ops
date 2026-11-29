#!/usr/bin/env python3
"""Conservative integration into the existing authenticated panel group."""
from pathlib import Path
import sys

root = Path(sys.argv[1] if len(sys.argv) > 1 else '.')
p = root / 'routes/app.php'
if not p.exists():
    raise SystemExit('routes/app.php missing. Run from repository root.')
s = p.read_text()
line = "        require __DIR__ . '/system-monitor-routes.php';\n\n"
if line.strip() in s:
    print('System Monitor routes already included; nothing to change.')
    raise SystemExit(0)
# An insertion before the websites group but after the panel group starts.
# Limit edits to a single clearly recognized insertion point.
import re
panel = re.search(r"Route::prefix\(['\"]panel['\"]\)", s)
website = list(re.finditer(r"Route::prefix\(['\"]websites['\"]\)", s))
if panel is None or len(website) != 1 or website[0].start() < panel.start():
    raise SystemExit('Unexpected routes/app.php format. No changes made. Integrate manually as documented.')
pos = s.rfind('\n', 0, website[0].start()) + 1
# Insert before the start of the group, not within the website route group.
backup = p.with_name('app.php.system-monitor.bak')
if backup.exists():
    raise SystemExit(f'Backup already exists: {backup}. Review manually before retrying.')
backup.write_text(s)
p.write_text(s[:pos] + line + s[pos:])
print('Added route include before websites group; backup saved to', backup)
