#!/usr/bin/env bash
set -Eeuo pipefail
[[ "$(id -u)" == 0 ]] || { echo 'Run installer as root on the target VPS.' >&2; exit 1; }
DIR="$(cd "$(dirname "$0")" && pwd)"
bash -n "$DIR/zeitops-delete-site"
install -d -o root -g root -m 755 /usr/local/libexec/zeitops
install -o root -g root -m 755 "$DIR/zeitops-delete-site" /usr/local/libexec/zeitops/delete-site
TMP="$(mktemp /etc/sudoers.d/.zeitops-delete-site-XXXXXX)"
trap 'rm -f "$TMP"' EXIT
printf '%s\n' 'zeitops ALL=(root) NOPASSWD: /usr/local/libexec/zeitops/delete-site *' > "$TMP"
chmod 440 "$TMP"; chown root:root "$TMP"
visudo -cf "$TMP" >/dev/null
mv -fT "$TMP" /etc/sudoers.d/zeitops-delete-site
trap - EXIT
echo 'Website retirement helper installed (no existing site modified).'
