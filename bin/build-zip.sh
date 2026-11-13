#!/usr/bin/env bash
# Usage: bin/build-zip.sh   -> dist/simplified-travel-<version>.zip, with a top folder named simplified-travel.
set -euo pipefail
cd "$(dirname "$0")/.."
version="$(sed -n 's/^ \* Version: *//p' simplified-travel.php)"
widget="$(tr -d '[:space:]' < assets/WIDGET_VERSION)"
(cd assets && shasum -a 256 -c plan-widget.js.sha256 >/dev/null) || { echo "Widget checksum does not match" >&2; exit 1; }
mkdir -p dist
git archive --format=zip --prefix=simplified-travel/ -o "dist/simplified-travel-$version.zip" HEAD
echo "Built dist/simplified-travel-$version.zip (plugin $version, widget $widget)"
