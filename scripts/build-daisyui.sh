#!/usr/bin/env bash
set -euo pipefail

version=5.6.3
checksum=a7e13eb5285c063129f0154210df130211ca811f8b47f88585cb07222f5e93c9
root=$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)
assets="$root/wordpress/kekidi/assets"
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT

curl --fail --silent --show-error --location --retry 2 \
  "https://registry.npmjs.org/daisyui/-/daisyui-$version.tgz" -o "$work/daisyui.tgz"
(cd "$work" && printf '%s  daisyui.tgz\n' "$checksum" | sha256sum --check --status)
tar -xzf "$work/daisyui.tgz" -C "$work"

cd "$work/package"
{
  printf '/*! daisyUI %s - MIT License. Assemblé par scripts/build-daisyui.sh. */\n' "$version"
  printf '@layer base {\n'
  cat theme/light.css theme/dark.css
  printf '\n}\n'
  # Ordre du fichier chunks.css officiel pour la cascade entre modules.
  for part in \
    base/{rootscrolllock,properties,scrollbar,rootscrollgutter,svg,rootcolor,reset}.css \
    components/{badge,textarea,steps,checkbox,card,select,input}.css; do
    cat "$part"
    printf '\n'
  done
} > "$work/daisyui.css"

install -m 644 "$work/daisyui.css" "$assets/daisyui.css"
install -m 644 LICENSE "$assets/daisyui-LICENSE.txt"
