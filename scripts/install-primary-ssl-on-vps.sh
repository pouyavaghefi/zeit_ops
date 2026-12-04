#!/usr/bin/env bash
# Run as root on the intended customer VPS after inspecting sibling helper.
set -Eeuo pipefail
[[ "$(id -u)" == 0 ]] || { echo 'Run as root.' >&2; exit 1; }
DIR="$(cd "$(dirname "$0")" && pwd)"
[[ -f "$DIR/zeitops-primary-ssl" ]] || { echo 'Helper missing.' >&2; exit 1; }
bash -n "$DIR/zeitops-primary-ssl"
command -v visudo >/dev/null || { echo 'visudo missing.' >&2; exit 1; }
install -d -o root -g root -m 755 /usr/local/libexec/zeitops
install -o root -g root -m 755 "$DIR/zeitops-primary-ssl" /usr/local/libexec/zeitops/primary-ssl
TMP="$(mktemp /etc/sudoers.d/.zeitops-primary-ssl-XXXXXX)"
trap 'rm -f "$TMP"' EXIT
printf '%s\n' 'zeitops ALL=(root) NOPASSWD: /usr/local/libexec/zeitops/primary-ssl *' > "$TMP"
chown root:root "$TMP"; chmod 440 "$TMP"
visudo -cf "$TMP" >/dev/null
mv -fT "$TMP" /etc/sudoers.d/zeitops-primary-ssl
chmod 440 /etc/sudoers.d/zeitops-primary-ssl
trap - EXIT
echo 'ZeitOps primary SSL manager installed (no websites modified).'
