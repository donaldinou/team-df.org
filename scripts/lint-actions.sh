#!/bin/sh
# Static analysis of the GitHub Actions files, in the pinned tool containers
# (compose.tools.yaml): actionlint (syntax, expressions, shellcheck of run: scripts),
# then zizmor (security: unpinned actions, permissions, template injection, caches).
# zizmor runs offline unless GH_TOKEN is set (CI sets it from github.token).
set -eu
HOST_UID=$(id -u)
HOST_GID=$(id -g)
export HOST_UID HOST_GID
if [ -n "${GH_TOKEN:-}" ]; then
  ZIZMOR_OFFLINE=false
else
  ZIZMOR_OFFLINE=true
fi
export ZIZMOR_OFFLINE
export COMPOSE_IGNORE_ORPHANS=true
docker compose -f compose.tools.yaml run --rm actionlint
docker compose -f compose.tools.yaml run --rm zizmor
