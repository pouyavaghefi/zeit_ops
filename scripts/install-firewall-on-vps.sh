#!/usr/bin/env bash
set -euo pipefail
[[ $(id -u) -eq 0 ]] || { echo 'Run as root' >&2; exit 1; }
[[ -f ./zeitops-firewall && ! -L ./zeitops-firewall ]] || { echo 'Missing helper or symlinked helper.' >&2; exit 1; }
id zeitops >/dev/null
command -v ufw >/dev/null
command -v visudo >/dev/null
python3 -m py_compile ./zeitops-firewall
install -d -o root -g root -m 755 /usr/local/libexec/zeitops
install -o root -g root -m 755 ./zeitops-firewall /usr/local/libexec/zeitops/firewall
install -d -o root -g root -m 700 /etc/zeitops/firewall-rules
TMP="$(mktemp /etc/sudoers.d/.zeitops-firewall-XXXXXX)"
trap 'rm -f -- "$TMP"' EXIT
# This sudo allowance is limited by the root-owned helper's strict argument parser.
# Review it before production use in any multi-tenant environment.
printf '%s\n' 'zeitops ALL=(root) NOPASSWD: /usr/local/libexec/zeitops/firewall *' > "$TMP"
chown root:root "$TMP"; chmod 440 "$TMP"
visudo -cf "$TMP" >/dev/null
mv -fT "$TMP" /etc/sudoers.d/zeitops-firewall
chmod 440 /etc/sudoers.d/zeitops-firewall
visudo -c
printf '%s\n' 'Firewall helper installed. UFW state was NOT modified.'
