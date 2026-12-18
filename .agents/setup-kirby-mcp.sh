#!/usr/bin/env sh
set -eu

[ -f .git ] || exit 0
[ -x vendor/bin/kirby-mcp ] || exit 0

vendor/bin/kirby-mcp install --project="$PWD"

if [ ! -e .codex/config.toml ]; then
  mkdir -p .codex
  cat > .codex/config.toml <<EOF
[mcp_servers.kirby-project]
command = "$PWD/vendor/bin/kirby-mcp"
args = ["--project=."]
cwd = "$PWD"
EOF
fi
