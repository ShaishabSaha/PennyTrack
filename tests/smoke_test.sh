#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
for file in "$ROOT"/config/*.php "$ROOT"/includes/*.php "$ROOT"/public/*.php; do php -l "$file" >/dev/null; done
echo "PASS: all PHP files pass syntax validation"
