# Runs on WordPress.com with the release archive on stdin.
# Touches only wp-content/themes/edish and wp-content/plugins/edish-forms.
set -euo pipefail

root=
for d in "$HOME/htdocs" /srv/htdocs; do
  if [ -d "$d/wp-content/themes" ] && [ -d "$d/wp-content/plugins" ]; then root=$d/wp-content; break; fi
done
[ -n "$root" ] || { echo "wp-content not found; nothing changed"; exit 1; }

stage=$root/.edish-deploy
prev=$HOME/edish-previous
items="themes/edish plugins/edish-forms"
rm -rf "$stage"
mkdir -p "$stage"
trap 'rm -rf "$stage"' EXIT
tar -xzf - -C "$stage"

# Refuse an incomplete or broken release before touching the live files.
for f in themes/edish/style.css themes/edish/functions.php themes/edish/index.php plugins/edish-forms/edish-forms.php; do
  [ -s "$stage/$f" ] || { echo "release is missing $f; nothing changed"; exit 1; }
done
find "$stage" -name '*.php' | while read -r f; do
  php -l "$f" > /dev/null || { echo "syntax error in $f; nothing changed"; exit 1; }
done
find "$stage" -type d -exec chmod 755 {} +
find "$stage" -type f -exec chmod 644 {} +

# Keep a copy of the current release, then swap. Any failure restores the copy.
rm -rf "$prev"
mkdir -p "$prev/themes" "$prev/plugins"
for i in $items; do
  if [ -d "$root/$i" ]; then cp -a "$root/$i" "$prev/$i"; fi
done
restore() {
  echo "deploy failed; restoring the previous release"
  for i in $items; do
    if [ -d "$prev/$i" ]; then rm -rf "${root:?}/$i"; cp -a "$prev/$i" "$root/$i"; fi
  done
  rm -rf "$stage"
  exit 1
}
trap restore ERR
for i in $items; do
  if [ -d "$root/$i" ]; then mv "$root/$i" "$stage/old-${i##*/}"; fi
  mv "$stage/$i" "$root/$i"
done
trap - ERR
echo "deployed: $(grep -m1 '^Version:' "$root/themes/edish/style.css")"
