#!/usr/bin/env bash
# Runs on the GitHub runner: sends the theme and plugin to WordPress.com.
set -euo pipefail
cd "$(dirname "$0")/../.."

if [ -z "${SSH_USER:-}" ] || [ -z "${SSH_KEY:-}" ]; then
  echo "::warning::WPCOM_SSH_USER or WPCOM_SSH_KEY is not set. Nothing was deployed."
  exit 0
fi

keydir=$(mktemp -d)
trap 'rm -rf "$keydir"' EXIT
(umask 077; printf '%s\n' "$SSH_KEY" | tr -d '\r' > "$keydir/key")

remote=$(printf '%q' "$(cat .github/deploy/remote.sh)")
tar -czf - -C wordpress themes/edish plugins/edish-forms |
  ssh -i "$keydir/key" -o IdentitiesOnly=yes -o BatchMode=yes -o ConnectTimeout=30 \
    -o StrictHostKeyChecking=yes -o UserKnownHostsFile=.github/deploy/known_hosts \
    "$SSH_USER@ssh.wp.com" "bash -c $remote"
