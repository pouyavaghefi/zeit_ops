#!/usr/bin/env bash
set -euo pipefail
[[ "$(id -u)" -eq 0 ]] || { echo 'Run as root.' >&2; exit 1; }
SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
[[ -f "$SCRIPT_DIR/zeitops-system-monitor" && ! -L "$SCRIPT_DIR/zeitops-system-monitor" ]] || { echo 'Helper missing or symlinked.' >&2; exit 1; }
python3 -m py_compile "$SCRIPT_DIR/zeitops-system-monitor"
install -d -o root -g root -m 755 /usr/local/libexec/zeitops
install -o root -g root -m 755 "$SCRIPT_DIR/zeitops-system-monitor" /usr/local/libexec/zeitops/system-monitor
/usr/local/libexec/zeitops/system-monitor >/dev/null
printf 'Read-only system-monitor helper installed. No sudoers changes made.\n'
