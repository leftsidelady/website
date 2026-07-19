#!/bin/sh
set -eu

ROOT=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
OUT="$ROOT/outputs/muumuu"

rm -rf "$OUT"
mkdir -p "$OUT/web/leftsidelady.com" "$OUT/web/_leftwindow_app"
cp -R "$ROOT/public_html/." "$OUT/web/leftsidelady.com/"
cp -R "$ROOT/src" "$ROOT/config" "$ROOT/storage" "$OUT/web/_leftwindow_app/"
rm -f "$OUT/web/_leftwindow_app/config/database.local.php"

echo "Package created: $OUT"
