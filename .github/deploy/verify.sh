#!/usr/bin/env bash
# Checks the live site after a deployment. Never submits valid form data.
set -euo pipefail

site=${1:-https://edishconnect.com}
body=$(mktemp)
trap 'rm -f "$body"' EXIT

# Retries cover brief cache and network hiccups.
check() {
  local name=$1 path=$2 code
  shift 2
  for _ in 1 2 3 4 5; do
    code=$(curl -sS -m 20 -o "$body" -w '%{http_code}' "$site$path" || true)
    if [ "$code" = 200 ]; then
      local ok=1 text
      for text in "$@"; do grep -qF "$text" "$body" || ok=0; done
      if grep -qE 'Fatal error|There has been a critical error' "$body"; then ok=0; fi
      if [ "$ok" = 1 ]; then echo "ok: $name"; return 0; fi
    fi
    sleep "${RETRY_DELAY:-6}"
  done
  echo "::error::$name failed on $site$path (last status $code)"
  return 1
}

check homepage / 'data-module="motion-engine"' 'data-edish-form="enquiry"' 'data-edish-form="feedback"' 'id="case-studies"'
check blog /blog/ '>Blogs</h1>' 'data-module="motion-engine"'

for _ in 1 2 3 4 5; do
  reply=$(curl -sS -m 20 -X POST -H 'Content-Type: application/json' -d '{"type":"feedback","name":"","email":"invalid"}' "$site/wp-json/edish/v1/submit" || true)
  case "$reply" in *'"edish_invalid"'*) echo "ok: forms"; exit 0 ;; esac
  sleep "${RETRY_DELAY:-6}"
done
echo "::error::the form endpoint did not respond as expected"
exit 1
