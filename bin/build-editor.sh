#!/usr/bin/env bash
# Rebuild public/editor/editor.js: TinyMCE (the admin's text editor), its Traditional
# Chinese translation and the plugins we use, joined into one file. One file, because
# the school's proxy randomly fails requests and one missing part breaks the editor.
#
#   bin/build-editor.sh <tinymce version> <tinymce-i18n version>
#   bin/build-editor.sh 8.12.0 26.12.21          (what is there now)
#
# Needs npm (only to download). Then run the browser tests (README, "Tests").
set -euo pipefail
plugins="autolink charmap code fullscreen image link lists media table"

out="$(cd "$(dirname "$0")/.." && pwd)/public/editor"
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
cd "$tmp"
npm pack --silent "tinymce@$1" "tinymce-i18n@$2" > /dev/null
mkdir editor i18n
tar xzf "tinymce-$1.tgz" -C editor --strip-components=1
tar xzf "tinymce-i18n-$2.tgz" -C i18n --strip-components=1

files=(editor/tinymce.min.js editor/icons/default/icons.min.js editor/themes/silver/theme.min.js
    editor/models/dom/model.min.js editor/skins/ui/oxide/skin.js editor/skins/ui/oxide/content.js
    editor/skins/content/default/content.js "i18n/langs${1%%.*}/zh-TW.js")
for p in $plugins; do files+=("editor/plugins/$p/plugin.min.js"); done

mkdir -p "$out"
{
    echo "/* TinyMCE $1 (GPL, see license.md) and its zh-TW translation. Built by bin/build-editor.sh; don't edit. */"
    for f in "${files[@]}"; do cat "$f"; printf '\n;\n'; done
} > "$out/editor.js"
cp editor/license.md "$out/license.md"
ls -l "$out"
