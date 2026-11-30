#!/usr/bin/env bash
# Checks the live site after a deployment. Never submits valid form data.
set -euo pipefail

site=${1:-https://edishconnect.com}
version=${2:-$(sed -n 's/^Version: *//p' "$(dirname "$0")/../../wordpress/themes/edish/style.css" | tr -d '\r')}
[ -n "$version" ] || { echo "::error::no version to check"; exit 1; }
body=$(mktemp)
trap 'rm -f "$body"' EXIT

# Retries cover network hiccups and the few minutes an old page can stay cached.
check() {
  local name=$1 path=$2 code
  shift 2
  for _ in $(seq 1 "${TRIES:-30}"); do
    code=$(curl -sS -m 20 -o "$body" -w '%{http_code}' "$site$path" || true)
    if [ "$code" = 200 ]; then
      local ok=1 text
      for text in "$@"; do grep -qF "$text" "$body" || ok=0; done
      if grep -qE 'Fatal error|There has been a critical error' "$body"; then ok=0; fi
      if [ "$ok" = 1 ]; then echo "ok: $name"; return 0; fi
    fi
    sleep "${RETRY_DELAY:-12}"
  done
  echo "::error::$name failed on $site$path (last status $code)"
  return 1
}

# The address with a query skips the cache; the plain one is what visitors get.
fresh="?deploy=$(date +%s)"
check "new homepage" "/$fresh" "forms.js?ver=$version\""
check homepage / "forms.js?ver=$version\"" 'data-module="motion-engine"' 'data-edish-form="enquiry"' 'data-edish-form="feedback"' 'id="case-studies"'
check "new blog" "/blog/$fresh" '>Blogs</h1>'
check blog /blog/ '>Blogs</h1>' 'data-module="motion-engine"'

for _ in 1 2 3 4 5; do
  reply=$(curl -sS -m 20 -X POST -H 'Content-Type: application/json' -d '{"type":"feedback","name":"","email":"invalid"}' "$site/wp-json/edish/v1/submit" || true)
  case "$reply" in *'"edish_invalid"'*) echo "ok: forms"; exit 0 ;; esac
  sleep "${RETRY_DELAY:-6}"
done
echo "::error::the form endpoint did not respond as expected"
exit 1
