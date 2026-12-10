#!/usr/bin/env bash
set -euo pipefail

# Publish only browser assets. PHP, private views and uploads stay behind the function.
mkdir -p public
find assets admin/css admin/js rider/css rider/js -type f \
  \( -iname '*.css' -o -iname '*.js' -o -iname '*.svg' -o -iname '*.png' \
     -o -iname '*.jpg' -o -iname '*.jpeg' -o -iname '*.gif' -o -iname '*.webp' \
     -o -iname '*.ico' -o -iname '*.mp3' -o -iname '*.woff' -o -iname '*.woff2' \
     -o -iname '*.ttf' \) -exec cp --parents -t public -- {} +

find rider -maxdepth 1 -type f -iname '*.html' -exec cp --parents -t public -- {} +
