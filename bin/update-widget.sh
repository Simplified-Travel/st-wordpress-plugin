#!/usr/bin/env bash
# Usage: bin/update-widget.sh v0.1.0
# Downloads a pinned widget release from the (private) SDK repo, checks its sha256, and records the version.
# Both scripts come from the same release: the widget refuses a conversation flow script from a different build.
set -euo pipefail
version="${1:?usage: bin/update-widget.sh vX.Y.Z}"
cd "$(dirname "$0")/../assets"
gh release download "$version" -R Simplified-Travel/st-frontend-sdk -p plan-widget.js -p plan-widget.js.sha256 -p plan-widget-conversation.js -p plan-widget-conversation.js.sha256 --clobber
shasum -a 256 -c plan-widget.js.sha256
shasum -a 256 -c plan-widget-conversation.js.sha256
echo "$version" > WIDGET_VERSION
echo "Widget is now $version. Commit assets/."
