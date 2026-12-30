#!/bin/sh
# Run gitleaks in its pinned container (compose.tools.yaml).
#
# Usage: scripts/gitleaks.sh <mode>
#   staged   scan the staged changes (pre-commit hook)
#   range    scan the commits since the 2.x reset commit's parent (CI, yarn lint:secrets)
#   history  scan the whole history, 1.x included (one-off audit)
#
# Opt out of the hook for a single commit with LEFTHOOK_EXCLUDE=gitleaks git commit ...
set -eu

BASE_COMMIT=f5e146e661fccca7fd74a38f094cc5071e834a43
mode="${1:-staged}"

if ! command -v docker >/dev/null 2>&1 || ! docker info >/dev/null 2>&1; then
  echo "gitleaks: Docker is not available or not reachable by this user (is the daemon running, is the user in the docker group?)." >&2
  echo "gitleaks: start Docker, or skip this hook for one commit with LEFTHOOK_EXCLUDE=gitleaks." >&2
  exit 1
fi

REPO_DIR=$(git rev-parse --show-toplevel)
GIT_COMMON_DIR=$(cd "$(git rev-parse --git-common-dir)" && pwd)
HOST_UID=$(id -u)
HOST_GID=$(id -g)
export REPO_DIR GIT_COMMON_DIR HOST_UID HOST_GID
# The preview service of compose.yaml may be running: do not warn about it.
export COMPOSE_IGNORE_ORPHANS=true

case "$mode" in
  staged) set -- git --staged --redact --no-banner --verbose "$REPO_DIR" ;;
  range) set -- git --redact --no-banner --verbose --log-opts "$BASE_COMMIT..HEAD" "$REPO_DIR" ;;
  history) set -- git --redact --no-banner "$REPO_DIR" ;;
  *)
    echo "usage: scripts/gitleaks.sh staged|range|history" >&2
    exit 2
    ;;
esac

exec docker compose -f compose.tools.yaml run --rm gitleaks "$@"
